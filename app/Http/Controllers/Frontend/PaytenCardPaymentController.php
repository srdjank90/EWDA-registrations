<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Registration;
use App\Notifications\Registration\CardFailureRegistrationNotification;
use App\Notifications\Registration\CardSuccessRegistrationNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;

class PaytenCardPaymentController extends Controller
{
    public function callback(Request $request)
    {
        $transaction = $request->all();
        $registration = $this->resolveRegistrationFromTransaction($request, $transaction);

        if (!$registration) {
            return redirect()
                ->route('index')
                ->with('error', 'Payment callback was received without a valid registration reference.');
        }

        $responseCode = (string) ($transaction['responseCode'] ?? '');
        $responseMessage = strtolower((string) ($transaction['responseMsg'] ?? $transaction['responseMessage'] ?? ''));

        // Cancel/back from gateway often returns without valid responseCode.
        if ($responseCode === '' || str_contains($responseMessage, 'cancel')) {
            $registration->status = 'Submitted';
            $registration->save();
            session()->forget('card_payment_registration_key');

            return redirect()
                ->route('registration.review', $registration->key)
                ->with('error', 'Card payment was canceled. You can try again.');
        }

        if ($responseCode !== '00') {
            return $this->failure($transaction, $registration);
        }

        return $this->success($transaction, $registration);
    }

    private function failure(array $transaction, Registration $registration)
    {
        $registration->status = 'Payment Fail';
        $registration->save();

        $email = getFieldValue('email', $registration->id);
        $emails = array_values(array_filter([$email, get_option('email_copy', null)]));
        if (!empty($emails)) {
            Notification::route('mail', $emails)->notify(new CardFailureRegistrationNotification($transaction, $registration));
        }
        session()->forget('card_payment_registration_key');

        $statusMessage = (string) ($transaction['responseMsg'] ?? $transaction['responseMessage'] ?? '');
        $message = 'Card payment was not successful. Please try again.';
        if ($statusMessage !== '') {
            $message .= ' Gateway message: ' . $statusMessage;
        }

        return redirect()
            ->route('registration.review', $registration->key)
            ->with('error', $message);
    }

    private function success(array $transaction, Registration $registration)
    {
        $registration->status = 'Completed';
        $registration->save();

        $email = getFieldValue('email', $registration->id);
        $emails = array_values(array_filter([$email, get_option('email_copy', null)]));
        if (!empty($emails)) {
            Notification::route('mail', $emails)->notify(new CardSuccessRegistrationNotification($transaction, $registration));
        }

        session()->forget('card_payment_registration_key');

        return view('frontend.registration.card.success', compact('transaction', 'registration'));
    }

    private function resolveRegistrationFromTransaction(Request $request, array $transaction): ?Registration
    {
        $registrationKey = trim((string) (
            $request->query('registration_key')
            ?? $request->input('registration_key')
            ?? $transaction['customerId']
            ?? $transaction['customerID']
            ?? $transaction['CUSTOMER']
            ?? $transaction['merchantPaymentId']
            ?? $transaction['MERCHANTPAYMENTID']
            ?? session('card_payment_registration_key')
            ?? ''
        ));

        if ($registrationKey === '') {
            return null;
        }

        return Registration::where('key', $registrationKey)->first();
    }

    public function testCallback(Request $request)
    {
        if ($request->responseCode === '00') {
            return redirect()
                ->route('module.payten-card-payment.settings', ['tab' => 'testing'])
                ->with('success', 'Test payment completed successfully.');
        }

        return redirect()
            ->route('module.payten-card-payment.settings', ['tab' => 'testing'])
            ->with('error', 'Test payment failed.');
    }
}
