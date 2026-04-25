<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Permission\Models\Role as ModelsRole;

class Role extends ModelsRole
{
    use LogsActivity, HasUuids;
    protected $primaryKey = 'id';

    public $incrementing = false;

    protected $keyType = 'string';
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()->logAll();
    }

    public function company()
    {
        return $this->belongsTo(Company::class, 'company_id');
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
