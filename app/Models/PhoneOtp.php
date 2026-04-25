<?php

namespace App\Models;

use Spatie\Activitylog\LogOptions;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class PhoneOtp extends Model
{
    use LogsActivity, HasUuids;
    protected $primaryKey = 'id';

    public $incrementing = false;

    protected $keyType = 'string';
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()->logAll();
    }
    protected $fillable = ['phone', 'otp_hash', 'expires_at', 'attempts'];

    protected $casts = [
        'expires_at' => 'datetime',
    ];

    public function isExpired(): bool
    {
        return $this->expires_at->isPast();
    }
}
