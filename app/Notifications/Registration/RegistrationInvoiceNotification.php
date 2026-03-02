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
        $eventName = get_option('app_name', 'Event');
        $country = getFieldValue('country', $this->registrationId);
        $attachInvoicePdf = (bool) get_option('attach_pdf_invoice_template', 0);

        if ($country == 'Serbia' || $country == 'Srbija') {
            $html = get_option('invoice_notification_rs_html', '');
        } else {
            $html = get_option('invoice_notification_html', '');
        }

        $html = parseInvoiceTemplate($html, $this->registrationId);

        if ($country == 'Serbia' || $country == 'Srbija') {
            $mail = (new MailMessage)
                ->subject($eventName . ' račun')
                ->greeting(' ')
                ->salutation(new HtmlString(
                    ' '
                ))
                ->line(new HtmlString($html));

            if ($attachInvoicePdf) {
                $pdf = Pdf::loadView('frontend.pdf.registration.invoice', ['html' => $html])->output();
                $mail->attachData($pdf, $registration->key . '-invoice.pdf', [
                    'mime' => 'application/pdf',
                ]);
            }

            return $mail;
        } else {
            $mail = (new MailMessage)
                ->subject($eventName . ' invoice')
                ->greeting(' ')
                ->salutation(new HtmlString(
                    ' '
                ))
                ->line(new HtmlString($html));

            if ($attachInvoicePdf) {
                $pdf = Pdf::loadView('frontend.pdf.registration.invoice', ['html' => $html])->output();
                $mail->attachData($pdf, $registration->key . '-invoice.pdf', [
                    'mime' => 'application/pdf',
                ]);
            }

            return $mail;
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
