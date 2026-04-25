<?php

namespace App\Models;

use App\Http\Traits\OnDeleteRelationsChecked;
use App\Interfaces\OnDeleteRelationsCheckable;
use Spatie\Activitylog\LogOptions;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class PricingRuleTemplate extends Model implements OnDeleteRelationsCheckable
{
    use HasFactory, LogsActivity, HasUuids, OnDeleteRelationsChecked;
    protected $primaryKey = 'id';

    public $incrementing = false;

    protected $keyType = 'string';
    protected $fillable = [
        'label',
        'description',
        'condition',
    ];
    public function getRelationsMethods(): array
    {
        return ['agencyPricingRules'];
    }
    public function agencyPricingRules()
    {
        return $this->hasMany(AgencyPricingRule::class);
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()->logAll();
    }
}
