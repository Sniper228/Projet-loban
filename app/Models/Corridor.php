<?php

namespace App\Models;

use Spatie\Activitylog\LogOptions;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use App\Http\Traits\OnDeleteRelationsChecked;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Interfaces\OnDeleteRelationsCheckable;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Corridor extends Model implements OnDeleteRelationsCheckable
{

    use
        LogsActivity,
        SoftDeletes,
        HasUuids;

    use OnDeleteRelationsChecked;
    protected $fillable = [
        'name',
        'origin_country_id',
        'origin_city',
        'destination_country_id',
        'destination_city'
    ];
    public function getRelationsMethods(): array
    {
        return ['segments', 'truckTrips', 'tariffRules'];
    }
    public function segments()
    {
        return $this->hasMany(CorridorSegment::class);
    }
    public function originCountry()
    {
        return $this->belongsTo(Country::class, 'origin_country_id');
    }

  
    public function destinationCountry()
    {
        return $this->belongsTo(Country::class, 'destination_country_id');
    }

    public function truckTrips()
    {
        return $this->hasMany(TruckTrip::class);
    }

    public function tariffRules()
    {
        return $this->hasMany(TariffRule::class);
    }
    public function scopeInCountry($query, $countryCode)
    {
        $query->whereHas('originCountry', function ($q) use ($countryCode) {
            $q->where('code', $countryCode);
        })->whereHas('destinationCountry', function ($q) use ($countryCode) {
            $q->where('code', $countryCode);
        });
    }

    public function scopeInternational($query)
    {
        $query->whereColumn('origin_country_id', '!=', 'destination_country_id');
    }
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()->logAll();
    }
}
