<?php

use App\Http\Controllers\Backend\Authentication\AuthController as BackendAuthController;
use App\Http\Controllers\Backend\DashboardController;
use App\Http\Controllers\Backend\MembershipController;
use App\Http\Controllers\Backend\MembershipsEmailController;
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
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Route;


Route::get('/', [IndexController::class, 'index'])->name('index');
Route::get('/clanarina', [IndexController::class, 'membership'])->name('membership.index');
Route::get('/terms', [IndexController::class, 'terms'])->name('terms');
Route::get('/review/{key}', [IndexController::class, 'review'])->name('registration.review');
Route::get('/registration/student-card/{key}', [IndexController::class, 'studentCardForm'])->name('registration.student-card.form');
Route::post('/registration/student-card/{key}', [IndexController::class, 'studentCardSubmit'])->name('registration.student-card.submit');
Route::post('/registration/submit', [IndexController::class, 'registrationSubmit'])->name('registration.submit');
Route::get('/clanarina/pregled/{key}', [IndexController::class, 'membershipReview'])->name('membership.review');
Route::post('/clanarina/submit', [IndexController::class, 'membershipSubmit'])->name('membership.submit');
Route::get('/clanarina/potvrdi/{key}', [IndexController::class, 'confirmMembership'])->name('membership.confirm');
Route::get('/clanarina/odustani/{key}', [IndexController::class, 'cancelMembership'])->name('membership.cancel');
Route::get('/confirm-registration/{key}', [IndexController::class, 'confirmRegistration'])->name('registration.confirm');
Route::get('/cancel-registration/{key}', [IndexController::class, 'cancelRegistration'])->name('registration.cancel');
Route::get('/registration/payment/bank/{key}', [IndexController::class, 'paymentBank'])->name('registration.payment.bank');
// Callback functions
Route::get('/registration/payment/card/process', [IndexController::class, 'paymentCardCallback'])->name('registration.payment.card.process.get');
Route::post('/registration/payment/card/process', [IndexController::class, 'paymentCardCallback'])->name('registration.payment.card.process.post');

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
        // Registration setup
        Route::get('/registrations/setup', [RegistrationSetupController::class, 'index'])->name('backend.registrations.setup.index');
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
        // Payment Methods Routes
        Route::get('/payment-methods', [PaymentMethodController::class, 'index'])->name('backend.paymentmethods.index');
        Route::get('/payment-methods/settings', [PaymentMethodController::class, 'settings'])->name('backend.paymentmethods.settings');
        Route::get('/payment-methods/create', [PaymentMethodController::class, 'create'])->name('backend.paymentmethods.create');
        Route::post('/payment-methods', [PaymentMethodController::class, 'store'])->name('backend.paymentmethods.store');
        Route::get('/payment-methods/{id}/edit', [PaymentMethodController::class, 'edit'])->name('backend.paymentmethods.edit');
        Route::put('/payment-methods/{id}', [PaymentMethodController::class, 'update'])->name('backend.paymentmethods.update');
        Route::delete('/payment-methods/{id}', [PaymentMethodController::class, 'destroy'])->name('backend.paymentmethods.destroy');
        // Memberships routes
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
        // Memberships Emails Routes
        Route::get('/memberships/emails', [MembershipsEmailController::class, 'index'])->name('backend.memberships.emails.index');
        Route::post('/memberships/emails', [MembershipsEmailController::class, 'save'])->name('backend.memberships.emails.save');
    });
});
