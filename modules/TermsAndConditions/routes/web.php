<?php

use App\Http\Controllers\Frontend\TermsAndConditionsModuleController;
use Illuminate\Support\Facades\Route;

Route::middleware('module.active:terms-and-conditions')->group(function () {
    Route::get('/terms-and-conditions', [TermsAndConditionsModuleController::class, 'index'])
        ->name('module.terms-and-conditions.page');
});
