<?php

namespace App\Http\Controllers;

use App\Http\Resources\UserResource;
use App\Http\Traits\TraitResponse;
use App\Jobs\SendOtpSmsJob;
use App\Models\PhoneOtp;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Propaganistas\LaravelPhone\PhoneNumber;

class PhoneOtpController extends Controller
{
    use TraitResponse;

    public function requestOtp(Request $request)
    {
        try {
            $request->validate([
                'phone' => ['required', 'string'],
                'iso_code' => ['required', 'string', 'size:2'],
            ]);

            $phone = $request->phone;
            $country = strtoupper($request->iso_code);

            try {
                $phoneNumber = new PhoneNumber($request->phone, $country);
                $normalizedPhone = $phoneNumber->formatE164();
            } catch (\Exception $e) {
                return response()->json(['message' => 'Numéro de téléphone invalide pour ce pays.'], 400);
            }

            $dailyKey = "otp:daily:$phone:".now()->format('Y-m-d');
            $count = cache($dailyKey, 0);
            if ($count >= 5) {
                return response()->json(['message' => 'Limite d’envoi atteinte. Réessayez demain.'], 429);
            }

            if (RateLimiter::tooManyAttempts("otp:cooldown:$phone", 1)) {
                return response()->json(['message' => 'Veuillez patienter avant de redemander un code.'], 429);
            }

            $otp = random_int(1000, 9999);
            info($otp);
            $hash = Hash::make((string) $otp);
            $expires = now()->addMinutes(5);

            PhoneOtp::updateOrCreate(
                ['phone' => $phone],
                ['otp_hash' => $hash, 'expires_at' => $expires, 'attempts' => 0]
            );
            info("Code OTP envoyé avec succès. $otp");
             dispatch(new SendOtpSmsJob($phone, "Votre code est : $otp. Il expire dans 5 minutes."));

            RateLimiter::hit("otp:$phone", 60);

            return response()->json(['message' => 'Code OTP envoyé avec succès.']);
        } catch (\Throwable $th) {
            return $this->ResponseServerError('Error !', $th->getMessage());

        }

    }

    public function verifyOtp(Request $request)
    {
        try {
            $request->validate([
                'phone' => 'required|string',
                'otp' => 'required|digits:4',
                'iso_code' => 'required|string|size:2',
            ]);

            $country = strtoupper($request->iso_code);

            try {
                $phoneNumber = new PhoneNumber($request->phone, $country);
                $normalizedPhone = $phoneNumber->formatE164();
            } catch (\Exception $e) {
                return response()->json(['message' => 'Numéro de téléphone invalide pour ce pays.'], 400);
            }

            $record = PhoneOtp::where('phone', $request->phone)->first();

            if (! $record) {
                return response()->json(['message' => 'Aucun code trouvé.'], 404);
            }

            if ($record->isExpired()) {
                $record->delete();

                return response()->json(['message' => 'Code expiré.'], 400);
            }

            if ($record->attempts >= 5) {
                return response()->json(['message' => 'Trop d\'essais. Réessayez plus tard.'], 429);
            }

            if (! Hash::check($request->otp, $record->otp_hash)) {
                $record->increment('attempts');

                return response()->json(['message' => 'Code invalide.'], 400);
            }

            $record->delete();
            $user = User::where('phone', $request->phone)->first();

            if ($user) {
                $user->update([
                    'phone_verified_at' => now(),
                    'iso_code' => $country,
                ]);
            } else {
                $user = User::create([
                    'phone' => $request->phone,
                    'name' => 'Cher(e) Client',
                    'iso_code' => $country,
                    'phone_verified_at' => now(),
                ]);
            }
            $token = $user->createToken('auth_token')->plainTextToken;

            return $this->ResponseSuccess('Téléphone vérifié avec succès', [
                'token' => $token,
                'user' => new UserResource($user),
            ]);
        } catch (\Throwable $th) {
            return $this->ResponseServerError('Error !', $th->getMessage());

        }

    }
}
