<?php

namespace App\Notifications\Membership;

use App\Models\Membership;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\HtmlString;

class MembershipInvoiceNotification extends Notification
{
    use Queueable;

    protected $membershipId;

    /**
     * Create a new notification instance.
     */
    public function __construct($membershipId)
    {
        $this->membershipId = $membershipId;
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
        $membership = Membership::findOrFail($this->membershipId);
        $eventName = get_option('app_name', 'Event');

        if ($membership->country == 'Serbia' || $membership->country == 'Srbija') {
            $html = get_option('email_template_membership_invoice_paid_sr', '');
            if (empty($html)) {
                $html = get_option('email_template_membership_invoice_sr', '');
                if (!empty($html)) {
                    $html = str_replace('Predračun', 'Račun', $html);
                    $html .= '<br><br><strong>Datum plaćanja:</strong> [$payment_date]';
                }
            } else {
                if (
                    !str_contains($html, '[$payment_date]') &&
                    !str_contains($html, '[$paid_at]') &&
                    !str_contains($html, '[$payment-date]') &&
                    !str_contains($html, '[$paid-at]')
                ) {
                    $html .= '<br><br><strong>Datum plaćanja:</strong> [$payment_date]';
                }
            }
            $subject = $eventName . ' račun za članarinu 2026';
        } else {
            $html = get_option('email_template_membership_invoice_paid_en', '');
            if (empty($html)) {
                $html = get_option('email_template_membership_invoice_en', '');
                if (!empty($html)) {
                    $html = str_replace(['Proforma', 'proforma'], ['Invoice', 'invoice'], $html);
                    $html .= '<br><br><strong>Payment date:</strong> [$payment_date]';
                }
            } else {
                if (
                    !str_contains($html, '[$payment_date]') &&
                    !str_contains($html, '[$paid_at]') &&
                    !str_contains($html, '[$payment-date]') &&
                    !str_contains($html, '[$paid-at]')
                ) {
                    $html .= '<br><br><strong>Payment date:</strong> [$payment_date]';
                }
            }
            $subject = $eventName . ' membership invoice 2026';
        }

        $html = parseMembershipEmailTemplate($html, $this->membershipId);

        $pdf = Pdf::loadView('membership::frontend.pdf.membership.invoice', ['html' => $html])->output();

        return (new MailMessage)
            ->subject($subject)
            ->greeting(' ')
            ->salutation(new HtmlString(' '))
            ->attachData($pdf, $membership->key . '-invoice.pdf', [
                'mime' => 'application/pdf',
            ])
            ->line(new HtmlString($html));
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
