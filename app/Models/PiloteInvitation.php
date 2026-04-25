<?php

namespace App\Models;

use App\Enums\PiloteInvitationStatus;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class PiloteInvitation extends Model
{
    use HasFactory, LogsActivity, SoftDeletes, HasUuids;

    protected $primaryKey = 'id';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'company_id',
        'pilote_id',
        'email',
        'phone',
        'token',
        'status',
        'expires_at',
        'accepted_at',
        'rejected_at',
        'message',
        'sent_by',
    ];

    protected $casts = [
        'expires_at' => 'datetime',
        'accepted_at' => 'datetime',
        'rejected_at' => 'datetime',
        'status' => PiloteInvitationStatus::class,
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($invitation) {
            if (empty($invitation->token)) {
                $invitation->token = Str::random(64);
            }
            
            if (empty($invitation->status)) {
                $invitation->status = PiloteInvitationStatus::Pending;
            }

            if (empty($invitation->expires_at)) {
                $invitation->expires_at = now()->addDays(7); // Expire dans 7 jours par défaut
            }
        });
    }

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function pilote()
    {
        return $this->belongsTo(Pilote::class);
    }

    public function sentBy()
    {
        return $this->belongsTo(User::class, 'sent_by');
    }

    public function isPending(): bool
    {
        return $this->status === PiloteInvitationStatus::Pending;
    }

    public function isAccepted(): bool
    {
        return $this->status === PiloteInvitationStatus::Accepted;
    }

    public function isRejected(): bool
    {
        return $this->status === PiloteInvitationStatus::Rejected;
    }

    public function isExpired(): bool
    {
        return $this->expires_at && $this->expires_at->isPast();
    }

    public function canBeAccepted(): bool
    {
        return $this->isPending() && !$this->isExpired();
    }

    public function accept(): bool
    {
        if (!$this->canBeAccepted()) {
            return false;
        }

        $this->update([
            'status' => PiloteInvitationStatus::Accepted,
            'accepted_at' => now(),
        ]);

        // Si le pilote n'existe pas encore, on ne peut pas créer le contrat
        // Il sera créé lors de la création du pilote
        if ($this->pilote_id) {
            // Vérifier si un contrat actif existe déjà
            $existingContract = DriverContract::where('pilote_id', $this->pilote_id)
                ->where('company_id', $this->company_id)
                ->where('status', 'active')
                ->whereNull('end_date')
                ->first();

            if (!$existingContract) {
                DriverContract::create([
                    'pilote_id' => $this->pilote_id,
                    'company_id' => $this->company_id,
                    'start_date' => now(),
                    'status' => 'active',
                ]);

                // Mettre à jour le pilote pour qu'il soit lié à la compagnie
                $this->pilote->update([
                    'company_id' => $this->company_id,
                ]);
            }
        }

        return true;
    }

    public function reject(?string $reason = null): bool
    {
        if (!$this->isPending()) {
            return false;
        }

        $this->update([
            'status' => PiloteInvitationStatus::Rejected,
            'rejected_at' => now(),
            'message' => $reason ? ($this->message . ' - Refus: ' . $reason) : $this->message,
        ]);

        return true;
    }

    public function markAsExpired(): bool
    {
        if ($this->isExpired() && $this->isPending()) {
            $this->update([
                'status' => PiloteInvitationStatus::Expired,
            ]);
            return true;
        }

        return false;
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()->logAll();
    }
}

