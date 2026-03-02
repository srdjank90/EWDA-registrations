<?php

use App\Http\Controllers\Backend\PaytenCardPaymentModuleSettingsController;
use Illuminate\Support\Facades\Route;

Route::prefix('backend')
    ->middleware(['auth:backend', 'module.active:payten-card-payment'])
    ->group(function () {
        Route::get('/modules/payten-card-payment/settings', [PaytenCardPaymentModuleSettingsController::class, 'index'])
            ->name('module.payten-card-payment.settings');
        Route::post('/modules/payten-card-payment/settings', [PaytenCardPaymentModuleSettingsController::class, 'save'])
            ->name('module.payten-card-payment.settings.save');
        Route::post('/modules/payten-card-payment/settings/test-checkout', [PaytenCardPaymentModuleSettingsController::class, 'startTestCheckout'])
            ->name('module.payten-card-payment.settings.test-checkout');
    });
