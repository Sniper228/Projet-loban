<?php

namespace App\Models;

use App\Enums\PaymentMethod;
use Spatie\Activitylog\LogOptions;
use App\Enums\WithdrawalRequestStatus;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WithdrawalRequest extends Model
{
    use SoftDeletes, HasUuids, LogsActivity;
    protected $primaryKey = 'id';

    public $incrementing = false;

    protected $keyType = 'string';
    protected $fillable = [
        'wallet_id',
        'ownerable_type',
        'ownerable_id',
        'amount',
        'status',
        'payment_method',
        'payment_details',
        'reason',
        'admin_comments',
        'reference',
        'processing_details',
        'retry_count'
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'payment_details' => 'array',
        'processing_details' => 'array',
        'approved_at' => 'datetime',
        'completed_at' => 'datetime',
        'last_retry_at' => 'datetime',
        'status' => WithdrawalRequestStatus::class,
        'payment_method' => PaymentMethod::class,
    ];

    public function wallet()
    {
        return $this->belongsTo(Wallet::class);
    }

    public function ownerable(): MorphTo
    {
        return $this->morphTo();
    }

    // public function company(): BelongsTo
    // {
    //     // Si ownerable est toujours une Company
    //     return $this->belongsTo(Company::class, 'ownerable_id')
    //         ->where('ownerable_type', Company::class);
    // }
    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    // Générer référence unique
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($withdrawal) {
            if (empty($withdrawal->reference)) {
                $withdrawal->reference = 'WDR_' . strtoupper(uniqid()) . '_' . time();
            }
        });
    }

    // Scopes utiles
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeByOwnerType($query, $type)
    {
        return $query->where('owner_type', $type);
    }

    public function scopeDrivers($query)
    {
        return $query->where('owner_type', Pilote::class);
    }

    public function scopeCompanies($query)
    {
        return $query->where('owner_type', Company::class);
    }

    // Accesseurs
    public function getOwnerNameAttribute()
    {
        return match ($this->owner_type) {
            User::class => $this->owner->name,
            Company::class => $this->owner->name,
            Pilote::class => $this->owner->full_name,
            default => 'Inconnu'
        };
    }

    public function getOwnerTypeNameAttribute()
    {
        return match ($this->owner_type) {
            User::class => 'Utilisateur',
            Company::class => 'Compagnie',
            Pilote::class => 'Pilote',
            default => 'Inconnu'
        };
    }
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()->logAll();
    }
    public function canBeApproved(): bool
    {
        return $this->status === 'pending';
    }

    public function canBeRejected(): bool
    {
        return in_array($this->status, ['pending', 'failed']);
    }
}
