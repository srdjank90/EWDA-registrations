<?php

use App\Http\Controllers\Backend\TermsAndConditionsModuleSettingsController;
use Illuminate\Support\Facades\Route;

Route::prefix('backend')
    ->middleware(['auth:backend', 'module.active:terms-and-conditions'])
    ->group(function () {
        Route::get('/modules/terms-and-conditions/settings', [TermsAndConditionsModuleSettingsController::class, 'index'])
            ->name('module.terms-and-conditions.settings');
        Route::post('/modules/terms-and-conditions/settings', [TermsAndConditionsModuleSettingsController::class, 'save'])
            ->name('module.terms-and-conditions.settings.save');
    });
