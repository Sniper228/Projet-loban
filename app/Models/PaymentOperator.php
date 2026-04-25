<?php

namespace App\Models;

use Spatie\MediaLibrary\HasMedia;
use Spatie\Activitylog\LogOptions;
use App\Http\Traits\AuthorAssigned;
use App\Interfaces\AuthorAssignable;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\MediaLibrary\InteractsWithMedia;
use App\Http\Traits\OnDeleteRelationsChecked;
use App\Interfaces\OnDeleteRelationsCheckable;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class PaymentOperator extends Model implements HasMedia, AuthorAssignable, OnDeleteRelationsCheckable
{
    /** @use HasFactory<\Database\Factories\PaymentOperatorFactory> */
    use HasUuids, SoftDeletes, HasUuids, LogsActivity, InteractsWithMedia;
    use AuthorAssigned {
        AuthorAssigned::booted as authorAssignedBooted;
    }
    use OnDeleteRelationsChecked {
        OnDeleteRelationsChecked::booted as onDeleteRelationsCheckedBooted;
    }
    protected $primaryKey = 'id';

    public $incrementing = false;

    protected $keyType = 'string';
    protected $fillable = ['code', 'name', 'adapter_class', 'config', 'is_active', 'created_by', 'updated_by'];

    protected $casts = [
        'config' => 'array',
        'is_active' => 'boolean'
    ];
    protected static function booted()
    {
        parent::booted();
        self::authorAssignedBooted();
        self::onDeleteRelationsCheckedBooted();
    }
    public function getRelationsMethods(): array
    {
        return [
            'countries'
        ];
    }
    public function countries(): BelongsToMany
    {
        return $this->belongsToMany(Country::class, 'country_operators')
            ->withPivot('id', 'specific_config', 'is_active')
            ->wherePivot('is_active', true);
    }
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()->logAll();
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('ico')
            ->acceptsMimeTypes(['image/jpeg', 'image/png', 'image/webp', 'image/svg+xml'])
            ->singleFile()
            ->useDisk('media');

    }

    public function scopeForCountry($query, string $identifier)
    {
        return $query->whereHas('countries', function ($q) use ($identifier) {
            $q->where(function ($subQ) use ($identifier) {
                $subQ->where('name', 'LIKE', "%{$identifier}%")
                    ->orWhere('code', $identifier)
                    ->orWhere('code_alpha3', $identifier);
            })->where('country_operators.is_active', true);
        });
    }
}
