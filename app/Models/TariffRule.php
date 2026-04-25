<?php

namespace App\Models;

use App\Http\Traits\EntrepriseScopable;
use App\Http\Traits\OnDeleteRelationsChecked;
use App\Interfaces\OnDeleteRelationsCheckable;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class TariffRule extends Model implements OnDeleteRelationsCheckable
{

    use HasFactory, LogsActivity, HasUuids, OnDeleteRelationsChecked , EntrepriseScopable;

    protected $fillable = [
        'corridor_id',
        'min_weight',
        'max_weight',
        'price_per_kg',
        'base_price',
        'extra_fee',
        'is_return_rate',
        'is_active',
        'company_id',
    ];

    protected $casts = [
        'is_return_rate' => 'boolean',
        'is_active' => 'boolean',
        'min_weight' => 'float',
        'max_weight' => 'float',
        'price_per_kg' => 'float',
        'base_price' => 'float',
        'extra_fee' => 'float',
    ];
    public function corridor()
    {
        return $this->belongsTo(Corridor::class);
    }
    public function company()
    {
        return $this->belongsTo(Company::class);
    }
    public function getRelationsMethods(): array
    {
        return [];
    }
    /**
     * Helper pour calculer le prix selon le poids.
     */
    public function computePrice(float $weight): float
    {
        $price = 0;

        if ($this->base_price) {
            $price += $this->base_price;
        }

        $price += ($weight * $this->price_per_kg);

        if ($this->extra_fee) {
            $price += $this->extra_fee;
        }

        return $price;
    }

    /**
     * Vérifie si une règle correspond à un poids donné.
     */
    public function matchesWeight(float $weight): bool
    {
        if ($this->min_weight && $weight < $this->min_weight) {
            return false;
        }

        if ($this->max_weight && $weight > $this->max_weight) {
            return false;
        }

        return true;
    }

     public function scopeCorridor($query, $corridorId)
    {
        return $query->where('corridor_id', $corridorId);
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()->logAll();
    }

}
