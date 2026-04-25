<?php

namespace App\Http\Controllers\Api;

use App\Http\Resources\VehicleTypeResource;
use App\Models\VehicleType;
use Orion\Concerns\DisableAuthorization;
use Orion\Http\Controllers\Controller;



class VehicleTypeController extends Controller
{
      use DisableAuthorization;
    protected $model = VehicleType::class;

    /**
     * @var string $resource
     */
    protected $resource = VehicleTypeResource::class;
}
