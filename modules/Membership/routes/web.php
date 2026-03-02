<?php

use App\Http\Controllers\Frontend\IndexController;
use Illuminate\Support\Facades\Route;

Route::middleware('module.active:membership')->group(function () {
    Route::get('/clanarina', [IndexController::class, 'membership'])->name('membership.index');
    Route::get('/clanarina/pregled/{key}', [IndexController::class, 'membershipReview'])->name('membership.review');
    Route::post('/clanarina/submit', [IndexController::class, 'membershipSubmit'])->name('membership.submit');
    Route::get('/clanarina/potvrdi/{key}', [IndexController::class, 'confirmMembership'])->name('membership.confirm');
    Route::get('/clanarina/odustani/{key}', [IndexController::class, 'cancelMembership'])->name('membership.cancel');
});
