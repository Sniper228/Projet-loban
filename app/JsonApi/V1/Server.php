<?php

namespace App\JsonApi\V1;

use Roles\RoleSchema;
use Users\UserSchema;
use Pilotes\PiloteSchema;
use Vehicles\VehicleSchema;
use Transports\TransportSchema;
use TruckTrips\TruckTripSchema;
use Permissions\PermissionSchema;
use TariffRules\TariffRuleSchema;
use VehicleTypes\VehicleTypeSchema;
use Illuminate\Support\Facades\Auth;
use AgencyPricingRules\AgencyPricingRuleSchema;
use VehicleAssignments\VehicleAssignmentSchema;
use PricingRuleTemplates\PricingRuleTemplateSchema;
use Companies\CompanySchema;
use Countries\CountrySchema;
use Corridors\CorridorSchema;
use DriverContracts\DriverContractSchema;

use LaravelJsonApi\Core\Server\Server as BaseServer;

class Server extends BaseServer
{

    /**
     * The base URI namespace for this server.
     *
     * @var string
     */
    protected string $baseUri = '/api/v1';

    /**
     * Bootstrap the server when it is handling an HTTP request.
     *
     * @return void
     */
    public function serving(): void
    {
        // no-op
        Auth::shouldUse('api');
    }

    /**
     * Get the server's list of schemas.
     *
     * @return array
     */
    protected function allSchemas(): array
    {
        return [
            AgencyPricingRules\AgencyPricingRuleSchema::class,
            Permissions\PermissionSchema::class,
            Pilotes\PiloteSchema::class,
            PricingRuleTemplates\PricingRuleTemplateSchema::class,
            Roles\RoleSchema::class,
            TariffRules\TariffRuleSchema::class,
            Transports\TransportSchema::class,
            TruckTrips\TruckTripSchema::class,
            Users\UserSchema::class,
            VehicleAssignments\VehicleAssignmentSchema::class,
            Vehicles\VehicleSchema::class,
            VehicleTypes\VehicleTypeSchema::class,
            Companies\CompanySchema::class,
            Corridors\CorridorSchema::class,
            Countries\CountrySchema::class,
            DriverContracts\DriverContractSchema::class,
        ];
    }

    }
