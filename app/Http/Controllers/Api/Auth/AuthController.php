<?php

namespace App\Http\Controllers\Api\Auth;

use App\Models\User;
use App\Models\Company;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use LaravelJsonApi\Core\Document\Error;
use Illuminate\Support\Facades\Password;
use Illuminate\Auth\Events\PasswordReset;
use Spatie\Permission\PermissionRegistrar;
use LaravelJsonApi\Core\Responses\ErrorResponse;
use App\Http\Controllers\Api\V1\BaseTeamController;

class AuthController extends BaseTeamController
{
    public function register(Request $request)
    {
        $data = $request->all();
        $user = User::where('email', $data['email'])
            // ->where('verification_token', $data['token'])
            // ->whereNotNull('verification_token_expired_at')
            ->first();
        if (! $user) {
            return response()->json([
                'error' => 'user_not_found_with_email_token',
            ], 404);
        }
        // $tokenExpiredAt = Carbon::parse($user->verification_token_expired_at);
        // if ($tokenExpiredAt->isPast()) {
        //     return response()->json([
        //         'error' => 'verification_token_expired'
        //     ], 403);
        // }
        try {
            $user->update([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => Hash::make($data['password']),
            ]);
            $user->assignRole('user');
        } catch (\Exception $e) {

        }

        return response()->json([
            'success' => 'account_created_successfully',
        ], 201);
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $user = User::where('email', $request->email)->first();

        if (! $user || ! Hash::check($request->password, $user->password)) {
            return response()->json([
                'errors' => [
                    ['title' => 'Unauthorized', 'status' => '401'],
                ],
            ], 401);
        }
        activity()
            ->causedBy($user)
            ->performedOn($user)
            ->event('login')
            ->withProperties([
                'ip' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ])
            ->log('user logged');

        $token = $user->createToken('api-token')->plainTextToken;

        return response()->json([
            'data' => [
                'type' => 'tokens',
                'attributes' => [
                    'token' => $token,
                    'email' => $user->email,
                    'name' => $user->name,
                    'phone' => $user->phone,
                ],
            ],
        ]);
    }

    public function logout(Request $request)
    {
        $request->user('sanctum')->currentAccessToken()->delete();

        return response()->json(null, 204);
    }

    public function passwordForgot(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
        ]);

        $email = $request->input('email');

        $status = Password::sendResetLink(['email' => $email]);

        if ($status === Password::RESET_LINK_SENT) {
            return response()->json([
                'data' => [
                    'type' => 'password-reset-requests',
                    'id' => Str::random(10),
                    'attributes' => [
                        'message' => __($status),
                        'status' => 'sent',
                    ],
                ],
            ], 202);
        }

        return response()->json([
            'errors' => [
                [
                    'title' => 'Reset link could not be sent',
                    'detail' => __($status),
                    'status' => '422',
                ],
            ],
        ], 422);
    }

    public function passwordReset(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email',
            'password' => 'required|min:8|confirmed',
        ]);

        $status = Password::reset(
            $request->only(
                'email',
                'password',
                'password_confirmation',
                'token'
            ),
            function ($user, $password) {
                $user->forceFill([
                    'password' => Hash::make($password),
                ])->setRememberToken(Str::random(60));

                $user->save();

                event(new PasswordReset($user));
            }
        );

        if ($status === Password::PASSWORD_RESET) {
            return response()->json([
                'data' => [
                    'type' => 'password-resets',
                    'attributes' => [
                        'message' => __($status),
                        'status' => 'success',
                    ],
                ],
            ], 200);
        }

        return response()->json([
            'errors' => [
                [
                    'title' => 'Password could not be reset',
                    'detail' => __($status),
                    'status' => '422',
                ],
            ],
        ], 422);
    }

    public function me()
    {
        /**
         * @var User $user
         */
        $user = $this->getCurrentUser();
        if ($user->roles()->whereNull('roles.company_id')->exists()) {
            app(PermissionRegistrar::class)->setPermissionsTeamId(null);
        } else {
            $tenant = self::resolveTenant($user);

            if (! $tenant) {
                return ErrorResponse::make(
                    Error::make()
                        ->setStatus(403)
                        ->setDetail('You do not belong to this medical center.')
                );
            }

            app(PermissionRegistrar::class)
                ->setPermissionsTeamId($tenant->id);
        }

        $user->unsetRelation('roles')->unsetRelation('permissions');

        return response()->json([
            'data' => [
                'type' => 'users',
                'id' => (string) $user->id,
                'attributes' => [
                    'name' => $user->name,
                    'email' => $user->email,
                    'phone' => $user->phone,
                    'roles' => $user->roles->mapWithKeys(function ($role) {
                        return [$role->name => $role->permissions->pluck('name')->toArray()];
                    }),
                 
                ],
            ],
        ], 202);

    }

    protected static function resolveTenant(User $user): ?Company
    {
        $id =
            request()->input('filter.company_id')
            ?? request()->input('filter.company')
            ?? request()->input('data.attributes.company_id')
            ?? request()->input('data.relationships.company.data.id')
            ?? request()->integer('company_id')
            ?? request()->integer('X-Company-ID');

        if (! $id) {
            return null;
        }

        return $user->companies()
            ->where('companys.id', $id)
            ->first();
    }
}
