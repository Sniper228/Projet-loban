<?php

namespace App\Models;

use App\Http\Traits\EntrepriseScopable;
use App\Http\Traits\OnDeleteRelationsChecked;
use App\Interfaces\OnDeleteRelationsCheckable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Collection;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class TruckTrip extends Model implements OnDeleteRelationsCheckable
{

    use LogsActivity, SoftDeletes, EntrepriseScopable, HasUuids;

    use OnDeleteRelationsChecked;

    protected $fillable = [
        'corridor_id',
        'vehicle_id',
        'departure_date',
        'arrival_date',
        'total_capacity_kg',
        'available_capacity_kg',
        'is_return_trip',
        'company_id',
        'status',
        'vehicle_type_id'
    ];
    protected $casts = [
        'is_return_trip' => 'boolean',

    ];
    public function getRelationsMethods(): array
    {
        return ['bookings', 'stops'];
    }
    public function company()
    {
        return $this->belongsTo(Company::class);
    }
    public function corridor()
    {
        return $this->belongsTo(Corridor::class);
    }

    public function truck()
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function stops()
    {
        return $this->hasMany(TruckTripStop::class);
    }

    public function bookings()
    {
        return $this->hasMany(Transport::class);
    }
    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class);
    }
    public function vehicleType()
    {
        return $this->belongsTo(VehicleType::class);
    }
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()->logAll();
    }

    /**
     * Scope pour calculer les prix estimés des truck trips avec les règles de tarif
     *
     * @param Builder $query
     * @param float $weight Poids en kg
     * @param array $params Paramètres additionnels (corridor_id, is_return_trip, etc.)
     * @return Collection
     */
    public function scopeWithEstimatedPriceForWeight(
        Builder $query,
        float $weight,
        array $params = []
    ): Collection {
        $corridorId = $params['corridor_id'] ?? null;
        $isReturnTrip = $params['is_return_trip'] ?? false;
        return $query
            ->when($corridorId, fn($q) => $q->where('corridor_id', $corridorId))
            ->where('status', '!=', 'canceled')
            //   ->where('available_capacity_tons', '>=', $weight)
            ->with([
                'corridor.tariffRules' => fn($q) => $q->where('is_active', true)
                    ->where('is_return_rate', $isReturnTrip)
                ,
                'corridor.originCountry',
                'corridor.destinationCountry',
                'vehicle.vehicleType',
                'vehicle.company',
            ])
            ->get()
            ->filter(function (TruckTrip $truckTrip) use ($weight) {
                return $truckTrip->corridor &&
                    $truckTrip->corridor->tariffRules->isNotEmpty() &&
                    $truckTrip->corridor->tariffRules->contains(fn(TariffRule $rule) => $rule->matchesWeight($weight));
            })
            ->map(function (TruckTrip $truckTrip) use ($weight) {
                /** @var TariffRule $matchingRule */
                $matchingRule = $truckTrip->corridor->tariffRules
                    ->filter(fn($rule) => $rule->matchesWeight($weight))
                    ->first();

                if (!$matchingRule) {
                    return null;
                }

                $base_price = $matchingRule->base_price ?? 0;
                $price_per_kg = $matchingRule->price_per_kg ?? 0;
                $weight_cost = $weight * $price_per_kg;
                $extra_fee = $matchingRule->extra_fee ?? 0;

                $total = $base_price + $weight_cost + $extra_fee;
                $price = $total;

                $rules_applied = [];

                if ($base_price > 0) {
                    $rules_applied[] = [
                        'condition' => 'base_price',
                        'label' => 'Prix de base',
                        'description' => 'Prix de base pour ce corridor',
                        'value_applied' => round($base_price, 1),
                        'value_type' => 'fixed',
                        'value_type_label' => 'Montant fixe',
                        'raw_value' => $base_price,
                    ];
                }

                if ($weight_cost > 0) {
                    $rules_applied[] = [
                        'condition' => 'weight',
                        'label' => 'Coût du poids',
                        'description' => "Poids: {$weight} tonnes ({$weight} kg) × {$price_per_kg} F CFA/kg",
                        'value_applied' => round($weight_cost, 1),
                        'value_type' => 'calculated',
                        'value_type_label' => 'Calculé',
                        'raw_value' => $weight_cost,
                    ];
                }

                if ($extra_fee > 0) {
                    $rules_applied[] = [
                        'condition' => 'extra_fee',
                        'label' => 'Frais supplémentaires',
                        'description' => 'Frais supplémentaires pour ce corridor',
                        'value_applied' => round($extra_fee, 1),
                        'value_type' => 'fixed',
                        'value_type_label' => 'Montant fixe',
                        'raw_value' => $extra_fee,
                    ];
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
                    'truck_trip_id' => $truckTrip->id,
                    'corridor_id' => $truckTrip->corridor_id,
                    'corridor_name' => $truckTrip->corridor->name ?? '',
                    'origin_city' => $truckTrip->corridor->origin_city ?? '',
                    'destination_city' => $truckTrip->corridor->destination_city ?? '',
                    'departure_date' => $truckTrip->departure_date,
                    'arrival_date' => $truckTrip->arrival_date,
                    'total_capacity_kg' => $truckTrip->total_capacity_kg,
                    'available_capacity_kg' => $truckTrip->available_capacity_kg,
                    'is_return_trip' => $truckTrip->is_return_trip,
                    'status' => $truckTrip->status,
                    'vehicle_id' => $truckTrip->vehicle_id,
                    'vehicle_registration' => $truckTrip->vehicle->registration_number ?? '',
                    'vehicle_type' => $truckTrip->vehicle->vehicleType->name ?? '',
                    'company_id' => $truckTrip->vehicle->company->id ?? null,
                    'company_name' => $truckTrip->vehicle->company->name ?? '',
                    'company_logo' => $truckTrip->vehicle->company->getFirstMediaUrl("company_logo") ?? null,
                    'weight' => $weight,
                    'weight_kg' => $weight,
                    'base_price' => round($base_price, 1),
                    'price_per_kg' => round($price_per_kg, 1),
                    'weight_cost' => round($weight_cost, 1),
                    'extra_fee' => round($extra_fee, 1),
                    'estimated_price_raw' => round($price, 1),
                    'estimated_price' => $priceCFA['montant_fixe'],
                    'montant_retranche' => $priceCFA['montant_retranche'],
                    'rules_applied' => $rules_applied,
                ];
            })
            ->filter();
    }


     public function scopeVehicle($query, $vehicleId)
    {
        return $query->where('vehicle_id', $vehicleId);
    }

     public function scopeCorridor($query, $corridorId )
    {
        return $query->where('corridor_id', $corridorId);
    }

    public function scopeEntreprise(Builder $query, ?string $companyId): Builder
    {
        if ($companyId) {
            return $query->where($this->getTable() . '.company_id', '=', $companyId);
        } else {
            return $query->whereNull($this->getTable() . '.company_id');
        }
    }
}
