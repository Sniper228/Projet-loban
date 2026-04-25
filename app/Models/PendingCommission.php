<?php

namespace App\Models;

use Spatie\Activitylog\LogOptions;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PendingCommission extends Model
{
    /** @use HasFactory<\Database\Factories\PendingCommissionFactory> */
    use HasFactory, HasUuids, SoftDeletes, LogsActivity;
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id',
        'transport_id',
        'company_id',
        'customer_id',
        'total_amount',
        'najah_commission',
        'company_amount',
        'status',
        'payment_method',
        'due_date',
        'paid_at',
        'paid_amount',
        'metadata'
    ];

    protected $casts = [
        'total_amount' => 'decimal:2',
        'najah_commission' => 'decimal:2',
        'company_amount' => 'decimal:2',
        'paid_amount' => 'decimal:2',
        'due_date' => 'date',
        'paid_at' => 'datetime',
        'metadata' => 'array'
    ];

    public function transport(): BelongsTo
    {
        return $this->belongsTo(Transport::class);
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    /**
     * Scope pour les commissions en retard
     */
    public function scopeOverdue($query)
    {
        return $query->where('status', 'pending')
            ->where('due_date', '<', now());
    }

    /**
     * Vérifier si la commission est en retard
     */
    public function isOverdue(): bool
    {
        return $this->status === 'pending' && $this->due_date < now();
    }

    /**
     * Calculer les jours de retard
     */
    public function daysOverdue(): int
    {
        if (!$this->isOverdue()) {
            return 0;
        }

        return $this->due_date->diffInDays(now());
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()->logAll();
    }
}
