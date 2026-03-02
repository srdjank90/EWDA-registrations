<?php

namespace App\Modules\PaytenCardPayment;

use App\Models\Registration;
use Illuminate\Support\Facades\Log;

class PaytenCardPaymentService
{
    public function createRegistrationPaymentSessionUrl(Registration $registration): string
    {
        $paymentSession = $this->resolvePaymentSession();

        $mode = get_option('payten_mode', 'testing');
        if (!in_array($mode, ['live', 'testing'], true)) {
            $mode = 'testing';
        }

        $price = $registration->price_rsd;
        $items = [[
            'code' => '00001',
            'name' => 'Reservation fee',
            'description' => $registration->key,
            'quantity' => '1',
            'amount' => $price,
        ]];

        $returnUrl = (string) $paymentSession['return_url'];
        $separator = str_contains($returnUrl, '?') ? '&' : '?';
        $returnUrl .= $separator . 'registration_key=' . urlencode($registration->key);

        $data = [
            'CUSTOMER' => $registration->key,
            'CUSTOMERNAME' => trim(getFieldValue('first_name', $registration->id) . ' ' . getFieldValue('last_name', $registration->id)),
            'CUSTOMERMAIL' => getFieldValue('email', $registration->id),
            'CUSTOMERPHONE' => getFieldValue('phone', $registration->id),
            'ORDERITEMS' => $items,
            'ACTION' => 'SESSIONTOKEN',
            'MERCHANTUSER' => $paymentSession['merchant_user'],
            'MERCHANTPASSWORD' => $paymentSession['merchant_password'],
            'MERCHANT' => $paymentSession['merchant_name'],
            'SESSIONTYPE' => 'PAYMENTSESSION',
            'CURRENCY' => 'RSD',
            'MERCHANTPAYMENTID' => $registration->key,
            'RETURNURL' => $returnUrl,
            'LANGUAGE' => $paymentSession['language'],
            'AMOUNT' => $price,
        ];

        $response = $this->emsCurl($paymentSession['api_link'], $data);
        $result = json_decode($response['result'] ?? '');

        if (!isset($result->sessionToken)) {
            Log::error('Payten session token missing.', ['response' => $response]);
            throw new \RuntimeException('Unable to initialize card payment.');
        }

        return $paymentSession['hpp_link'] . $result->sessionToken . '?lang=' . $paymentSession['language'];
    }

    public function createTestPaymentSessionUrl(): string
    {
        $paymentSession = $this->resolvePaymentSession();
        $testPaymentId = 'PAYTEN-TEST-' . now()->format('YmdHis');
        $testReturnUrl = url('/payten-card-payment/test/callback');
        $testAmount = (float) get_option('payten_test_amount_rsd', 100.00);

        $data = [
            'CUSTOMER' => $testPaymentId,
            'CUSTOMERNAME' => 'Payten Test',
            'CUSTOMERMAIL' => 'test@example.com',
            'CUSTOMERPHONE' => '0000000000',
            'ORDERITEMS' => [[
                'code' => 'TEST001',
                'name' => 'Payten test transaction',
                'description' => 'Module test payment',
                'quantity' => '1',
                'amount' => $testAmount,
            ]],
            'ACTION' => 'SESSIONTOKEN',
            'MERCHANTUSER' => $paymentSession['merchant_user'],
            'MERCHANTPASSWORD' => $paymentSession['merchant_password'],
            'MERCHANT' => $paymentSession['merchant_name'],
            'SESSIONTYPE' => 'PAYMENTSESSION',
            'CURRENCY' => 'RSD',
            'MERCHANTPAYMENTID' => $testPaymentId,
            'RETURNURL' => $testReturnUrl,
            'LANGUAGE' => $paymentSession['language'],
            'AMOUNT' => $testAmount,
        ];

        $response = $this->emsCurl($paymentSession['api_link'], $data);
        $result = json_decode($response['result'] ?? '');

        if (!isset($result->sessionToken)) {
            Log::error('Payten test session token missing.', ['response' => $response]);
            throw new \RuntimeException('Unable to initialize test card payment.');
        }

        return $paymentSession['hpp_link'] . $result->sessionToken . '?lang=' . $paymentSession['language'];
    }

    private function resolvePaymentSession(): array
    {
        $mode = get_option('payten_mode', 'testing');
        if (!in_array($mode, ['live', 'testing'], true)) {
            $mode = 'testing';
        }

        return [
            'api_link' => $this->getParam($mode, 'api_link', get_option('chipcard_api_link')),
            'hpp_link' => $this->getParam($mode, 'hpp_link', get_option('chipcard_hpp_link')),
            'merchant_user' => $this->getParam($mode, 'merchant_username', get_option('chipcard_merchant_username')),
            'merchant_password' => $this->getParam($mode, 'merchant_password', get_option('chipcard_merchant_password')),
            'merchant_name' => $this->getParam($mode, 'merchant_name', get_option('chipcard_merchant_name')),
            'return_url' => $this->getParam($mode, 'return_url', get_option('chipcard_return_url')),
            'language' => $this->getParam($mode, 'language', get_option('chipcard_language', 'en')),
        ];
    }

    private function getParam(string $mode, string $key, mixed $fallback = null): mixed
    {
        $value = get_option('payten_' . $mode . '_' . $key, null);
        if ($value === null || $value === '') {
            return $fallback;
        }

        return $value;
    }

    private function emsCurl(string $url, array $data): array
    {
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

        $result = [
            'result' => curl_exec($ch),
            'info' => curl_getinfo($ch),
        ];

        curl_close($ch);

        return $result;
    }
}
