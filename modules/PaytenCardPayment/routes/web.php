<?php

use App\Http\Controllers\Frontend\PaytenCardPaymentController;
use Illuminate\Support\Facades\Route;

Route::get('/registration/payment/card/process', [PaytenCardPaymentController::class, 'callback'])
    ->name('registration.payment.card.process.get');
Route::post('/registration/payment/card/process', [PaytenCardPaymentController::class, 'callback'])
    ->name('registration.payment.card.process.post');

Route::get('/payten-card-payment/test/callback', [PaytenCardPaymentController::class, 'testCallback'])
    ->name('payten.card-payment.test.callback.get');
Route::post('/payten-card-payment/test/callback', [PaytenCardPaymentController::class, 'testCallback'])
    ->name('payten.card-payment.test.callback.post');
