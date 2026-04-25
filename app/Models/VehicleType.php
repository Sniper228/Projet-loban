<?php

namespace App\Models;

use App\Http\Traits\OnDeleteRelationsChecked;
use App\Interfaces\OnDeleteRelationsCheckable;
use Spatie\MediaLibrary\HasMedia;
use Spatie\Activitylog\LogOptions;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\MediaLibrary\InteractsWithMedia;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class VehicleType extends Model implements HasMedia, OnDeleteRelationsCheckable
{
    use HasFactory, LogsActivity, SoftDeletes, InteractsWithMedia, HasUuids, OnDeleteRelationsChecked;
    protected $primaryKey = 'id';

    public $incrementing = false;

    protected $keyType = 'string';
    protected $fillable = [
        'name',
        'description',
        'icon',
        'status'
    ];
    public function getRelationsMethods(): array
    {
        return ['vehicles', 'agencyPricingRules', 'agencyVehicleSettings'];
    }
    public function vehicles()
    {
        return $this->hasMany(Vehicle::class);
    }
    public function agencyPricingRules()
    {
        return $this->hasMany(AgencyPricingRule::class);
    }

    public function truckTrips()
    {
        return $this->hasMany(TruckTrip::class);
    }
    public function agencyVehicleSettings()
    {
        return $this->hasMany(AgencyVehicleSetting::class);
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()->logAll();
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('icon')
            ->acceptsMimeTypes(['image/jpeg', 'image/png', 'image/webp', 'image/svg+xml'])
            ->singleFile()
            ->useDisk('media');
    }
}
