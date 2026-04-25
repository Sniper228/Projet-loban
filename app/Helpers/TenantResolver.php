<?php

namespace App\Helpers;

use App\Models\User;
use App\Models\Company;
use Illuminate\Http\Request;

class TenantResolver
{
    /**
     * Résout le tenant courant pour un user et une requête.
     *
     * @param User $user
     * @param Request|null $request
     * @return Company|null
     */
    public static function resolve(User $user, ?Request $request = null): ?Company
    {
        $request ??= request();

        $id =
            $request->input('filter.company_id')
            ?? $request->input('filter.entreprise')
            ?? $request->input('data.attributes.company_id')
            ?? $request->input('data.relationships.company.data.id')
            ?? $request->integer('company_id');


        if (!$id) {
            return null;
        }

        return $user->companies()
            ->where('companies.id', $id)
            ->first();
    }
}
