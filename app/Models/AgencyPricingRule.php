<?php

namespace App\Models;

use App\Enums\ValueTypeStatus;
use App\Http\Traits\EntrepriseScopable;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class AgencyPricingRule extends Model
{
    use HasFactory, LogsActivity, SoftDeletes, HasUuids, EntrepriseScopable;
    protected $primaryKey = 'id';
    public $incrementing = false;
    protected $keyType = 'string';
    protected $fillable = [
        'agency_id',
        'vehicle_type_id',
        'pricing_rule_template_id',
        'value',
        'value_type',

    ];
    protected $casts = [
        'value_type' => ValueTypeStatus::class,
    ];
    public function isPercent(): bool
    {
        return $this->value_type === ValueTypeStatus::Percent;
    }

    public function isFixed(): bool
    {
        return $this->value_type === ValueTypeStatus::Fixed;
    }

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function vehicleType()
    {
        return $this->belongsTo(VehicleType::class);
    }

    public function pricingRuleTemplate()
    {
        return $this->belongsTo(PricingRuleTemplate::class);
    }


    public function scopeVehicleType($query, $vehicleTypeId)
    {
        return $query->where('vehicle_type_id', $vehicleTypeId);
    }

    public function scopePricingRuleTemplate($query, $pricingTemplateId)
    {
        return $query->where('pricing_rule_template_id', $pricingTemplateId);
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()->logAll();
    }


}


