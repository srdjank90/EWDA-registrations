<?php

namespace App\Modules\CardPayment;

use App\Models\RegistrationFee;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class CardPayment
{
    public function registrationCardPay($registration)
    {
        // Get price based on late registration fee date
        $price = $registration->price_rsd;
        // Payment item
        $items = array(
            [
                'code' => '00001',
                'name' => "Reservation fee",
                'description' => $registration->key,
                'quantity' => '1',
                'amount' => $price
            ]
        );

        $customerName = getFieldValue('first_name', $registration->id) . " " . getFieldValue('last_name', $registration->id);
        $customerEmail = getFieldValue('email', $registration->id);
        $customerPhone = getFieldValue('phone', $registration->id);

        // Customer Data
        $data['CUSTOMER'] = $registration->key;
        $data['CUSTOMERNAME'] = $customerName;
        $data['CUSTOMERMAIL'] = $customerEmail;
        $data['CUSTOMERPHONE'] = $customerPhone;
        $data['ORDERITEMS'] = $items;
        // Merchant Data
        $data['ACTION'] = "SESSIONTOKEN";
        $data['MERCHANTUSER'] = get_option('chipcard_merchant_username');
        $data['MERCHANTPASSWORD'] = get_option('chipcard_merchant_password');
        $data['MERCHANT'] = get_option('chipcard_merchant_name');
        $data['SESSIONTYPE'] = "PAYMENTSESSION";
        $data['CURRENCY'] = "RSD";
        $data['MERCHANTPAYMENTID'] = $registration->key;
        $data['SESSIONTYPE'] = "PAYMENTSESSION";
        $data['RETURNURL'] = get_option('chipcard_return_url');
        $data['LANGUAGE'] = 'en';
        // Total price
        $data['AMOUNT'] = $price;
        // Send request to Payten
        #$response = Http::withoutVerifying()->asForm()->post(get_option('chipcard_api_link'), $data);
        #$result = $response->json();
        #$sessionToken = $result['sessionToken'];
        #$hppPage = get_option('chipcard_hpp_link') . $sessionToken . '?lang=en';

        $response = $this->ems_curl(get_option('chipcard_api_link'), $data);
        $result = array();
        Log::info($result);
        $result = json_decode($response['result']);
        $sessionToken = $result->sessionToken;
        $hppPage = get_option('chipcard_hpp_link') . $sessionToken . '?lang=en';
        return $hppPage;
    }

    // Get payment transaction data
    public function registrationPaymentTransactionData($transactionId)
    {
        $data = array(
            'ACTION' => 'QUERYTRANSACTION',
            'MERCHANTUSER' => get_option('chipcard_merchant_username'),
            'MERCHANTPASSWORD' => get_option('chipcard_merchant_password'),
            'MERCHANT' => get_option('chipcard_merchant_name'),
            'PGTRANID' => $transactionId
        );
        // Send request to payten
        $response = Http::withoutVerifying()->asForm()->post(get_option('chipcard_api_link'), $data);
        $result = $response->json();
        $authTransakcije = $result['transactionList'][0]['pgTranApprCode'];
    }

    // Backup function depricated
    public function ems_curl($url, $_data, $post = 1)
    {
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
        if ($post) {
            curl_setopt($ch, CURLOPT_POST, 1);
            curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($_data));
        } else {
        }
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        $_result = array();
        $_result['result'] = curl_exec($ch);
        $_result['info'] = curl_getinfo($ch);
        return $_result;
    }
}
