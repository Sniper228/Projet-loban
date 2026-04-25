<?php

namespace App\Models;

use App\Http\Traits\EntrepriseScopable;
use App\Http\Traits\HasUniqueCode;
use App\Http\Traits\HasWallet;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

// #[ObservedBy([PiloteObserver::class])]
class Pilote extends Model implements HasMedia
{
    use HasFactory, HasWallet, LogsActivity, SoftDeletes, InteractsWithMedia, HasUuids, HasUniqueCode , EntrepriseScopable;
    protected $primaryKey = 'id';

    public $incrementing = false;

    protected $keyType = 'string';
    protected static function boot()
    {
        parent::boot();
        static::created(function ($pilote) {
            $pilote->createWalletIfNotExists();
            if ($pilote->user) {
                /**
                 * @var User
                 */
                $user = $pilote->user;

                // $guard = config('auth.defaults.guard');
                // if ($guard !== 'api') {
                //     if (!$user->hasRole('pilote', $guard)) {
                //         $user->assignRole('pilote');
                //     }
                // }
            }

            // Créer un contrat seulement si le pilote a une compagnie et qu'il n'y a pas déjà un contrat actif
            if ($pilote->company_id) {
                $existingContract = DriverContract::where('pilote_id', $pilote->id)
                    ->where('company_id', $pilote->company_id)
                    ->where('status', 'active')
                    ->whereNull('end_date')
                    ->first();

                if (!$existingContract) {
                    DriverContract::create([
                        'pilote_id' => $pilote->id,
                        'company_id' => $pilote->company_id,
                        'start_date' => now(),
                        'status' => 'active',
                    ]);
                }
            }
        });
    }
    public function driverContracts()
    {
        return $this->hasMany(DriverContract::class);
    }
    protected $hidden = [
        'deleted_at',
    ];
    public function getCodePrefix()
    {
        return 'PRT';
    }
    protected $appends = ['name'];

    protected $fillable = [
        'full_name',
        'email',
        'code',
        'phone',
        'company_id',
        'user_id',

        'address',
        'birth_date',

        'license_number',
        'license_obtained_date',
        'license_expiry_date',
        'license_type',

        'identity_card_number',
        'identity_document_type',
        'identity_card_expiry_date',

        'professional_card_number',
        'professional_card_expiry_date',

        'status',
        'is_active',
        'documents_validated',
        'documents_validation_date',
        'validator_id',

        'comments',
        'status_history'
    ];

    protected $casts = [
        'birth_date' => 'date',
        'license_obtained_date' => 'date',
        'license_expiry_date' => 'date',
        'identity_card_expiry_date' => 'date',
        'professional_card_expiry_date' => 'date',
        'documents_validation_date' => 'datetime',

        'is_active' => 'boolean',
        'documents_validated' => 'boolean',

        'status_history' => 'array',

        'status' => 'string',
        'license_type' => 'string',
        'identity_document_type' => 'string',
    ];
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function piloteInvitations()
    {
        return $this->hasMany(PiloteInvitation::class);
    }

    public function transports()
    {
        return $this->hasMany(Transport::class);
    }

    public function getNameAttribute(): string
    {
        return $this->full_name;
    }
    public function vehicleAssignments()
    {
        return $this->hasMany(VehicleAssignment::class);
    }

    public function currentVehicle()
    {
        return $this->hasOneThrough(
            Vehicle::class,
            VehicleAssignment::class,
            'pilote_id',
            'id',
            'id',
            'vehicle_id'
        )->where('vehicle_assignments.status', 'active')
            ->whereNull('vehicle_assignments.end_date');
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()->logAll();
    }

    public function registerMediaCollections(): void
    {
        // Profile photo (public - replaces existing photo field)
        $this->addMediaCollection('profile_photo')
            ->acceptsMimeTypes(['image/jpeg', 'image/png', 'image/webp'])
            ->singleFile()
            ->useDisk('media'); // Public disk

        // Identity document (National ID, Passport, Residence permit)
        $this->addMediaCollection('identity_document')
            ->acceptsMimeTypes(['image/jpeg', 'image/png', 'application/pdf'])
            ->singleFile()
            ->useDisk('media');

        // Driving license (front/back)
        $this->addMediaCollection('driving_license')
            ->acceptsMimeTypes(['image/jpeg', 'image/png', 'application/pdf'])
            ->useDisk('media');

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

        // Medical certificate (if required)
        $this->addMediaCollection('medical_certificate')
            ->acceptsMimeTypes(['image/jpeg', 'image/png', 'application/pdf'])
            ->singleFile()
            ->useDisk('media');

        // Criminal record check
        $this->addMediaCollection('criminal_record')
            ->acceptsMimeTypes(['image/jpeg', 'image/png', 'application/pdf'])
            ->singleFile()
            ->useDisk('media');

        // Vehicle inspection certificate (contrôle technique)
        $this->addMediaCollection('vehicle_inspection')
            ->acceptsMimeTypes(['image/jpeg', 'image/png', 'application/pdf'])
            ->useDisk('media');

        // Additional documents (flexible collection)
        $this->addMediaCollection('additional_documents')
            ->acceptsMimeTypes(['image/jpeg', 'image/png', 'application/pdf', 'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'])
            ->useDisk('media');
    }


    public function hasRequiredDocuments(): bool
    {
        $requiredCollections = [
            'identity_document',
            'driving_license',
            'vehicle_registration',
            'insurance_certificate'
        ];

        foreach ($requiredCollections as $collection) {
            if (!$this->hasMedia($collection)) {
                return false;
            }
        }

        return true;
    }

    public function getDocumentUrl(string $collection, int $index = 0, string $conversion = ''): ?string
    {
        $media = $this->getMedia($collection)->get($index);

        if (!$media) {
            return null;
        }

        // Public collections (profile photo)
        if ($collection === 'profile_photo') {
            return $conversion ? $media->getUrl($conversion) : $media->getUrl();
        }

        // Private collections - return secure route
        $path = $conversion ?
            $media->id . '/conversions/' . $media->file_name . '-' . $conversion . '.' . $media->extension :
            $media->id . '/' . $media->file_name;

        return route('private.media', ['path' => $path]);
    }

    public function getRequiredDocumentsList(): array
    {
        return [
            'identity_document' => [
                'name' => 'Identity Document',
                'description' => 'National ID, Passport, or Residence Permit',
                'required' => true,
                'max_files' => 1
            ],
            'driving_license' => [
                'name' => 'Driving License',
                'description' => 'Valid driving license (front and back)',
                'required' => true,
                'max_files' => 2
            ],
            'vehicle_registration' => [
                'name' => 'Vehicle Registration',
                'description' => 'Vehicle registration document (carte grise)',
                'required' => true,
                'max_files' => 2
            ],
            'insurance_certificate' => [
                'name' => 'Insurance Certificate',
                'description' => 'Valid vehicle insurance certificate',
                'required' => true,
                'max_files' => 1
            ],
            'professional_card' => [
                'name' => 'Professional Transport Card',
                'description' => 'Professional transport/taxi license',
                'required' => false,
                'max_files' => 1
            ],
            'medical_certificate' => [
                'name' => 'Medical Certificate',
                'description' => 'Medical fitness certificate for driving',
                'required' => false,
                'max_files' => 1
            ],
            'criminal_record' => [
                'name' => 'Criminal Record Check',
                'description' => 'Clean criminal record certificate',
                'required' => false,
                'max_files' => 1
            ],
            'vehicle_inspection' => [
                'name' => 'Vehicle Inspection',
                'description' => 'Technical inspection certificate',
                'required' => false,
                'max_files' => 1
            ]
        ];
    }

    public function getDocumentStatus(): array
    {
        $documents = $this->getRequiredDocumentsList();
        $status = [];

        foreach ($documents as $collection => $info) {
            $mediaCount = $this->getMedia($collection)->count();
            $status[$collection] = [
                'name' => $info['name'],
                'required' => $info['required'],
                'uploaded' => $mediaCount > 0,
                'count' => $mediaCount,
                'max_files' => $info['max_files'],
                'status' => $mediaCount > 0 ? 'uploaded' : ($info['required'] ? 'missing' : 'optional')
            ];
        }

        return $status;
    }

    public function getMissingRequiredDocuments(): array
    {
        $missing = [];
        $documents = $this->getRequiredDocumentsList();

        foreach ($documents as $collection => $info) {
            if ($info['required'] && !$this->hasMedia($collection)) {
                $missing[] = $info['name'];
            }
        }

        return $missing;
    }

    // Check if documents are expired
    public function hasExpiredDocuments(): bool
    {
        return $this->isLicenseExpired() ||
            $this->isIdentityDocumentExpired() ||
            $this->isProfessionalCardExpired();
    }

     public function scopeVehicleAssignment($query, $vehicleAssignmentId)
    {
        return $query->where('vehicle_assignment_id', $vehicleAssignmentId);
    }

    
    public function isLicenseExpired(): bool
    {
        return $this->license_expiry_date &&
            $this->license_expiry_date->isPast();
    }

    public function isIdentityDocumentExpired(): bool
    {
        return $this->identity_card_expiry_date &&
            $this->identity_card_expiry_date->isPast();
    }

    public function isProfessionalCardExpired(): bool
    {
        return $this->professional_card_expiry_date &&
            $this->professional_card_expiry_date->isPast();
    }

    public function getExpiringDocuments(int $daysAhead = 30): array
    {
        $expiring = [];
        $checkDate = now()->addDays($daysAhead);

        if ($this->license_expiry_date && $this->license_expiry_date->lte($checkDate)) {
            $expiring[] = [
                'document' => 'Driving License',
                'expiry_date' => $this->license_expiry_date,
                'days_left' => now()->diffInDays($this->license_expiry_date, false)
            ];
        }

        if ($this->identity_card_expiry_date && $this->identity_card_expiry_date->lte($checkDate)) {
            $expiring[] = [
                'document' => 'Identity Document',
                'expiry_date' => $this->identity_card_expiry_date,
                'days_left' => now()->diffInDays($this->identity_card_expiry_date, false)
            ];
        }

        if ($this->professional_card_expiry_date && $this->professional_card_expiry_date->lte($checkDate)) {
            $expiring[] = [
                'document' => 'Professional Card',
                'expiry_date' => $this->professional_card_expiry_date,
                'days_left' => now()->diffInDays($this->professional_card_expiry_date, false)
            ];
        }

        return $expiring;
    }
}
