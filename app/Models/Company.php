<?php

namespace App\Models;

use App\Interfaces\OnDeleteRelationsCheckable;
use Illuminate\Support\Str;
use App\Http\Traits\HasWallet;
use Spatie\MediaLibrary\HasMedia;
use Illuminate\Support\Collection;
use Spatie\Activitylog\LogOptions;
use App\Http\Traits\AuthorAssigned;
use App\Http\Traits\OnDeleteRelationsChecked;
use Illuminate\Support\Facades\Log;
use App\Interfaces\AuthorAssignable;
use Illuminate\Database\Eloquent\Model;
use Filament\Models\Contracts\HasAvatar;
use Illuminate\Database\Eloquent\Builder;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\MediaLibrary\InteractsWithMedia;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Company extends Model implements HasAvatar, HasMedia, AuthorAssignable, OnDeleteRelationsCheckable
{
    use HasFactory, HasWallet, LogsActivity, SoftDeletes, InteractsWithMedia, HasUuids;
    use AuthorAssigned {
        AuthorAssigned::booted as authorAssignedBooted;
    }
    use OnDeleteRelationsChecked {
        OnDeleteRelationsChecked::booted as onDeleteRelationsCheckedBooted;
    }
    protected $primaryKey = 'id';
    public $incrementing = false;

    protected $keyType = 'string';
    protected static function boot()
    {
        parent::boot();
        static::creating(function (Company $company) {
            if (empty($company->code)) {
                $company->code = self::generateUniqueCode($company->name);
            }
            if (empty($company->slug)) {
                $company->slug = Str::slug($company->name);
            }
        });
        static::created(function ($company) {
            $company->createWalletIfNotExists();

        });
    }
    /**
     * Définit le préfixe pour les utilisateurs clients
     */

    protected function casts(): array
    {
        return [
            'contacts' => 'array',
            'is_owner' => 'boolean',
        ];
    }

    // Fillable array
    protected $fillable = [
        // Existing fields
        'commission_percentage',
        'name',
        'address',
        'contacts',
        'logo',
        'slug',
        'main',
        'code',
        'city',
        'state',
        'country_id',
        'cash_payment_blocked',
        'minimum_wallet_balance',
        'wallet_warning_threshold',
        // Business registration information
        'business_registration_number',
        'business_registration_date',

        // Economic operator card information
        'economic_operator_card_number',
        'economic_operator_card_expiry_date',

        // Responsible person identity information
        'responsible_person_name',
        'responsible_person_identity_number',
        'responsible_person_identity_type',
        'responsible_person_identity_expiry_date',

        // Tax and legal information
        'tax_identification_number',
        'vat_number',
        'legal_form',

        // Status and validation
        'status',
        'is_active',
        'documents_validated',
        'documents_validation_date',
        'validator_id',

        // Additional information
        'description',
        'comments',
        'status_history',

        // Contact details
        'website',
        'phone_secondary',
        'email_secondary'
    ];

    // Casts array
    protected $casts = [
        // Date fields
        'business_registration_date' => 'date',
        'economic_operator_card_expiry_date' => 'date',
        'responsible_person_identity_expiry_date' => 'date',
        'documents_validation_date' => 'datetime',

        // Boolean fields
        'is_active' => 'boolean',
        'documents_validated' => 'boolean',
        'main' => 'boolean',

        // JSON fields
        'status_history' => 'array',

        // Enum fields (for better IDE support)
        'status' => 'string',
        'legal_form' => 'string',
        'responsible_person_identity_type' => 'string',
    ];

    public function getRelationsMethods(): array
    {
        return [
            'members',
            'transports',
            'driverContracts',
            'agencyVehicleSettings',
            'agencyPricingRules'
        ];
    }
    protected static function booted()
    {
        parent::booted();
        self::authorAssignedBooted();
        self::onDeleteRelationsCheckedBooted();
    }
    public function country()
    {
        return $this->belongsTo(Country::class);
    }

    public function pilotes()
    {
        return $this->hasMany(Pilote::class);
    }

    public function piloteInvitations()
    {
        return $this->hasMany(PiloteInvitation::class);
    }

    public function members()
    {
        return $this->belongsToMany(User::class)->withPivot('is_owner');
    }
    public function withdrawals()
    {
        return $this->morphMany(WithdrawalRequest::class, 'ownerable');
    }
    public function transports()
    {
        return $this->hasMany(Transport::class);
    }
    public function driverContracts()
    {
        return $this->hasMany(DriverContract::class);
    }
    public function transactions()
    {
        return $this->morphMany(Transaction::class, 'owner');
    }

    public function activeDrivers()
    {
        return $this->belongsToMany(Pilote::class, 'driver_contracts')
            ->wherePivot('status', 'active')
            ->whereNull('driver_contracts.end_date');
    }
    public function vehicles()
    {
        return $this->hasMany(Vehicle::class);
    }

    public function users()
    {
        return $this->hasMany(User::class);
    }
    public function truckTrips()
    {
        return $this->hasMany(TruckTrip::class);
    }
    public function tariffRules()
    {
        return $this->hasMany(TariffRule::class);
    }

    public function agencyVehicleSettings()
    {
        return $this->hasMany(AgencyVehicleSetting::class);
    }

    public function agencyPricingRules()
    {
        return $this->hasMany(AgencyPricingRule::class);
    }

    public function scopeWithEstimatedPriceForVehiclePrime(
        Builder $query,
        string $vehicleTypeId,
        array $params
    ): Collection {
        $timezone = 'Africa/Lome';
        if (isset($params['country']) && $params['country']->timezone) {
            $timezone = $params['country']->timezone;
        }
        if (!isset($params['is_night'])) {
            $params['is_night'] = now()->setTimezone($timezone)->hour >= 18;
        }

        return $query
            ->where('country_id', $params['country']->id)
            ->with([
                'agencyVehicleSettings' => fn($q) => $q->where('vehicle_type_id', $vehicleTypeId),
                'agencyPricingRules.pricingRuleTemplate',
            ])
            ->get()
            ->filter(fn($company) => $company->agencyVehicleSettings->isNotEmpty())
            ->map(function ($company) use ($vehicleTypeId, $params) {
                $setting = $company->agencyVehicleSettings->firstWhere('vehicle_type_id', $vehicleTypeId);
                $base_price = $setting->custom_base_price ?? 0;
                $distance = $params['distance'] ?? 0;
                $distanceRule = $company->agencyPricingRules
                ->where('vehicle_type_id', $vehicleTypeId)
                ->firstWhere('pricingRuleTemplate.condition', 'distance');

                $price_per_km = $distanceRule ? $distanceRule->value : 0;
                $distance_cost = $distance * $price_per_km;
                $effective_base = max($distance_cost, $base_price);
                $total = $effective_base;
                $rules_applied = [];
                $rules_applied[] = [
                    'condition' => 'effective_base',
                    'label' => 'Tarif effectif de base',
                    'description' => "Tarif effectif de base",
                    'value_applied' => round($effective_base, 1),
                    'value_type' => 'calculated',
                    'value_type_label' => 'Calculé',
                    'raw_value' => $effective_base,
                ];
                // if ($distanceRule && $distance_cost > 0) {
                //     $rules_applied[] = [
                //         'condition' => 'distance',
                //         'label' => $distanceRule->pricingRuleTemplate->label ?? 'Distance',
                //         'description' => $distanceRule->pricingRuleTemplate->description ?? "Coût distance: {$distance} km × {$price_per_km}",
                //         'value_applied' => round($distance_cost, 1),
                //         'value_type' => $distanceRule->value_type->value,
                //         'value_type_label' => $distanceRule->value_type->getLabel(),
                //         'raw_value' => $distanceRule->value,
                //     ];
                // }
                $price = $total;
                foreach ($company->agencyPricingRules->where('vehicle_type_id', $vehicleTypeId) as $rule) {
                    $condition = $rule->pricingRuleTemplate->condition;
                    if ($condition === 'distance') {
                        continue;
                    }
                    $label = $rule->pricingRuleTemplate->label ?? ucfirst($condition);
                    $description = $rule->pricingRuleTemplate->description ?? '';
                    $apply = false;
                    $value = 0;

                    switch ($condition) {

                        case 'night':
                            if (!empty($params['is_night'])) {
                                $apply = true;
                                $value = $rule->isPercent()
                                    ? $total * $rule->value / 100
                                    : $rule->value;
                            }
                            break;

                        case 'assistance_people':
                            if (!empty($params['assistance_people'])) {
                                $apply = true;
                                $unit = $rule->isPercent()
                                    ? $total * $rule->value / 100
                                    : $rule->value;
                                $value = $unit * $params['assistance_people'];
                            }
                            break;
                        case 'fragile':
                            if (!empty($params['fragile'])) {
                                $apply = true;
                                $value = $rule->isPercent()
                                    ? $total * $rule->value / 100
                                    : $rule->value;
                            }
                            break;

                        case 'floor':
                            if (!empty($params['floor'])) {
                                $apply = true;
                                $unit = $rule->isPercent()
                                    ? $total * $rule->value / 100
                                    : $rule->value;
                                $value = $unit * $params['floor'];
                            }
                            break;
                    }
                    if ($apply) {
                        $price += $value;
                        $rules_applied[] = [
                            'condition' => $condition,
                            'label' => $label,
                            'description' => $description,
                            'value_applied' => round($value, 1),
                            'value_type' => $rule->value_type->value,
                            'value_type_label' => $rule->value_type->getLabel(),
                            'raw_value' => $rule->value,
                        ];
                    }
                }

                $calculerMontantCFA = function ($montant) {
                    $montantFixe = floor($montant / 25) * 25;
                    $montantRetranche = $montant - $montantFixe;
                    return [
                        'montant_fixe' => $montantFixe,
                        'montant_retranche' => $montantRetranche,
                    ];
                };
                $priceCFA = $calculerMontantCFA($price);
                if ($priceCFA['montant_retranche'] > 0) {
                    $rules_applied[] = [
                        'condition' => 'rounding_adjustment',
                        'label' => 'Ajustement arrondi',
                        'description' => "Montant arrondi commercial",
                        'value_applied' => -round($priceCFA['montant_retranche'], 1),
                        'value_type' => 'fixed',
                        'value_type_label' => 'Montant fixe',
                        'raw_value' => round($priceCFA['montant_retranche'], 1),
                    ];
                }

                return [
                    'company_id' => $company->id,
                    'company_name' => $company->name,
                    'company_logo' => $company->getFirstMediaUrl("company_logo"),
                    'vehicle_type_id' => VehicleType::find($vehicleTypeId)->name,
                    'base_price' => round($base_price, 1),
                    'price_per_km' => round($price_per_km, 1),
                    'distance' => $distance,
                    'effective_base' => round($effective_base, 1),
                    'estimated_price_raw' => round($price, 1),
                    'estimated_price' => $priceCFA['montant_fixe'],
                    'montant_retranche' => $priceCFA['montant_retranche'],
                    'rules_applied' => $rules_applied,
                    'is_night' => $params['is_night'],
                ];
            });
    }


    // public function scopeWithEstimatedPriceForVehicle(
    //     Builder $query,
    //     string $vehicleTypeId,
    //     array $params
    // ): Collection {
    //     $timezone = 'Africa/Lome';
    //     if (isset($params['country']) && $params['country']->timezone) {
    //         $timezone = $params['country']->timezone;
    //     }
    //     if (!isset($params['is_night'])) {
    //         $params['is_night'] = now()->setTimezone($timezone)->hour >= 18;
    //     }

    //     return $query
    //         ->where('country_id', $params['country']->id)
    //         ->with([
    //             'agencyVehicleSettings' => fn($q) => $q->where('vehicle_type_id', $vehicleTypeId),
    //             'agencyPricingRules.pricingRuleTemplate',
    //         ])
    //         ->get()
    //         ->filter(fn($company) => $company->agencyVehicleSettings->isNotEmpty())
    //         ->map(function ($company) use ($vehicleTypeId, $params) {
    //             $setting = $company->agencyVehicleSettings->firstWhere('vehicle_type_id', $vehicleTypeId);
    //             $base_price = $setting->custom_base_price ?? 0;
    //             $price_per_km = $setting->custom_price_per_km ?? 0;
    //             $distance = $params['distance'] ?? 0;
    //             $distance_extra = max($distance - 1, 0);
    //             $montant_distance = $distance_extra * $price_per_km;
    //             $total = $base_price + $montant_distance;
    //             $price = $total;
    //             $rules_applied = [];
    //             $rules_applied[] = [
    //                 'condition' => 'base_price',
    //                 'label' => 'Tarif de base',
    //                 'description' => 'Prix de base pour ce type de véhicule',
    //                 'value_applied' => round($base_price, 1),
    //                 'value_type' => 'fixed',
    //                 'value_type_label' => 'Montant fixe',
    //                 'raw_value' => $base_price,
    //             ];
    //             if ($montant_distance > 0) {
    //                 $rules_applied[] = [
    //                     'condition' => 'distance_cost',
    //                     'label' => 'Coût distance',
    //                     'description' => "Distance supplémentaire: {$distance_extra} km × {$price_per_km} F CFA",
    //                     'value_applied' => round($montant_distance, 1),
    //                     'value_type' => 'calculated',
    //                     'value_type_label' => 'Calculé',
    //                     'raw_value' => $montant_distance,
    //                 ];
    //             }

    //             foreach ($company->agencyPricingRules->where('vehicle_type_id', $vehicleTypeId) as $rule) {
    //                 $condition = $rule->pricingRuleTemplate->condition;
    //                 $label = $rule->pricingRuleTemplate->label ?? ucfirst($condition);
    //                 $description = $rule->pricingRuleTemplate->description ?? '';

    //                 if ($condition === 'distance') {
    //                     $description = "Distance supplémentaire: {$params['distance']}";
    //                 } else {
    //                     $description = $rule->pricingRuleTemplate->description ?? '';
    //                 }
    //                 $apply = false;
    //                 $value = 0;

    //                 switch ($condition) {
    //                     case 'distance':
    //                         if ($distance > 0) {
    //                             $apply = true;
    //                             $value = $rule->value * $distance;
    //                         }
    //                         break;

    //                     case 'night':
    //                         if (!empty($params['is_night'])) {
    //                             $apply = true;
    //                             $value = $rule->isPercent()
    //                                 ? $total * $rule->value / 100
    //                                 : $rule->value;
    //                         }
    //                         break;

    //                     case 'assistance_people':
    //                         if (!empty($params['assistance_people'])) {
    //                             $apply = true;
    //                             $unit = $rule->isPercent()
    //                                 ? $total * $rule->value / 100
    //                                 : $rule->value;
    //                             $value = $unit * $params['assistance_people'];
    //                         }
    //                         break;

    //                     case 'fragile':
    //                         if (!empty($params['fragile'])) {
    //                             $apply = true;
    //                             $value = $rule->isPercent()
    //                                 ? $total * $rule->value / 100
    //                                 : $rule->value;
    //                         }
    //                         break;

    //                     case 'floor':
    //                         if (!empty($params['floor'])) {
    //                             $apply = true;
    //                             $unit = $rule->isPercent()
    //                                 ? $total * $rule->value / 100
    //                                 : $rule->value;
    //                             $value = $unit * $params['floor'];
    //                         }
    //                         break;
    //                 }
    //                 if ($apply) {
    //                     $price += $value;

    //                     $rules_applied[] = [
    //                         'condition' => $condition,
    //                         'label' => $label,
    //                         'description' => $description,
    //                         'value_applied' => round($value, 1),
    //                         'value_type' => $rule->value_type->value,
    //                         'value_type_label' => $rule->value_type->getLabel(),
    //                         'raw_value' => $rule->value,
    //                     ];
    //                 }
    //             }
    //             $calculerMontantCFA = function ($montant) {
    //                 $montantFixe = floor($montant / 25) * 25;
    //                 $montantRetranche = $montant - $montantFixe;
    //                 return [
    //                     'montant_fixe' => $montantFixe,
    //                     'montant_retranche' => $montantRetranche,
    //                 ];
    //             };
    //             $priceCFA = $calculerMontantCFA($price);
    //             if ($priceCFA['montant_retranche'] > 0) {
    //                 $rules_applied[] = [
    //                     'condition' => 'rounding_adjustment',
    //                     'label' => 'Ajustement arrondi',
    //                     'description' => "Montant arrondi commercial",
    //                     'value_applied' => -round($priceCFA['montant_retranche'], 1),
    //                     'value_type' => 'fixed',
    //                     'value_type_label' => 'Montant fixe',
    //                     'raw_value' => round($priceCFA['montant_retranche'], 1),
    //                 ];
    //             }
    //             return [
    //                 'company_id' => $company->id,
    //                 'company_name' => $company->name,
    //                 'company_logo' => $company->getFirstMediaUrl("company_logo"),
    //                 'vehicle_type_id' => VehicleType::find($vehicleTypeId)->name,
    //                 'base_price' => round($base_price, 1),
    //                 'price_per_km' => round($price_per_km, 1),
    //                 'distance' => $distance,
    //                 'distance_extra' => $distance_extra,
    //                 'montant_distance' => round($montant_distance, 1),
    //                 'estimated_price_raw' => round($price, 1),
    //                 'estimated_price' => $priceCFA['montant_fixe'],
    //                 'montant_retranche' => $priceCFA['montant_retranche'],
    //                 'rules_applied' => $rules_applied,
    //                 'is_night' => $params['is_night'],
    //             ];
    //         });
    // }

    public function wallet()
    {
        return $this->morphOne(Wallet::class, 'ownerable');
    }

    public static function generateUniqueCode(string $name): string
    {
        $base = strtoupper(substr(Str::slug($name), 0, 3));
        $code = $base;
        $i = 1;

        while (self::where('code', $code)->exists()) {
            $code = $base . $i;
            $i++;
        }

        return $code;
    }

    public function getFilamentAvatarUrl(): ?string
    {
        if ($this->hasMedia('company_logo')) {
            return $this->getFirstMediaUrl('company_logo');
        }
        return null;
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()->logAll();
    }


    // Configuration des collections de médias
    public function registerMediaCollections(): void
    {
        // Company logo (public)
        $this->addMediaCollection('company_logo')
            ->acceptsMimeTypes(['image/jpeg', 'image/png', 'image/webp', 'image/svg+xml'])
            ->singleFile()
            ->useDisk('media'); // Public disk

        // Business registration certificate (carte de création d'entreprise)
        $this->addMediaCollection('business_registration_certificate')
            ->acceptsMimeTypes(['image/jpeg', 'image/png', 'application/pdf'])
            ->singleFile()
            ->useDisk('media');

        // Economic operator card (carte opérateur économique)
        $this->addMediaCollection('economic_operator_card')
            ->acceptsMimeTypes(['image/jpeg', 'image/png', 'application/pdf'])
            ->singleFile()
            ->useDisk('media');

        // Responsible person identity document (pièce d'identité du responsable)
        $this->addMediaCollection('responsible_person_identity')
            ->acceptsMimeTypes(['image/jpeg', 'image/png', 'application/pdf'])
            ->useDisk('media'); // Can have front/back

        // Tax registration certificate
        $this->addMediaCollection('tax_registration_certificate')
            ->acceptsMimeTypes(['image/jpeg', 'image/png', 'application/pdf'])
            ->singleFile()
            ->useDisk('media');

        // VAT registration certificate
        $this->addMediaCollection('vat_registration_certificate')
            ->acceptsMimeTypes(['image/jpeg', 'image/png', 'application/pdf'])
            ->singleFile()
            ->useDisk('media');

        // Articles of incorporation (statuts de l'entreprise)
        $this->addMediaCollection('articles_of_incorporation')
            ->acceptsMimeTypes(['image/jpeg', 'image/png', 'application/pdf'])
            ->singleFile()
            ->useDisk('media');

        // Operating license (licence d'exploitation)
        $this->addMediaCollection('operating_license')
            ->acceptsMimeTypes(['image/jpeg', 'image/png', 'application/pdf'])
            ->singleFile()
            ->useDisk('media');

        // Insurance certificates
        $this->addMediaCollection('insurance_certificates')
            ->acceptsMimeTypes(['image/jpeg', 'image/png', 'application/pdf'])
            ->useDisk('media');

        // Additional business documents
        $this->addMediaCollection('additional_business_documents')
            ->acceptsMimeTypes(['image/jpeg', 'image/png', 'application/pdf', 'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'])
            ->useDisk('media');
    }

    // Helper methods for document management
    public function hasRequiredBusinessDocuments(): bool
    {
        $requiredCollections = [
            'business_registration_certificate',
            'economic_operator_card',
            'responsible_person_identity'
        ];

        foreach ($requiredCollections as $collection) {
            if (!$this->hasMedia($collection)) {
                return false;
            }
        }

        return true;
    }

    public function hasExpiredBusinessDocuments(): bool
    {
        return $this->isEconomicOperatorCardExpired() ||
            $this->isResponsiblePersonIdentityExpired();
    }
    /**
     * Summary of isEconomicOperatorCardExpired
     * @return bool
     */
    public function isEconomicOperatorCardExpired(): bool
    {
        return $this->economic_operator_card_expiry_date &&
            $this->economic_operator_card_expiry_date->isPast();
    }

    public function isResponsiblePersonIdentityExpired(): bool
    {
        return $this->responsible_person_identity_expiry_date &&
            $this->responsible_person_identity_expiry_date->isPast();
    }

    public function getExpiringBusinessDocuments(int $daysAhead = 30): array
    {
        $expiring = [];
        $checkDate = now()->addDays($daysAhead);

        if ($this->economic_operator_card_expiry_date && $this->economic_operator_card_expiry_date->lte($checkDate)) {
            $expiring[] = [
                'document' => 'Economic Operator Card',
                'expiry_date' => $this->economic_operator_card_expiry_date,
                'days_left' => now()->diffInDays($this->economic_operator_card_expiry_date, false)
            ];
        }

        if ($this->responsible_person_identity_expiry_date && $this->responsible_person_identity_expiry_date->lte($checkDate)) {
            $expiring[] = [
                'document' => 'Responsible Person Identity',
                'expiry_date' => $this->responsible_person_identity_expiry_date,
                'days_left' => now()->diffInDays($this->responsible_person_identity_expiry_date, false)
            ];
        }

        return $expiring;
    }

    // Update company status with history
    public function updateCompanyStatus(string $newStatus, ?int $validatorId = null, ?string $comment = null)
    {
        $oldStatus = $this->status;
        $history = $this->status_history ?? [];

        // Add entry to history
        $history[] = [
            'old_status' => $oldStatus,
            'new_status' => $newStatus,
            'date' => now()->toISOString(),
            'validator_id' => $validatorId,
            'comment' => $comment
        ];

        $this->update([
            'status' => $newStatus,
            'status_history' => $history,
            'validator_id' => $validatorId,
            'documents_validation_date' => $newStatus === 'approved' ? now() : null,
            'documents_validated' => $newStatus === 'approved',
            'comments' => $comment
        ]);
    }

    public function canAcceptCashPayment(float $commissionRequired = 0): bool
    {
        info($commissionRequired);
        if ($this->cash_payment_blocked) {
            return false;
        }

        $wallet = $this->wallet;
        if (!$wallet) {
            return false;
        }
        return $wallet->balance >= $commissionRequired;
    }
    public function blockCashPayments(string $reason = 'Solde wallet insuffisant'): void
    {
        // $this->update([
        //     'cash_payment_blocked' => true,
        //     'last_blocked_at' => now(),
        //     'block_reason' => $reason
        // ]);

        // // Logger l'événement
        // Log::warning('Agence bloquée pour paiements cash', [
        //     'company_id' => $this->id,
        //     'company_name' => $this->name,
        //     'reason' => $reason,
        //     'wallet_balance' => $this->wallet?->balance ?? 0
        // ]);

        // Notification à l'agence
        //  $this->notify(new \App\Notifications\CashPaymentBlockedNotification($reason));
    }
    /**
     * Débloquer l'agence pour paiements cash
     */
    public function unblockCashPayments(): void
    {
        if (!$this->cash_payment_blocked) {
            return;
        }
        if ($this->wallet->balance >= $this->minimum_wallet_balance) {
            $this->update([
                'cash_payment_blocked' => false,
                'block_reason' => null
            ]);

            Log::info('Agence débloquée pour paiements cash', [
                'company_id' => $this->id,
                'company_name' => $this->name,
                'wallet_balance' => $this->wallet->balance
            ]);

            // Notification de déblocage
            //    $this->notify(new \App\Notifications\CashPaymentUnblockedNotification());
        }
    }

    /**
     * Vérifier les seuils du wallet et agir en conséquence
     */
    // public function checkWalletThresholds(): void
    // {
    //     $wallet = $this->wallet;
    //     if (!$wallet) {
    //         return;
    //     }

    //     $balance = $wallet->balance;

    //     // Seuil critique - Bloquer
    //     if ($balance < ($this->minimum_wallet_balance * 0.4)) { // 40% du minimum = critique
    //         if (!$this->cash_payment_blocked) {
    //             $this->blockCashPayments('Solde critique: ' . number_format($balance, 0, ',', ' ') . ' F CFA');
    //         }
    //     }
    //     // Seuil d'alerte - Notifier
    //     elseif ($balance <= $this->wallet_warning_threshold) {
    //         $this->notify(new \App\Notifications\WalletLowBalanceNotification($balance, $this->minimum_wallet_balance));
    //     }
    //     // Solde OK - Débloquer si nécessaire
    //     elseif ($balance >= $this->minimum_wallet_balance) {
    //         $this->unblockCashPayments();
    //     }
    // }

}
