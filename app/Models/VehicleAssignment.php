<?php

namespace App\Models;

use App\Http\Traits\EntrepriseScopable;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class VehicleAssignment extends Model
{
    use HasFactory, HasUuids, LogsActivity , EntrepriseScopable;

    protected $fillable = [
        'vehicle_id',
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

    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function pilote()
    {
        return $this->belongsTo(Pilote::class);
    }

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active')->whereNull('end_date');
    }


    
    public function terminate($note = null)
    {
        $this->update([
            'end_date' => now(),
            'status' => 'ended',
            'notes' => $note,
        ]);
    }


    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()->logAll();
    }
}
