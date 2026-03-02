<?php

namespace App\Notifications\Registration;

use App\Models\Registration;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\HtmlString;

class StudentCardUploadLinkNotification extends Notification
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
        $link = route('registration.student-card.form', $registration->key) . '?token=' . $registration->student_card_upload_token;

        if ($country == 'Serbia' || $country == 'Srbija') {
            return (new MailMessage)
                ->subject($eventName . ' - dostava studentske kartice')
                ->greeting(' ')
                ->line('Molimo Vas da dostavite studentsku karticu putem sledeceg linka:')
                ->line(new HtmlString('<a href="' . $link . '">' . $link . '</a>'))
                ->salutation(new HtmlString('Hvala na dostavljenim informacijama.'));
        }

        return (new MailMessage)
            ->subject($eventName . ' - student card upload')
            ->greeting(' ')
            ->line('Please upload your student card using the link below:')
            ->line(new HtmlString('<a href="' . $link . '">' . $link . '</a>'))
            ->salutation(new HtmlString('Thank you for the submitted information.'));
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
