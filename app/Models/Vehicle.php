<?php

namespace App\Models;

use App\Http\Traits\EntrepriseScopable;
use App\Http\Traits\OnDeleteRelationsChecked;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Vehicle extends Model implements HasMedia
{
    use HasFactory, LogsActivity, HasUuids, SoftDeletes, InteractsWithMedia, OnDeleteRelationsChecked , EntrepriseScopable;
    protected $primaryKey = 'id';

    public $incrementing = false;

    protected $keyType = 'string';
    protected $fillable = [
        'company_id',
        'capacity',
        'vehicle_type_id',
        'registration_number',
        'model',
        'year',
        'type',
        'color',
        'brand',
        'mileage'
    ];
    protected static function booted()
    {
        static::updated(function ($model) {

        });
    }

    public function getRelationsMethods(): array
    {
        return ['assignments', 'currentAssignment'];
    }
    public function getObjectName(): string
    {
        return "{$this->brand} {$this->model}";
    }
    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function vehicleType()
    {
        return $this->belongsTo(VehicleType::class, );
    }
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()->logAll();
    }
    public function assignments()
    {
        return $this->hasMany(VehicleAssignment::class);
    }

    public function currentAssignment()
    {
        return $this->hasOne(VehicleAssignment::class)->where('status', 'active')->whereNull('end_date');
    }

    public function registerMediaCollections(): void
    {

        // Vehicle registration (carte grise)
        $this->addMediaCollection('vehicle_registration')
            ->acceptsMimeTypes(['image/jpeg', 'image/png', 'application/pdf'])
            ->useDisk('media');

        // Insurance certificate
        $this->addMediaCollection('insurance_certificate')
            ->acceptsMimeTypes(['image/jpeg', 'image/png', 'application/pdf'])
            ->useDisk('media');

        // Professional transport card
        $this->addMediaCollection('professional_card')
            ->acceptsMimeTypes(['image/jpeg', 'image/png', 'application/pdf'])
            ->singleFile()
            ->useDisk('media');

        // Criminal record check
        $this->addMediaCollection('criminal_record')
            ->acceptsMimeTypes(['image/jpeg', 'image/png', 'application/pdf'])
            ->singleFile()
            ->useDisk('private_media');

        // Vehicle inspection certificate (contrôle technique)
        $this->addMediaCollection('vehicle_inspection')
            ->acceptsMimeTypes(['image/jpeg', 'image/png', 'application/pdf'])
            ->useDisk('private_media');

        // Additional documents (flexible collection)
        $this->addMediaCollection('additional_documents')
            ->acceptsMimeTypes(['image/jpeg', 'image/png', 'application/pdf', 'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'])
            ->useDisk('private_media');
    }
}
