<?php

namespace App\Models;

use Spatie\Activitylog\LogOptions;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use App\Http\Traits\OnDeleteRelationsChecked;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Interfaces\OnDeleteRelationsCheckable;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Country extends Model implements OnDeleteRelationsCheckable
{
    use
        LogsActivity,
        SoftDeletes,
        HasUuids;

    use OnDeleteRelationsChecked;
    protected $primaryKey = 'id';

    public $incrementing = false;

    protected $keyType = 'string';
    protected $fillable = [
        'name',
        'code',
        'code_alpha3',
        'currency_code',
        'phone_prefix',
        'timezone',
        'is_active',
    ];

    public function getRelationsMethods(): array
    {
        return ['companies'];
    }
    public function getObjectName(): string
    {
        return $this->name;
    }

    public function companies()
    {
        return $this->hasMany(Company::class);
    }

    public function users()
    {
        return $this->hasManyThrough(User::class, Company::class);
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()->logAll();
    }
}
