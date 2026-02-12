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

class BankRegistrationInvoiceNotification extends Notification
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
        $country = getFieldValue('country', $this->registrationId);
        $sponsor = getFieldValue('sponsor_name', $this->registrationId);
        if ($country == 'Serbia' || $country == 'Srbija') {
            if ($sponsor != '') {
                $html = get_option('bank_invoice_notification_rs_sponsor_html', '');
            } else {
                $html = get_option('bank_invoice_notification_rs_html', '');
            }
        } else {
            if ($sponsor != '') {
                $html = get_option('bank_invoice_notification_sponsor_html', '');
            } else {
                $html = get_option('bank_invoice_notification_html', '');
            }
        }

        $html = parseInvoiceTemplate($html, $this->registrationId);

        if ($country == 'Serbia' || $country == 'Srbija') {
            return (new MailMessage)
                ->subject('ENDOKRINOLOGIJA 2026 instrukcije za plaćanje')
                ->greeting(' ')
                ->salutation(new HtmlString(
                    ' '
                ))
                ->line(new HtmlString($html));
        } else {
            return (new MailMessage)
                ->subject('ENDOCRINOLOGY 2026 bank payment instructions')
                ->greeting(' ')
                ->salutation(new HtmlString(
                    ' '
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
