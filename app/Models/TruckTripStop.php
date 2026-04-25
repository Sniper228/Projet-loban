<?php

namespace App\Models;

use Spatie\Activitylog\LogOptions;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use App\Http\Traits\OnDeleteRelationsChecked;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Interfaces\OnDeleteRelationsCheckable;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class TruckTripStop extends Model implements OnDeleteRelationsCheckable
{

    use LogsActivity, SoftDeletes, HasUuids;

    use OnDeleteRelationsChecked;

    protected $fillable = ['truck_trip_id', 'company_id','city', 'pickup_capacity', 'delivery_capacity', 'sequence'];
    public function getRelationsMethods(): array
    {
        return [];
    }
    public function company()
    {
        return $this->belongsTo(Company::class);
    }
    public function truckTrip()
    {
        return $this->belongsTo(TruckTrip::class);
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()->logAll();
    }
}
