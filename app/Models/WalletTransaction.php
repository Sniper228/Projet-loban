<?php

namespace App\Models;

use Spatie\Activitylog\LogOptions;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class WalletTransaction extends Model
{
    use LogsActivity, SoftDeletes, HasUuids;
    protected $primaryKey = 'id';
    public $incrementing = false;
    protected $keyType = 'string';
    protected $fillable = [
        'wallet_id',
        'type',
        'amount',
        'balance_before',
        'balance_after',
        'reference',
        'description',
        'metadata',
        'status',
        'related_user_id',
        'related_entity_type',
        'related_entity_id',
        'processed_by'
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'balance_before' => 'decimal:2',
        'balance_after' => 'decimal:2',
        'metadata' => 'array',
    ];
    /**
     * Boot method pour définir les hooks du model
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($transaction) {
            if (empty($transaction->reference)) {
                $transaction->reference = self::generateUniqueTransactionReference();
            }
        });
    }
    /**
     * Générer une référence de transaction unique
     * Format: TRX_timestamp_year_month_LB
     */
    private static function generateUniqueTransactionReference(): string
    {
        $maxAttempts = 5;
        $attempt = 0;

        do {
            // Générer une référence plus unique
            $reference = 'TXN_' . date('YmdHis') . '_' . uniqid() . '_' . mt_rand(1000, 9999);

            // Vérifier l'unicité
            $exists = self::where('reference', $reference)->exists();
            $attempt++;

            if (!$exists) {
                return $reference;
            }

            // Attendre un peu avant le prochain essai
            usleep(1000); // 1ms

        } while ($attempt < $maxAttempts);

        // Si on arrive ici, générer avec un UUID pour garantir l'unicité
        return 'TXN_' . \Illuminate\Support\Str::uuid();
    }
    public function wallet()
    {
        return $this->belongsTo(Wallet::class);
    }

    public function relatedUser()
    {
        return $this->belongsTo(User::class, 'related_user_id');
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()->logAll();
    }
}
