<?php

namespace App\Helpers;

use App\Models\Pilote;
use App\Models\Transport;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class NotificationHelper
{
    /**
     * Récupère le token de notification d'un utilisateur spécifique.
     *
     * @param  string  $userId
     * @return string|null
     */
    public static function getUserToken($userId)
    {
        $user = User::find($userId);

        return $user ? $user->device_token : null;
    }

    /**
     * Récupère le token de notification de l'utilisateur actuellement connecté.
     *
     * @return string|null
     */
    public static function getCurrentUserToken()
    {
        $user = Auth::user();

        return $user ? $user->device_token : null;
    }

    /**
     * Récupère les tokens de notification de tous les utilisateurs activés.
     *
     * @return array
     */
    public static function getAllUserTokens()
    {
        return User::whereNotNull('device_token')
            ->pluck('device_token')
            ->toArray();
    }

    /**
     * Récupère les tokens de notification de tous les utilisateurs activés sauf celui connecté.
     *
     * @return array
     */
    public static function getAllUserTokensExceptCurrent()
    {
        $currentUserId = Auth::id();

        return User::whereNotNull('device_token')
            //  ->where('activated', true)
            ->where('id', '!=', $currentUserId)
            ->pluck('device_token')
            ->toArray();
    }

    public static function getPilotesTokensForTransport($transportId): array
    {
        $transport = Transport::with('company')->findOrFail($transportId);

        if ($transport->status !== 'pending') {
            return [];
        }

        $pilotes = Pilote::whereHas('driverContracts', function ($q) use ($transport) {
            $q->where('company_id', $transport->company_id)
                ->where('status', 'active');
        })
            ->whereHas('user', fn($q) => $q->whereNotNull('device_token'))
            ->with(['user:id,device_token'])
            ->get();

        return $pilotes
            ->pluck('user.device_token')
            ->filter()
            ->unique()
            ->values()
            ->toArray();
    }
}
