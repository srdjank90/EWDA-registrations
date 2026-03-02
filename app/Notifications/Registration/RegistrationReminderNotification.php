<?php

namespace App\Notifications\Registration;

use App\Models\Registration;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\HtmlString;

class RegistrationReminderNotification extends Notification
{
    use Queueable;

    protected int $registrationId;

    /**
     * Create a new notification instance.
     */
    public function __construct(int $registrationId)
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

        if ($country == 'Serbia' || $country == 'Srbija') {
            $html = get_option('reminder_notification_rs_html', '');
        } else {
            $html = get_option('reminder_notification_html', '');
        }

        if (trim($html) === '') {
            $html = ($country == 'Serbia' || $country == 'Srbija')
                ? 'Podsećamo Vas da uplata za registraciju još nije evidentirana.'
                : 'This is a reminder that your registration payment has not been recorded yet.';
        }

        $html = parseInvoiceTemplate($html, $this->registrationId);

        if ($country == 'Serbia' || $country == 'Srbija') {
            return (new MailMessage)
                ->subject($eventName . ' podsetnik za plaćanje')
                ->greeting(' ')
                ->salutation(new HtmlString(' '))
                ->line(new HtmlString($html));
        }

        return (new MailMessage)
            ->subject($eventName . ' payment reminder')
            ->greeting(' ')
            ->salutation(new HtmlString(' '))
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
