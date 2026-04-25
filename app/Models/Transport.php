<?php

namespace App\Models;

use App\Enums\PaymentMethod;
use App\Enums\TransportPaymentMethod;
use App\Enums\TransportType;
use App\Http\Traits\EntrepriseScopable;
use App\Observers\TransportObserver;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Log;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;


#[ObservedBy([TransportObserver::class])]
class Transport extends Model implements HasMedia
{
    use HasFactory, LogsActivity, SoftDeletes, HasUuids, InteractsWithMedia, EntrepriseScopable;
    protected $primaryKey = 'id';
    public $incrementing = false;
    protected $keyType = 'string';
    protected $fillable = [
        'customer_id',
        'company_id',
        'pilote_id',
        'country_id',
        'departure_address',
        'arrival_address',
        'distance',
        'weight',
        'total_price',
        'rules_applied',
        'transport_type',
        'status',
        'note',
        'departure_latitute',
        'departure_longitude',
        'arrival_latitute',
        'arrival_longitude',
        'title',
        'assistance_count',
        'reference',
        'code',
        'fragile',
        'floor',
        'commission',
        'vehicle_type_id',
        'truck_trip_id',
        'accepted_at',
        'progressed_at',
        'completed_at',
        'canceled_at',
        'payment_status',
        'payment_processed_at',
        'payment_failed_at',
        'payment_error',
        'arrival_contact',
        'payment_status',
        'departure_contact',
        'payment_method',
        'created_by',
        'updated_by',
        'insurance_provider',
        'liability_waiver_accepted_at',
    ];



    const PAYMENT_METHOD_CASH = 'cash_on_delivery';
    const PAYMENT_METHOD_ONLINE = 'online';
    protected static function boot()
    {
        parent::boot();
        static::saving(function ($transport) {
            if (
                $transport->departure_latitute && $transport->departure_longitude &&
                $transport->arrival_latitute && $transport->arrival_longitude
            ) {
                $transport->distance = $transport->calculerDistanceKm();
            }
        });
        static::creating(function (Transport $transport) {
            if ($transport->insurance_provider == 'company') {
                $transport->liability_waiver_accepted_at = null;
            }
            if ($transport->insurance_provider == 'client') {
                $transport->liability_waiver_accepted_at = null;
            }
            if ($transport->insurance_provider == 'none') {
                if (is_null($transport->liability_waiver_accepted_at)) {
                    $transport->liability_waiver_accepted_at = Carbon::now();
                }
            }
            $transport->country_id = $transport->company->country->id;
            $transport->commission = $transport->company->commission_percentage;
            $transport->status = 'pending';
            $transport->code = str_pad(random_int(0, 999), 3, '0', STR_PAD_LEFT);
            if ($transport->company_id && !$transport->reference) {
                $company = $transport->company;
                $prefix = strtoupper($company->code);
                $year = Carbon::now()->year;

                $lastRef = self::withTrashed()
                    ->where('company_id', $transport->company_id)
                    ->whereYear('created_at', $year)
                    ->orderByDesc('created_at')
                    ->value('reference');

                $lastIncrement = 0;
                if ($lastRef && preg_match('/(\d{4})$/', $lastRef, $matches)) {
                    $lastIncrement = (int) $matches[1];
                }
                $newIncrement = str_pad($lastIncrement + 1, 4, '0', STR_PAD_LEFT);

                $transport->reference = "{$prefix}{$year}{$newIncrement}";
            }
        });

    }

    public function calculerDistanceKm(): float
    {
        $lat1 = $this->departure_latitute;
        $lon1 = $this->departure_longitude;
        $lat2 = $this->arrival_latitute;
        $lon2 = $this->arrival_longitude;
        $rayon_terre = 6371;
        $lat1_rad = deg2rad($lat1);
        $lon1_rad = deg2rad($lon1);
        $lat2_rad = deg2rad($lat2);
        $lon2_rad = deg2rad($lon2);
        $diff_lat = $lat2_rad - $lat1_rad;
        $diff_lon = $lon2_rad - $lon1_rad;
        $a = sin($diff_lat / 2) ** 2 + cos($lat1_rad) * cos($lat2_rad) * sin($diff_lon / 2) ** 2;
        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));
        $distance = $rayon_terre * $c;

        return round($distance, 1);
    }

    public static function distantceInKm(
        float $lat1,
        float $lon1,
        float $lat2,
        float $lon2
    ): float {
        $rayon_terre = 6371;

        $lat1_rad = deg2rad($lat1);
        $lon1_rad = deg2rad($lon1);
        $lat2_rad = deg2rad($lat2);
        $lon2_rad = deg2rad($lon2);

        $diff_lat = $lat2_rad - $lat1_rad;
        $diff_lon = $lon2_rad - $lon1_rad;

        $a = sin($diff_lat / 2) ** 2 + cos($lat1_rad) * cos($lat2_rad) * sin($diff_lon / 2) ** 2;
        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        $distance = $rayon_terre * $c;

        return round($distance, 1);
    }
    public function registerMediaCollections(): void
    {
        // Proof of transport
        $this->addMediaCollection('proof')
            ->acceptsMimeTypes(['image/jpeg', 'image/png', 'image/webp', 'image/svg+xml'])
            ->singleFile()
            ->useDisk('media');

        // Insurance certificate
        $this->addMediaCollection('insurance_certificate')
            ->acceptsMimeTypes(['image/jpeg', 'image/png', 'application/pdf', 'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'])
            ->singleFile()
            ->useDisk('media');
    }
    protected function casts(): array
    {
        return [
            'fragile' => 'boolean',
            'distance' => 'float',
            'floor' => 'integer',
            'assistance_count' => 'integer',
            'departure_latitute' => 'float',
            'departure_longitude' => 'float',
            'arrival_latitute' => 'float',
            'arrival_longitude' => 'float',
            'payment_method' => TransportPaymentMethod::class,
            'rules_applied' => 'array',
            'transport_type' => TransportType::class,
        ];
    }

    public function customer()
    {
        return $this->belongsTo(User::class, 'customer_id');
    }
    public function vehicleType()
    {
        return $this->belongsTo(VehicleType::class, );
    }
    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function pilote()
    {
        return $this->belongsTo(Pilote::class);
    }
    public function country()
    {
        return $this->belongsTo(Country::class);
    }

    public function truckTrip()
    {
        return $this->belongsTo(TruckTrip::class);
    }

    protected $hidden = [
        'deleted_at',
    ];



    public function scopeAsPilote(Builder $query, $userId): Builder
    {
        $pilote = \App\Models\Pilote::with([
            'driverContracts' => function ($q) {
                $q->where('status', 'active')->orderByDesc('start_date');
            }
        ])->where('user_id', $userId)->first();

        if (!$pilote) {
            return $query->whereNull('id');
        }

        $contract = $pilote->driverContracts->first();

        if (!$contract) {
            return $query->whereNull('id');
        }

        return $query->where('company_id', $contract->company_id);
    }

    public function scopeVehicle($query, $vehicleId)
    {
        return $query->where('vehicle_id', $vehicleId);
    }
    public function scopeVehicleType($query, $vehicleTypeId)
    {
        return $query->where('vehicle_type_id', $vehicleTypeId);
    }

    public function scopePilote($query, $piloteId)
    {
        return $query->where('pilote_id', $piloteId);
    }

    public function scopeTransportType($query, $transportType)
    {
        return $query->where('transport_type', $transportType);
    }

    public function scopeAsCustomer(Builder $query, $userId): Builder
    {
        return $query->where('customer_id', $userId);
    }



    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()->logAll();
    }
}
