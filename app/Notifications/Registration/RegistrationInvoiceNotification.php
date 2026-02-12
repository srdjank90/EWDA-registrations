<?php

namespace App\Notifications\Registration;

use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\HtmlString;
use App\Models\Registration;

class RegistrationInvoiceNotification extends Notification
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
        $country = getFieldValue('country', $this->registrationId);
        if ($country == 'Serbia' || $country == 'Srbija') {
            $html = get_option('invoice_notification_rs_html', '');
        } else {
            $html = get_option('invoice_notification_html', '');
        }

        $html = parseInvoiceTemplate($html, $this->registrationId);

        $pdf = Pdf::loadView('frontend.pdf.registration.invoice', ['html' => $html])->output();

        if ($country == 'Serbia' || $country == 'Srbija') {
            return (new MailMessage)
                ->subject('ENDOKRINOLOGIJA 2026 račun')
                ->greeting(' ')
                ->salutation(new HtmlString(
                    ' '
                ))
                ->attachData($pdf, $registration->key . '-invoice.pdf', [
                    'mime' => 'application/pdf',
                ])
                ->line(new HtmlString($html));
        } else {
            return (new MailMessage)
                ->subject('ENDOCRINOLOGY 2026 invoice')
                ->greeting(' ')
                ->salutation(new HtmlString(
                    ' '
                ))
                ->attachData($pdf, $registration->key . '-invoice.pdf', [
                    'mime' => 'application/pdf',
                ])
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
