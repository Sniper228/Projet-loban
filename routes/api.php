<?php

use App\Http\Controllers\Api\Auth\AuthController as AdminAuthController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CompanyController;
use App\Http\Controllers\Api\CorridorController;
use App\Http\Controllers\Api\CountryController;
use App\Http\Controllers\Api\CreditController;
use App\Http\Controllers\Api\EstimatePriceController;
use App\Http\Controllers\Api\EstimateTruckTripPriceController;
use App\Http\Controllers\Api\NotificationController;
use App\Http\Controllers\Api\PaymentOperatorController;
use App\Http\Controllers\Api\PiloteInvitationController;
use App\Http\Controllers\Api\TransactionController;
use App\Http\Controllers\Api\TransportController;
use App\Http\Controllers\Api\UploadController;
use App\Http\Controllers\Api\V1\CompanyController as V1CompanyController;
use App\Http\Controllers\Api\VehicleTypeController;
use App\Http\Controllers\PhoneOtpController;
use App\Http\Controllers\WalletController;
use App\Models\LegalDocument;
use App\Models\LegalDocumentType;
use Illuminate\Support\Facades\Route;
use LaravelJsonApi\Laravel\Facades\JsonApiRoute;
use LaravelJsonApi\Laravel\Http\Controllers\JsonApiController;
use LaravelJsonApi\Laravel\Routing\ActionRegistrar;
use LaravelJsonApi\Laravel\Routing\Relationships;
use LaravelJsonApi\Laravel\Routing\ResourceRegistrar;
use Orion\Facades\Orion;

Route::group(['as' => 'api.'], function () {

    Orion::resource('companies', CompanyController::class)->withoutBatch();
    Route::group(['prefix' => 'transports', 'as' => 'transports.'], function () {
        Route::post('{transport}/accept', [TransportController::class, 'accept']);
        Route::post('{transport}/start', [TransportController::class, 'start']);
        Route::post('{transport}/cancel', [TransportController::class, 'cancel']);
        Route::post('{transport}/complete', [TransportController::class, 'complete']);
    });
    Orion::resource('transports', TransportController::class)->withoutBatch();
    Orion::resource('transactions', TransactionController::class)->withoutBatch()->only(['index', 'show']);
    Orion::resource('vehicle-types', VehicleTypeController::class)->withoutBatch();
    Orion::resource('countries', CountryController::class)->withoutBatch();
    Orion::resource('corridors', CorridorController::class)->withoutBatch();
    Orion::resource('operators', PaymentOperatorController::class)->withoutBatch();

});

Route::post('/estimate-prices', EstimatePriceController::class)->withoutMiddleware('auth:sanctum');
Route::post('/find-trips', EstimateTruckTripPriceController::class)->withoutMiddleware('auth:sanctum');
Route::post('/deposit', CreditController::class)->middleware('auth:sanctum');
Route::post('/withdraw', [WalletController::class, 'requestWithdrawal']);
Route::get('/notifications', [NotificationController::class, 'getUserNotifications'])->middleware('auth:sanctum');
Route::post('/notifications/{id}/read', [NotificationController::class, 'markAsRead'])->middleware('auth:sanctum');

// Routes pour les invitations pilote-compagnie
Route::prefix('invitations')->middleware('auth:sanctum')->group(function () {
    Route::post('/send', [PiloteInvitationController::class, 'send']);
    Route::get('/', [PiloteInvitationController::class, 'index']);
    Route::get('/my-invitations', [PiloteInvitationController::class, 'myInvitations']);
    Route::post('/{token}/accept', [PiloteInvitationController::class, 'accept']);
    Route::post('/{token}/reject', [PiloteInvitationController::class, 'reject']);
});

Route::prefix('auth')->group(function () {
    Route::post('/otp/request', [PhoneOtpController::class, 'requestOtp']);
    Route::post('/otp/verify', [PhoneOtpController::class, 'verifyOtp']);
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/google-login', [AuthController::class, 'googleLogin']);
    Route::post('/apple-login', [AuthController::class, 'appleLogin']);
    Route::get('/me', [AuthController::class, 'me'])->middleware('auth:sanctum');
    Route::post('/token/maj', [AuthController::class, 'updateToken'])->middleware('auth:sanctum');
    Route::patch('/update', [AuthController::class, 'update'])->middleware('auth:sanctum');
    Route::get('/logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');
    Route::post('/delete/account', [AuthController::class, 'destroy'])->middleware('auth:sanctum');
});

Route::get('/legal/{type}', function ($type) {
    $documentType = LegalDocumentType::where('code', $type)->first();

    if (!$documentType) {
        return response()->json([
            'status' => 'error',
            'message' => 'Type de document non trouvé',
        ], 404);
    }

    $document = LegalDocument::getActiveVersion($documentType->id);

    if (!$document) {
        return response()->json([
            'status' => 'error',
            'message' => 'Aucun document actif de ce type',
        ], 404);
    }

    return response()->json([
        'status' => 'success',
        'data' => [
            'document' => $document,
            'type' => $documentType,
        ],
    ]);
});

Route::
        namespace('Api\Auth')
    ->prefix('v1')
    ->group(function () {
        Route::post('/login', [AdminAuthController::class, 'login']);
        Route::post('/password-forgot', [AdminAuthController::class, 'passwordForgot']);
        Route::post('/password-reset', [AdminAuthController::class, 'passwordReset']);
        Route::get('/me', [AdminAuthController::class, 'me'])->middleware(['auth:api']);
        Route::post('/logout', [AdminAuthController::class, 'logout'])->middleware(['auth:api']);
    });


JsonApiRoute::server('v1')
    ->middleware('entreprise')
    ->prefix('v1')
    ->resources(function (ResourceRegistrar $server) {

        $server->resource('vehicle-types', JsonApiController::class)
            ->relationships(callback: function (Relationships $relationships) {
                $relationships->hasMany('vehicles');
                $relationships->hasMany('agencyPricingRules');
                $relationships->hasMany('agencyVehicleSettings');
            });

        $server->resource('vehicle-assignments', JsonApiController::class)
            ->relationships(callback: function (Relationships $relationships) {
                $relationships->hasOne('vehicle');
                $relationships->hasOne('pilote');
                $relationships->hasOne('company');
            });

        $server->resource('vehicles', JsonApiController::class)
            ->relationships(function (Relationships $relationships) {
                $relationships->hasOne('currentAssignment');
                $relationships->hasMany('assignments');
                $relationships->hasOne('company');
                $relationships->hasOne('vehicleType');
            });

        $server->resource('users', JsonApiController::class)
            ->relationships(callback: function (Relationships $relationships) {
                $relationships->hasMany('pilotes');
                $relationships->hasMany('transports');
                $relationships->hasMany('companies');
                $relationships->hasMany('driverContracts');
                $relationships->hasMany('transactions');

            });

        $server->resource('truck-trips', JsonApiController::class)
            ->relationships(callback: function (Relationships $relationships) {
                $relationships->hasOne('vehicle');
                $relationships->hasOne('vehicleType');
                $relationships->hasOne('company');
                $relationships->hasOne('corridor');
                $relationships->hasOne('truck');
                $relationships->hasMany('stops');
                $relationships->hasMany('bookings');
            });

        $server->resource('transports', JsonApiController::class)
            ->relationships(callback: function (Relationships $relationships) {
                $relationships->hasOne('customer');
                $relationships->hasOne('vehicleType');
                $relationships->hasOne('company');
                $relationships->hasOne('pilote');
                $relationships->hasOne('country');
                $relationships->hasOne('truckTrip');
            });

        $server->resource('tariff-rules', JsonApiController::class)
            ->relationships(callback: function (Relationships $relationships) {
                $relationships->hasOne('corridor');
                $relationships->hasOne('company');
            });

        $server->resource('roles', JsonApiController::class)
            ->relationships(callback: function (Relationships $relationships) {
                $relationships->hasMany('permissions');
                $relationships->hasOne('company');
            });

        $server->resource('pricing-rule-templates', JsonApiController::class)
            ->relationships(callback: function (Relationships $relationships) {
                $relationships->hasOne('agencyPricingRules');
            });

        $server->resource('pilotes', JsonApiController::class)
            ->relationships(callback: function (Relationships $relationships) {
                $relationships->hasOne('user');
                $relationships->hasOne('company');
                $relationships->hasOne('piloteInvitation');
                $relationships->hasMany('transports');
                $relationships->hasMany('vehicleAssignments');
                $relationships->hasMany('currentVehicle');
            });

        $server->resource('permissions', JsonApiController::class)
            ->relationships(function (Relationships $relations) {
                $relations->hasMany('roles');
            });


        $server->resource('agency-pricing-rules', JsonApiController::class)
            ->relationships(callback: function (Relationships $relationships) {
                $relationships->hasOne('vehicleType');
                $relationships->hasOne('pricingRuleTemplate');
            });

        $server->resource('companies', V1CompanyController::class)
            ->relationships(callback: function (Relationships $relationships) {
                $relationships->hasOne('country');
                $relationships->hasMany('vehicles');
                $relationships->hasMany('transports');
                $relationships->hasMany('driverContracts');
                $relationships->hasMany('pilotes');
                $relationships->hasMany('truckTrips');
                $relationships->hasMany('tariffRules');
                $relationships->hasMany('agencyVehicleSettings');
                $relationships->hasMany('agencyPricingRules');
                $relationships->hasMany('members');
                $relationships->hasMany('activeDrivers');
                $relationships->hasMany('withdrawals');
                $relationships->hasMany('transactions');
                $relationships->hasOne('wallet');

            })->actions(function (ActionRegistrar $actions) {
                $actions->get('team-view')->withoutMiddleware('entreprise');
                $actions->post('switch')->withoutMiddleware('entreprise');
                $actions->withId()->get('company-kpi-card');
            });

        $server->resource('corridors', JsonApiController::class)
            ->relationships(callback: function (Relationships $relationships) {
                $relationships->hasOne('originCountry');
                $relationships->hasOne('destinationCountry');
                $relationships->hasMany('segments');
                $relationships->hasMany('truckTrips');
                $relationships->hasMany('tariffRules');
            });


        $server->resource('countries', JsonApiController::class)
            ->relationships(callback: function (Relationships $relationships) {
                $relationships->hasMany('companies');
                $relationships->hasMany('users');
            });


        $server->resource('driver-contracts', JsonApiController::class)
            ->relationships(callback: function (Relationships $relationships) {
                $relationships->hasOne('pilote');
                $relationships->hasOne('company');
                $relationships->hasMany('transports');
            });

    });

    Route::middleware('auth:api')->prefix('v1')->group(function () {
    Route::post('media/{resource}/{id}/{collection}', [UploadController::class, 'upload']);
});
