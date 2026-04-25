<?php
namespace App\Http\Controllers\Api;

use App\Models\PaymentOperator;
use Orion\Http\Requests\Request;
use Orion\Http\Controllers\Controller;
use App\Policies\PaymentOperatorPolicy;
use Orion\Concerns\DisableAuthorization;
use App\Http\Resources\PaymentOperatorResource;

class PaymentOperatorController extends Controller
{
    use DisableAuthorization;

    /**
     * @var string
     */
    protected $resource = PaymentOperatorResource::class;
    /**
     * @var string
     */
    protected $model = PaymentOperator::class;

    /**
     * @var string
     */
    protected $policy = PaymentOperatorPolicy::class;

    /**
     * The list of available query scopes.
     */
    public function exposedScopes(): array
    {
        return ['forCountry'];
    }

}
