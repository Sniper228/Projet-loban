<?php

namespace App\Models;

use Althinect\FilamentSpatieRolesPermissions\Concerns\HasSuperAdmin;
use App\Http\Traits\HasUniqueCode;
use App\Http\Traits\HasWallet;
use Filament\Models\Contracts\FilamentUser;
use Filament\Models\Contracts\HasTenants;
use Filament\Panel;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Permission\Exceptions\PermissionDoesNotExist;
use Spatie\Permission\Traits\HasRoles;


class User extends Authenticatable implements FilamentUser, HasTenants
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasApiTokens, HasFactory, HasRoles, HasSuperAdmin, HasWallet, LogsActivity, Notifiable, HasUuids, HasUniqueCode, SoftDeletes;

    protected $primaryKey = 'id';

    public $incrementing = false;

    protected $keyType = 'string';
    protected static function boot()
    {
        parent::boot();

        static::created(function ($user) {
            $user->createWalletIfNotExists();
            //    if (Request::is('api/*')) {
            $role = Role::where('name', 'user')->first();

            if ($role) {
                $user->assignRole($role);
            }
            //  }
        });

        // static::deleting(function ($post) {
        //     // Exemple : supprimer les commentaires liés
        //     $post->comments()->delete();
        // });
    }


    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'phone',
        'code',
        'password',
        'iso_code',
        'device_token',
        'phone_verified_at',
        'email_verified_at',
        'google_id',
        'iso_code',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'phone_verified_at' => 'datetime',
            'password' => 'hashed',
            'company_id' => 'integer',
        ];
    }
    public function getCodePrefix()
    {
        return 'CLI';
    }
    public function pilotes()
    {
        return $this->hasMany(Pilote::class, 'user_id');
    }
    public function driverContracts()
    {
        return $this->hasMany(DriverContract::class);
    }
    public function transports()
    {
        return $this->hasMany(Transport::class, 'customer_id', 'id');
    }

    public function companies(): mixed
    {
        return $this->belongsToMany(Company::class, 'company_user')->withPivot('is_owner');
    }
    public function transactions()
    {
        return $this->morphMany(Transaction::class, 'owner');
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function getTenants(Panel $panel): Collection
    {
        return $this->companies;
    }

    public function canAccessTenant(Model $tenant): bool
    {
        return $this->companies()->whereKey(id: $tenant)->exists();
    }
    public function getEmailVerifiedAttribute()
    {
        return (bool) $this->email_verified_at;
    }

    public function getPhoneVerifiedAttribute()
    {
        return (bool) $this->phone_verified_at;
    }

    public function canAccessPanel(Panel $panel): bool
    {

        if ($panel->getId() === 'admin') {
            /** @var \App\Models\User|null $user */
            $user = Auth::user();
            $user->hasRole('super admin');
        }

        return true;
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()->logAll();
    }

    public function checkContextPermission($permission): bool
    {
        $company = $this->resolve();
        // if (!$company) {
        //     return false;
        // }
        // app(\Spatie\Permission\PermissionRegistrar::class)
        //     ->setPermissionsTeamId($company->id);
        // if (is_string($permission)) {
        //     try {
        //         $permissionObj = Permission::findByName($permission, 'web');
        //     } catch (PermissionDoesNotExist $e) {
        //         return false;
        //     }
        // } elseif ($permission instanceof \Spatie\Permission\Models\Permission) {
        //     $permissionObj = $permission;
        // } else {
        //     return false;
        // }
        // $user = Auth::guard('api')->user();
        // if (!$user) {
        //     return false;
        // }
        // $hasPerm = $user->hasPermissionTo($permissionObj, 'api');
        // return $hasPerm;
        return \Illuminate\Support\Facades\DB::table('model_has_roles as mhr')
            ->join('roles as r', 'r.id', '=', 'mhr.role_id')
            ->join('role_has_permissions as rp', 'rp.role_id', '=', 'r.id')
            ->join('permissions as p', 'p.id', '=', 'rp.permission_id')
            ->where('mhr.model_id', $this->id)
            ->where('mhr.company_id', $company->id)
            ->where('r.guard_name', 'web')
            ->where('p.guard_name', 'web')
            ->where('p.name', $permission)
            ->exists();

    }

    public static function resolve(): ?Company
    {
        $request = request();

        $id =
            $request->input('filter.company_id')
            ?? $request->input('filter.entreprise')
            ?? $request->input('data.attributes.company_id')
            ?? $request->input('data.relationships.company.data.id')
            ?? $request->integer('company_id');

        if (!$id) {
            return null;
        }
        $user = Auth::user();
        return $user->companies()
            ->where('companies.id', $id)
            ->first();
    }
}
