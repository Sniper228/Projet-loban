<?php

namespace App\Models;

use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Notifications\DatabaseNotification;

class Notification extends DatabaseNotification
{
    protected static function booted()
    {
        static::addGlobalScope('notification-user', function (Builder $builder) {
            /** @var ?User */
            $user = Auth::user();
            if ($user) {
                $builder->where('notifiable_type', '=', $user->getMorphClass());
                $builder->where('notifiable_id', '=', $user->id);
            }
        });
    }
}
