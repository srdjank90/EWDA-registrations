<?php

use App\Http\Controllers\Backend\MembershipController;
use App\Http\Controllers\Backend\MembershipsEmailController;
use App\Http\Controllers\Backend\MembershipModuleSettingsController;
use Illuminate\Support\Facades\Route;

Route::prefix('backend')
    ->middleware(['auth:backend', 'module.active:membership'])
    ->group(function () {
        Route::get('/memberships', [MembershipController::class, 'index'])->name('backend.memberships.index');
        Route::get('/memberships/settings', [MembershipController::class, 'settings'])->name('backend.memberships.settings');
        Route::post('/memberships/settings', [MembershipController::class, 'settingsSave'])->name('backend.memberships.settings.save');
        Route::get('/memberships/export', [MembershipController::class, 'export'])->name('backend.memberships.export');
        Route::get('/memberships/create', [MembershipController::class, 'create'])->name('backend.memberships.create');
        Route::post('/memberships', [MembershipController::class, 'store'])->name('backend.memberships.store');
        Route::get('/memberships/{id}/edit', [MembershipController::class, 'edit'])->name('backend.memberships.edit');
        Route::post('/memberships/confirm-payment/{id}', [MembershipController::class, 'confirmPayment'])->name('backend.memberships.confirm.payment');
        Route::post('/memberships/{id}/send-invoice', [MembershipController::class, 'sendInvoice'])->name('backend.memberships.invoice.send');
        Route::put('/memberships/{id}', [MembershipController::class, 'update'])->name('backend.memberships.update');
        Route::delete('/memberships/{id}', [MembershipController::class, 'destroy'])->name('backend.memberships.destroy');

        Route::get('/modules/membership/settings', [MembershipModuleSettingsController::class, 'index'])->name('module.membership.settings');
        Route::post('/modules/membership/settings/main', [MembershipModuleSettingsController::class, 'saveMain'])->name('module.membership.settings.main.save');
        Route::post('/modules/membership/settings/emails', [MembershipModuleSettingsController::class, 'saveEmails'])->name('module.membership.settings.emails.save');

        Route::get('/memberships/emails', [MembershipsEmailController::class, 'index'])->name('backend.memberships.emails.index');
        Route::post('/memberships/emails', [MembershipsEmailController::class, 'save'])->name('backend.memberships.emails.save');
    });
