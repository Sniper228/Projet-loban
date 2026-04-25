<?php
namespace App\Http\Traits;


use App\Helpers\TenantResolver;
use App\Models\Company;
use App\Models\Scopes\EntrepriseScope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

trait EntrepriseScopable
{
    protected static function bootEntrepriseScopable()
    {

        static::addGlobalScope(new EntrepriseScope);
        static::saving(function ($model) {
            $user = auth('api')->user();

            if (!$user) {
                return;
            }

            $tenant = TenantResolver::resolve(auth('api')->user());
       

            if ($user->roles()->whereNull('model_has_roles.company_id')->exists()) {
                request()->attributes->set('current_entreprise', null);
                app(\Spatie\Permission\PermissionRegistrar::class)->setPermissionsTeamId(null);

                return;
            }

            if (!$tenant) {
                abort(404);
            }

            request()->attributes->set('current_entreprise', $tenant->id);
            app(\Spatie\Permission\PermissionRegistrar::class)->setPermissionsTeamId($tenant->id);

            if (!$model->company_id) {
                $model->company_id = $tenant->id;
            }
            if ($model->company_id && $model->company_id != $tenant->id) {
                abort(403, );
            }
        });
    }

    public function getCompany(): ?Company
    {
        return $this->company;
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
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
