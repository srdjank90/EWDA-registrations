<?php

use App\Http\Controllers\Backend\Authentication\AuthController as BackendAuthController;
use App\Http\Controllers\Backend\DashboardController;
use App\Http\Controllers\Backend\ModuleController;
use App\Http\Controllers\Backend\PaymentMethodController;
use App\Http\Controllers\Backend\PermissionController;
use App\Http\Controllers\Backend\RegistrationController;
use App\Http\Controllers\Backend\RegistrationEmailController;
use App\Http\Controllers\Backend\RegistrationFeeController;
use App\Http\Controllers\Backend\RegistrationSetupController;
use App\Http\Controllers\Backend\RoleController;
use App\Http\Controllers\Backend\SettingsController;
use App\Http\Controllers\Backend\UserController;
use App\Http\Controllers\Frontend\IndexController;
use App\Http\Controllers\Frontend\PaytenCardPaymentController;
use App\Services\ModuleManager;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Route;


Route::get('/', [IndexController::class, 'index'])->name('index');
Route::get('/terms', [IndexController::class, 'terms'])->name('terms');
Route::get('/review/{key}', [IndexController::class, 'review'])->name('registration.review');
Route::get('/registration/student-card/{key}', [IndexController::class, 'studentCardForm'])->name('registration.student-card.form');
Route::post('/registration/student-card/{key}', [IndexController::class, 'studentCardSubmit'])->name('registration.student-card.submit');
Route::post('/registration/submit', [IndexController::class, 'registrationSubmit'])->name('registration.submit');
Route::get('/confirm-registration/{key}', [IndexController::class, 'confirmRegistration'])->name('registration.confirm');
Route::get('/cancel-registration/{key}', [IndexController::class, 'cancelRegistration'])->name('registration.cancel');
Route::get('/registration/payment/bank/{key}', [IndexController::class, 'paymentBank'])->name('registration.payment.bank');
Route::get('/registration/payment/card/process', [PaytenCardPaymentController::class, 'callback'])->name('registration.payment.card.process');
Route::post('/registration/payment/card/process', [PaytenCardPaymentController::class, 'callback']);

Route::get('/storage-link', function () {
    $target = storage_path('app/public');
    $link = base_path('public_html/storage');
    if (file_exists($link)) {
        unlink($link);
    }
    symlink($target, $link);
    return 'Storage link created successfully in public_html!';
});

// Backend routes
Route::prefix('backend')->group(function () {
    Route::get('login', [BackendAuthController::class, 'showLoginForm'])->name('login');
    Route::post('login', [BackendAuthController::class, 'login'])->name('backend.login');
    Route::post('logout', [BackendAuthController::class, 'logout'])->name('backend.logout');
    Route::get('forgot-password', [BackendAuthController::class, 'showForgotPasswordForm'])->name('backend.password.request');
    Route::post('forgot-password', [BackendAuthController::class, 'sendResetLink'])->name('backend.password.email');
    Route::get('reset-password/{token}', [BackendAuthController::class, 'showResetPasswordForm'])->name('backend.password.reset');
    Route::post('reset-password', [BackendAuthController::class, 'resetPassword'])->name('backend.password.update');
    Route::middleware('auth:backend')->group(function () {
        Route::get('/', [DashboardController::class, 'dashboard'])->name('backend.dashboard');
        // User routes
        Route::get('/users', [UserController::class, 'index'])->name('backend.users.index');
        Route::get('/users/create', [UserController::class, 'create'])->name('backend.users.create');
        Route::post('/users', [UserController::class, 'store'])->name('backend.users.store');
        Route::get('/users/{id}/edit', [UserController::class, 'edit'])->name('backend.users.edit');
        Route::put('/users/{id}', [UserController::class, 'update'])->name('backend.users.update');
        Route::delete('/users/{id}', [UserController::class, 'destroy'])->name('backend.users.destroy');
        // Permissions routes
        Route::get('/permissions', [PermissionController::class, 'index'])->name('backend.permissions.index');
        Route::get('/permissions/create', [PermissionController::class, 'create'])->name('backend.permissions.create');
        Route::post('/permissions', [PermissionController::class, 'store'])->name('backend.permissions.store');
        Route::get('/permissions/{id}/edit', [PermissionController::class, 'edit'])->name('backend.permissions.edit');
        Route::put('/permissions/{id}', [PermissionController::class, 'update'])->name('backend.permissions.update');
        Route::delete('/permissions/{id}', [PermissionController::class, 'destroy'])->name('backend.permissions.destroy');
        // Roles routes
        Route::get('/roles', [RoleController::class, 'index'])->name('backend.roles.index');
        Route::get('/roles/create', [RoleController::class, 'create'])->name('backend.roles.create');
        Route::post('/roles', [RoleController::class, 'store'])->name('backend.roles.store');
        Route::get('/roles/{id}/edit', [RoleController::class, 'edit'])->name('backend.roles.edit');
        Route::put('/roles/{id}', [RoleController::class, 'update'])->name('backend.roles.update');
        Route::delete('/roles/{id}', [RoleController::class, 'destroy'])->name('backend.roles.destroy');
        // Modules routes
        Route::get('/modules', [ModuleController::class, 'index'])->name('backend.modules.index');
        Route::post('/modules/{slug}/activate', [ModuleController::class, 'activate'])->name('backend.modules.activate');
        Route::post('/modules/{slug}/deactivate', [ModuleController::class, 'deactivate'])->name('backend.modules.deactivate');
        // Registration setup
        Route::get('/registrations/setup', [RegistrationSetupController::class, 'index'])->name('backend.registrations.setup.index');
        Route::post('/registrations/setup/sections/palette', [RegistrationSetupController::class, 'storeSectionFromPalette'])->name('backend.registrations.setup.sections.palette.store');
        Route::put('/registrations/setup/sections/{id}/v2', [RegistrationSetupController::class, 'updateSectionV2'])->name('backend.registrations.setup.sections.update.v2');
        Route::post('/registrations/setup/fields/palette', [RegistrationSetupController::class, 'storeFieldFromPalette'])->name('backend.registrations.setup.fields.palette.store');
        Route::put('/registrations/setup/fields/{id}/v2', [RegistrationSetupController::class, 'updateFieldV2'])->name('backend.registrations.setup.fields.update.v2');
        Route::post('/registrations/setup/reorder-sections', [RegistrationSetupController::class, 'reorderSections'])->name('backend.registrations.setup.reorder.sections');
        Route::post('/registrations/setup/reorder-fields', [RegistrationSetupController::class, 'reorderFields'])->name('backend.registrations.setup.reorder.fields');
        Route::post('/registrations/setup/export-columns', [RegistrationSetupController::class, 'saveExportColumns'])->name('backend.registrations.setup.export-columns.save');
        Route::get('/registrations/setup/section/create', [RegistrationSetupController::class, 'createSection'])->name('backend.registrations.setup.sections.create');
        Route::post('/registrations/setup/section', [RegistrationSetupController::class, 'storeSection'])->name('backend.registrations.setup.sections.store');
        Route::get('/registrations/setup/section/{id}/edit', [RegistrationSetupController::class, 'editSection'])->name('backend.registrations.setup.sections.edit');
        Route::put('/registrations/setup/section/{id}', [RegistrationSetupController::class, 'updateSection'])->name('backend.registrations.setup.sections.update');
        Route::delete('/registrations/setup/section/{id}', [RegistrationSetupController::class, 'destroySection'])->name('backend.registrations.setup.sections.destroy');
        Route::get('/registrations/setup/section/{sectionId}/field/create', [RegistrationSetupController::class, 'createSectionField'])->name('backend.registrations.setup.sections.fields.create');
        Route::post('/registrations/setup/section/{sectionId}/field', [RegistrationSetupController::class, 'storeSectionField'])->name('backend.registrations.setup.sections.fields.store');
        Route::get('/registrations/setup/section/{sectionId}/field/{id}/edit', [RegistrationSetupController::class, 'editSectionField'])->name('backend.registrations.setup.sections.fields.edit');
        Route::put('/registrations/setup/section/{sectionId}/field/{id}', [RegistrationSetupController::class, 'updateSectionField'])->name('backend.registrations.setup.sections.fields.update');
        Route::delete('/registrations/setup/section/{sectionId}/field/{id}', [RegistrationSetupController::class, 'destroySectionField'])->name('backend.registrations.setup.sections.fields.destroy');
        // Registrations routes
        Route::get('/registrations', [RegistrationController::class, 'index'])->name('backend.registrations.index');
        Route::get('/registrations/settings', [RegistrationController::class, 'settings'])->name('backend.registrations.settings');
        Route::post('/registrations/settings', [RegistrationController::class, 'settingsSave'])->name('backend.registrations.settings.save');
        Route::get('/registrations/export', [RegistrationController::class, 'export'])->name('backend.registrations.export');
        Route::get('/registrations/create', [RegistrationController::class, 'create'])->name('backend.registrations.create');
        Route::post('/registrations', [RegistrationController::class, 'store'])->name('backend.registrations.store');
        Route::get('/registrations/{id}/edit', [RegistrationController::class, 'edit'])->name('backend.registrations.edit');
        Route::put('/registrations/{id}', [RegistrationController::class, 'update'])->name('backend.registrations.update');
        Route::delete('/registrations/{id}', [RegistrationController::class, 'destroy'])->name('backend.registrations.destroy');
        Route::get('/registrations/{id}/email/invoice', [RegistrationController::class, 'prepareRegistrationInvoiceEmail'])->name('backend.registration.invoice.index');
        Route::post('/registrations/{id}/email/invoice', [RegistrationController::class, 'sendRegistrationInvoiceEmail'])->name('backend.registration.invoice.send');
        Route::post('/registrations/{id}/email/instructions', [RegistrationController::class, 'sendRegistrationInstructionsEmail'])->name('backend.registration.instructions.send');
        Route::post('/registrations/{id}/email/student-card', [RegistrationController::class, 'sendStudentCardUploadEmail'])->name('backend.registration.student-card.send');
        // Registration Fees Routes
        Route::get('/registrations/fees', [RegistrationFeeController::class, 'index'])->name('backend.registrations.fees.index');
        Route::get('/registrations/fees/settings', [RegistrationFeeController::class, 'settings'])->name('backend.registrations.fees.settings');
        Route::post('/registrations/fees/settings', [RegistrationFeeController::class, 'settingsUpdate'])->name('backend.registrations.fees.settings.update');
        Route::get('/registrations/fees/create', [RegistrationFeeController::class, 'create'])->name('backend.registrations.fees.create');
        Route::post('/registrations/fees', [RegistrationFeeController::class, 'store'])->name('backend.registrations.fees.store');
        Route::get('/registrations/fees/{id}/edit', [RegistrationFeeController::class, 'edit'])->name('backend.registrations.fees.edit');
        Route::put('/registrations/fees/{id}', [RegistrationFeeController::class, 'update'])->name('backend.registrations.fees.update');
        Route::delete('/registrations/fees/{id}', [RegistrationFeeController::class, 'destroy'])->name('backend.registrations.fees.destroy');
        // Registration Emails Routes
        Route::get('/registrations/emails', [RegistrationEmailController::class, 'index'])->name('backend.registrations.emails.index');
        Route::post('/registrations/emails', [RegistrationEmailController::class, 'save'])->name('backend.registrations.emails.save');
        // Settings Routes
        Route::get('/settings', [SettingsController::class, 'index'])->name('backend.settings.index');
        Route::post('/settings', [SettingsController::class, 'save'])->name('backend.settings.save');
        Route::post('/settings/dev/artisan', [SettingsController::class, 'executeArtisan'])->name('backend.settings.dev.artisan');
        // Payment Methods Routes
        Route::get('/payment-methods', [PaymentMethodController::class, 'index'])->name('backend.paymentmethods.index');
        Route::get('/payment-methods/settings', [PaymentMethodController::class, 'settings'])->name('backend.paymentmethods.settings');
        Route::get('/payment-methods/create', [PaymentMethodController::class, 'create'])->name('backend.paymentmethods.create');
        Route::post('/payment-methods', [PaymentMethodController::class, 'store'])->name('backend.paymentmethods.store');
        Route::get('/payment-methods/{id}/settings', [PaymentMethodController::class, 'edit'])->name('backend.paymentmethods.edit');
        Route::get('/payment-methods/{id}/settings/module', [PaymentMethodController::class, 'moduleSettings'])->name('backend.paymentmethods.edit.settings');
        Route::put('/payment-methods/{id}/settings', [PaymentMethodController::class, 'update'])->name('backend.paymentmethods.update');
        Route::get('/payment-methods/{id}/edit', [PaymentMethodController::class, 'legacyEditRedirect'])->name('backend.paymentmethods.edit.legacy');
        Route::get('/payment-methods/{id}/edit/settings', [PaymentMethodController::class, 'legacyEditSettingsRedirect'])->name('backend.paymentmethods.edit.settings.legacy');
        Route::delete('/payment-methods/{id}', [PaymentMethodController::class, 'destroy'])->name('backend.paymentmethods.destroy');
        Route::post('/payment-methods/{id}/activate', [PaymentMethodController::class, 'activate'])->name('backend.paymentmethods.activate');
        Route::post('/payment-methods/{id}/deactivate', [PaymentMethodController::class, 'deactivate'])->name('backend.paymentmethods.deactivate');
    });
});

app(ModuleManager::class)->registerActiveRoutes();
