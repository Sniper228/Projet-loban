<?php

use App\Models\Transport;
use Illuminate\Support\Facades\Broadcast;

Broadcast::channel('App.Models.User.{id}', function ($user, $id) {
    return (int) $user->id === (int) $id;
});
Broadcast::channel('trip.{tripId}', function ($user, $tripId) {
    return $user->id === Transport::find($tripId)?->customer_id
        || $user->id === Transport::find($tripId)?->pilote_id;
});
