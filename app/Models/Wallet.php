<?php

namespace App\Models;

use Spatie\Activitylog\LogOptions;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Wallet extends Model
{
    use LogsActivity, SoftDeletes, HasUuids;
    protected $primaryKey = 'id';

    public $incrementing = false;

    protected $keyType = 'string';
    protected $fillable = [
        'ownerable_id',
        'ownerable_type',
        'balance',
        'pending_balance',
        'currency',
        'is_active'
    ];

    protected $casts = [
        'balance' => 'decimal:2',
        'pending_balance' => 'decimal:2',
        'is_active' => 'boolean',
    ];
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($wallet) {
            $exists = static::where('ownerable_type', $wallet->ownerable_type)
                ->where('ownerable_id', $wallet->ownerable_id)
                ->exists();

            if ($exists) {
                throw new \Exception('Un wallet existe déjà pour ce propriétaire');
            }
        });
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function transactions()
    {
        return $this->hasMany(WalletTransaction::class);
    }

    public function ownerable(): MorphTo
    {
        return $this->morphTo();
    }


    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()->logAll();
    }
}
