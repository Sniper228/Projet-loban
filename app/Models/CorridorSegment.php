<?php

namespace App\Models;

use Spatie\Activitylog\LogOptions;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use App\Http\Traits\OnDeleteRelationsChecked;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Interfaces\OnDeleteRelationsCheckable;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class CorridorSegment extends Model implements OnDeleteRelationsCheckable
{

    use
        LogsActivity,
        SoftDeletes,
        HasUuids;

    use OnDeleteRelationsChecked;
    public function getRelationsMethods(): array
    {
        return [];
    }


    protected $fillable = ['corridor_id', 'order', 'city_from', 'city_to', 'distance_km'];

    public function corridor()
    {
        return $this->belongsTo(Corridor::class);
    }


    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()->logAll();
    }
}
