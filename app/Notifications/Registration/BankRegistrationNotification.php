<?php

namespace App\Notifications\Registration;

use App\Models\PaymentMethod;
use App\Models\Registration;
use App\Models\RegistrationFee;
use App\Models\RegistrationSectionFieldValue;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\HtmlString;

class BankRegistrationNotification extends Notification
{
    use Queueable;

    protected $registrationId;

    /**
     * Create a new notification instance.
     */
    public function __construct($registrationId)
    {
        $this->registrationId = $registrationId;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $registration = Registration::findOrFail($this->registrationId);
        $paymentMethod = PaymentMethod::find($registration->payment_method_id);
        $country = getFieldValue('country', $this->registrationId);

        $registrationFee = null;
        $registrationFeeValue = RegistrationSectionFieldValue::where('name', 'registration_fee_id')->where('registration_id', $this->registrationId)->first();
        if (isset($registrationFeeValue->value)) {
            $registrationFee = RegistrationFee::findOrFail($registrationFeeValue->value);
        }

        $fieldValues = RegistrationSectionFieldValue::with('baseField')->where('registration_id', $this->registrationId)->get();

        $html = '';
        if ($country == 'Serbia' || $country == 'Srbija') {
            $html .= '<h2>Rezime registracije</h2>';
        } else {
            $html .= '<h2>Registration Summary</h2>';
        }

        // Print all registration populated fields
        $title = "";
        $name = "";
        // Print all registration populated fields
        foreach ($fieldValues as $value) {
            if ($value->name == 'title') {
                $title = $value->value;
            }
            if ($value->name == 'first_name') {
                $name .= $value->value;
            }
            if ($value->name == 'last_name') {
                $name .= ' ' . $value->value;
            }
            if ($value->name != 'payment_method' && $value->name != 'registration_fee_id') {
                $exp = explode("/", $value->baseField->label);
                $serV = $exp[1];
                $engV = $exp[0];
                $expValue = explode("/", $value->value);
                if (count($expValue) == 2) {
                    $valueEng = $expValue[0];
                    $valueSrb = $expValue[1];
                } else {
                    $valueEng = $expValue[0];
                    $valueSrb = $expValue[0];
                }
                if (str_contains($value->value, 'https://',) || str_contains($value->value, 'http://')) {
                    $valueEng = '<a href="' . $value->value . '">' . $value->value . '</a>';
                    $valueSrb = '<a href="' . $value->value . '">' . $value->value . '</a>';
                }
                if ($country == 'Serbia' || $country == 'Srbija') {
                    $html .= '<p><b>' . $serV . '</b>: ' . $valueSrb . '</p>';
                } else {
                    $html .= '<p><b>' . $engV . '</b>: ' . $valueEng . '</p>';
                }
            }
        }

        // Print registration summary and price
        if ($paymentMethod && $paymentMethod->name && $paymentMethod->name !== '') {
            if ($paymentMethod == '') {
                $paymentMethod = 'Free/Besplatno';
            }
            $patmentMethod = explode("/", $paymentMethod->name);
            if ($country == 'Serbia' || $country == 'Srbija') {
                $html .= '<p><b>Način plaćanja</b>: ' . $patmentMethod[1] . '</p>';
            } else {
                $html .= '<p><b>Payment Method</b>: ' . $patmentMethod[0] . '</p>';
            }
        }
        // Print registration fee
        if (isset($registrationFee) && $registrationFee->name && $registrationFee->name !== '') {
            $fee = explode('|', $registrationFee->name);
            if ($country == 'Serbia' || $country == 'Srbija') {
                $html .= '<p><b>Kotizacija</b>: ' . $fee[1] . '</p>';
            } else {
                $html .= '<p><b>Registration Fee</b>: ' . $fee[0] . '</p>';
            }
        }
        // Print payment text
        if ($registration->payment_text && $registration->payment_text !== '') {
            if ($country == 'Serbia' || $country == 'Srbija') {
                $html .= '<p><b>Rezime plaćanja</b>: ' . $registration->payment_text . '</p>';
            } else {
                $html .= '<p><b>Payments summary</b>: ' . $registration->payment_text . '</p>';
            }
        }
        // Print price
        if ($registration->price && $registration->price !== '') {
            if ($country == 'Serbia' || $country == 'Srbija') {
                $html .= '<p><b>Cena</b>: ' . number_format($registration->price_rsd, 2) . get_option('price_rsd_sign') . '</p>';
            } else {
                $html .= '<p><b>Price</b>: ' . number_format($registration->price, 2) . get_option('price_eur_sign') . '</p>';
            }
        }
        if ($country == 'Serbia' || $country == 'Srbija') {
            return (new MailMessage)
                ->subject('ENDOKRINOLOGIJA 2026 potvrda registracije')
                ->greeting('ENDOKRINOLOGIJA 2026 potvrda registracije')
                ->line('Poštovani/a ' . $title . " " . $name)
                ->line('Hvala Vam na registraciji!')
                ->line('Vaš ID kod registracije je: ' . $registration->key)
                ->line('Predračun sa podacima za plaćanje automatski je poslat na e-mail adresu koju ste uneli.')
                ->salutation(new HtmlString(
                    'Srdačan pozdrav, <br>
                UVMPS/SASAP'
                ))
                ->line(new HtmlString($html));
        } else {
            return (new MailMessage)
                ->subject('ENDOCRINOLOGY 2026 registration confirmation')
                ->greeting('ENDOCRINOLOGY 2026 registration confirmation')
                ->line('Dear ' . $title . " " . $name)
                ->line('Thank You for registering!')
                ->line('Your Registration ID code is: ' . $registration->key)
                ->line('A Proforma Invoice with payment details is automatically sent to the email address you provided.')
                ->salutation(new HtmlString(
                    'King regards, <br>
                UVMPS/SASAP'
                ))
                ->line(new HtmlString($html));
        }
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            //
        ];
    }
}
