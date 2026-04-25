<?php

namespace App\Models;

use Spatie\Activitylog\LogOptions;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class DriverContract extends Model
{
    /** @use HasFactory<\Database\Factories\DriverContractFactory> */
    use HasFactory, HasUuids, LogsActivity;

    protected $primaryKey = 'id';

    public $incrementing = false;

    protected $keyType = 'string';
    protected $fillable = [
        'pilote_id',
        'company_id',
        'start_date',
        'end_date',
        'status',
        'notes',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
    ];

    public function pilote()
    {
        return $this->belongsTo(Pilote::class);
    }

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function transports()
    {
        return $this->hasMany(Transport::class);
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('status', 'active')
            ->whereNull('end_date');
    }

    public function scopeForCompany($query, $companyId)
    {
        return $query->where('company_id', $companyId);
    }

    // Helper
    public function isActive(): bool
    {
        return $this->status === 'active' && is_null($this->end_date);
    }

    public function terminate(?string $reason = null)
    {
        $this->update([
            'end_date' => now(),
            'status' => 'terminated',
            'notes' => $reason,
        ]);
    }

    public function getRelationsMethods(): array
    {
        return ['vehicles', 'agencyPricingRules', 'agencyVehicleSettings'];
    }

       public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()->logAll();
    }
}
