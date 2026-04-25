<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Spatie\Permission\PermissionRegistrar;
use Symfony\Component\HttpFoundation\Response;

class AssignTeamContext
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (auth('api')->check()) {
            $entrepriseId = $this->resolveEntrepriseId($request);
            if ($entrepriseId) {
                app(PermissionRegistrar::class)->setPermissionsTeamId($entrepriseId);
                $request->merge(['current_entreprise' => $entrepriseId]);
            }
        }
        return $next($request);
    }


    private function resolveEntrepriseId(Request $request): ?string
    {
        $filter = $request->query('filter', []);

        if (!empty($filter['entreprise'])) {
            return (string) $filter['entreprise'];
        }

        $attributeId = $request->input('data.attributes.company_id');
        if (!empty($attributeId)) {
            return (string) $attributeId;
        }

        $relationshipId = $request->input('data.relationships.company.data.id');
        if (!empty($relationshipId)) {
            return (string) $relationshipId;
        }

        $direct = $request->input('company_id');
        if (!empty($direct)) {
            return (string) $direct;
        }

        return null;
    }
}
