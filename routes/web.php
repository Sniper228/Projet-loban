<?php

use App\Http\Controllers\Api\PaygateWebhookController;
use App\Http\Controllers\LegalAcceptanceController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/partner');
});

Route::get('/webhooks/o/listen/fedapay', [\App\Http\Controllers\WebhookController::class, 'fedapay']);
Route::post('/webhooks/o/listen/paygate', PaygateWebhookController::class);
Route::get('/legal/{type}', [LegalAcceptanceController::class, 'view']);

Route::match(['GET', 'POST'], '/cb/as/auth', function (Request $request) {
    info('Apple callback', $request->all());

    return response()->view('apple-callback', [
        'token' => '1234567890',
    ]);
});
