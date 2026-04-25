<?php

namespace App\Http\Controllers\Api;

use Google\Client;
use App\Models\User;
use Firebase\JWT\JWT;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Http\Traits\TraitResponse;
use App\Http\Controllers\Controller;
use App\Http\Resources\UserResource;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Validator;
use Propaganistas\LaravelPhone\PhoneNumber;

class AuthController extends Controller
{
    use TraitResponse;

    public function register(Request $request)
    {
        try {
            $isoCode = $request->iso_code ?? 'TG';
            $request->validate([
                'name' => 'required|string|max:255',
                'email' => [
                    'string',
                    // 'dns',
                    // 'rfc',
                    'email',
                    'max:255',
                    'unique:users',
                ],
                'phone' => "required|phone:{$isoCode}",
                'password' => 'required|string|min:6',
                'iso_code' => 'required|string|min:2|max:2',
            ]);

            $user = User::create([
                'name' => $request->name,
                'phone' => $request->phone,
                'iso_code' => $request->iso_code,
                'email' => $request->email ?? null,
                'password' => Hash::make($request->password),
            ]);

            return $this->ResponseSuccess('connecté avec succès', [
                'token' => $user->createToken('auth_token')->plainTextToken,
                'user' => new UserResource($user),
            ]);
        } catch (\Throwable $th) {
            return $this->ResponseServerError('Server error !', $th->getMessage());
        }
    }

    public function me(Request $request)
    {
        try {
            return $this->ResponseOk(
                true,
                'well',
                new UserResource($request->user())
            );
        } catch (\Throwable $th) {
            return $this->ResponseServerError('Server error !', $th->getMessage());
        }
    }

    public function login(Request $request)
    {
        $isoCode = $request->iso_code ?? 'TG';
        $request->validate([
            'login' => 'required|string',
            'password' => 'required|string',
            'iso_code' => 'nullable|string|size:2',
        ]);

        $loginInput = $request->input('login');
        $password = $request->input('password');
        $isoCode = $request->input('iso_code');

        $user = null;
        $normalizedPhone = null;

        if (filter_var($loginInput, FILTER_VALIDATE_EMAIL)) {
            $user = User::where('email', $loginInput)->first();

        } else {
            if (! $isoCode) {
                return response()->json([
                    'message' => 'Le code ISO est requis pour les numéros de téléphone.',
                ], 422);
            }

            try {
                $phoneNumber = new PhoneNumber($loginInput, $isoCode);
                $normalizedPhone = $phoneNumber->formatE164();

                $user = User::where('phone', $normalizedPhone)
                    ->orWhere('phone', $loginInput)
                    ->first();

                if (! $user) {
                    $phoneWithoutCountryCode = $phoneNumber->formatNational();
                    $phoneWithoutCountryCode = preg_replace('/[^\d]/', '', $phoneWithoutCountryCode);
                    $user = User::where('phone', $phoneWithoutCountryCode)->first();
                }

            } catch (\Exception $e) {

                return response()->json([
                    'message' => 'Le numéro de téléphone n\'est pas valide.',

                ], 422);
            }
        }
        if (! $user) {

            sleep(1);

            return response()->json(['message' => 'Identifiants incorrects'], 401);
        }

        if (! Hash::check($password, $user->password)) {
            sleep(1);

            return response()->json(['message' => 'Identifiants incorrects'], 401);
        }

        $token = $user->createToken('auth_token')->plainTextToken;

        return $this->ResponseSuccess('Connecté avec succès', [
            'token' => $token,
            'user' => new UserResource($user),
        ]);
    }

    public function logout(Request $request)
    {
        try {
            $request->user()->currentAccessToken()->delete();

            return response()->json(['message' => 'Déconnexion réussie'], 200);
        } catch (\Throwable $th) {
            return $this->ResponseServerError('Erreur lors de la mise à jour de l’avatar', $th->getMessage());

        }
    }

    public function updateToken(Request $request)
    {
        try {
            $user = User::find($request->user()->id);
            if ($user) {
                $validator = Validator::make($request->all(), [
                    'token' => 'nullable',
                ]);
                if ($validator->fails()) {
                    return $this->ResponseERROR('Fields validation fails.', $validator->errors());
                }
                $user->update([
                    'device_token' => $request->token,

                ]);

                return $this->ResponseSuccess('User updated successfully.', []);
            }

            return $this->ResponseERROR('User not found. Invalid Id.');
        } catch (\Throwable $th) {
            return $this->ResponseServerError('Server error !', $th->getMessage());
        }
    }

    public function update(Request $request)
    {
        $user = $request->user();

        $validatedData = $request->validate([
            'name' => 'sometimes|string|max:255',
            'email' => 'sometimes|email|unique:users,email,'.$user->id,
            'phone' => 'sometimes|string|unique:users,phone,'.$user->id,
            'password' => 'sometimes|string|min:6',
            'current_password' => 'sometimes|required_with:password|string',
        ]);

        try {
            if ($request->filled('password')) {
                if (! Hash::check($request->input('current_password'), $user->password)) {
                    return $this->ResponseOk(false, 'Le mot de passe actuel est incorrect.', []);
                }

                $validatedData['password'] = Hash::make($request->input('password'));
            }

            unset($validatedData['current_password']);

            $user->update($validatedData);

            return $this->ResponseSuccess('Modifié avec succès', ['user' => $user]);
        } catch (\Exception $e) {
            return $this->ResponseServerError('Erreur serveur !', $e->getMessage());
        }
    }

    public function destroy(Request $request)
    {
        try {
            $user = $request->user();
            $user->update([
                'email' => 'deleted_user_'.'_'.now()->format('HisYmd').$user->email,
                'phone' => 'deleted_user_'.$user->phone.'_'.now()->format('HisYmd'),
                'name' => 'deleted_user_'.$user->name.'_'.now()->format('HisYmd'),
                'device_token' => null,
                'email_verified_at' => null,
            ]);

            $user->tokens()->delete();
            $user->delete();

            return $this->ResponseSuccess('User deleted successfully.', []);
        } catch (\Throwable $th) {
            return $this->ResponseServerError('Erreur serveur !', $th->getMessage());
        }
    }

    public function googleLogin(Request $request)
    {
        $request->validate([
            'id_token' => 'required|string',
        ]);

        $client = new Client([
            'client_id' => '699315834175-41ubec7ds7qbcvm193rme7iub4osg2h2.apps.googleusercontent.com',
        ]);

        $payload = $client->verifyIdToken($request->id_token);
        if (! $payload) {
            return $this->ResponseUnauthorize('Token Google invalide ou expiré');
        }

        $user = User::updateOrCreate(
            ['email' => $payload['email']],
            [
                'name' => $payload['name'] ?? Str::random(5),
                'google_id' => $payload['sub'],
                'email_verified_at' => $payload['email_verified'] ? now() : null,
            ]
        );
        if ($user) {
            if ($payload['email_verified']) {
                $user->email_verified_at = now();
                $user->save();
            }
        }
        $token = $user->createToken('auth_token')->plainTextToken;

        return $this->ResponseSuccess('Connecté avec succès', [
            'token' => $token,
            'user' => new UserResource($user),
        ]);
    }

    public function appleLogin(Request $request)
    {
        $request->validate([
            'authorization_code' => 'required|string',
        ]);

        try {
            $clientSecret = $this->generateAppleClientSecret();
            $response = Http::asForm()->post(
                'https://appleid.apple.com/auth/token',
                [
                    'client_id' => config('services.apple.client_id'),
                    'client_secret' => $clientSecret,
                    'code' => $request->authorization_code,
                    'grant_type' => 'authorization_code',
                ]
            );

            if ($response->failed()) {
                return $this->ResponseUnauthorize('Token Apple invalide ou expiré');
            }

            $data = $response->json();

            $idToken = explode('.', $data['id_token'])[1];
            $payload = json_decode(base64_decode($idToken), true);

            $user = User::updateOrCreate(
                ['apple_id' => $payload['sub']],
                [
                    'email' => $payload['email'] ?? null,
                    'name' => $payload['name'] ?? Str::random(5),
                    'email_verified_at' => now(),
                ]
            );

            $token = $user->createToken('auth_token')->plainTextToken;

            return $this->ResponseSuccess('Connecté avec Apple', [
                'token' => $token,
                'user' => new UserResource($user),
            ]);

        } catch (\Throwable $e) {
            return $this->ResponseUnauthorize('Erreur lors de la connexion Apple');
        }
    }

    private function generateAppleClientSecret()
    {
        $payload = [
            'iss' => config('services.apple.team_id'),
            'iat' => time(),
            'exp' => time() + (86400 * 180),
            'aud' => 'https://appleid.apple.com',
            'sub' => config('services.apple.client_id'),
        ];

        $privateKeyPath = base_path(env('APPLE_PRIVATE_KEY_PATH'));

        if (! file_exists($privateKeyPath)) {
            throw new \Exception('Clé privée Apple introuvable');
        }

        $privateKey = file_get_contents($privateKeyPath);

        return JWT::encode(
            $payload,
            $privateKey,
            'ES256',
            config('services.apple.key_id')
        );
    }
}
