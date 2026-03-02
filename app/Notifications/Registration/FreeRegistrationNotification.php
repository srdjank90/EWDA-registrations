<?php

namespace App\Notifications\Registration;

use App\Models\PaymentMethod;
use App\Models\Registration;
use App\Models\RegistrationFee;
use App\Models\RegistrationSectionFieldValue;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\HtmlString;

class FreeRegistrationNotification extends Notification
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
        $eventName = get_option('app_name', 'Event');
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
                $exp = array_map('trim', explode("/", (string) optional($value->baseField)->label));
                $engV = $exp[0] ?? (string) $value->name;
                $serV = $exp[1] ?? $engV;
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

        // Print registration fee
        if (isset($registrationFee) && $registrationFee->name && $registrationFee->name !== '') {
            $fee = array_map('trim', explode("|", (string) $registrationFee->name));
            $feeEng = $fee[0] ?? '';
            $feeSrb = $fee[1] ?? $feeEng;
            if ($country == 'Serbia' || $country == 'Srbija') {
                $html .= '<p><b>Kotizacija</b>: ' . $feeSrb . '</p>';
            } else {
                $html .= '<p><b>Registration Fee</b>: ' . $feeEng . '</p>';
            }
        }

        if ($country == 'Serbia' || $country == 'Srbija') {
            return (new MailMessage)
                ->subject($eventName . ' potvrda registracije')
                ->greeting($eventName . ' potvrda registracije')
                ->line('Poštovani/a ' . $title . " " . $name)
                ->line('Hvala Vam na registraciji!')
                ->line('Vaš ID kod registracije je: ' . $registration->key)
                ->line('Vaša registracija je BESPLATNA i uspešno je završena.')
                ->salutation(new HtmlString(
                    'Srdačan pozdrav, <br>
                ' . e($eventName) . '
                '
                ))
                ->line(new HtmlString($html));
        } else {
            return (new MailMessage)
                ->subject($eventName . ' registration confirmation')
                ->greeting($eventName . ' registration confirmation')
                ->line('Dear ' . $title . " " . $name)
                ->line('Thank You for registering!')
                ->line('Your Registration ID code is: ' . $registration->key)
                ->line('Your registration is FREE and has been successfully completed.')
                ->salutation(new HtmlString(
                    'King regards, <br>
                ' . e($eventName) . '
                '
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
