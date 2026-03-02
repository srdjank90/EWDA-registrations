<?php

namespace App\Notifications\Membership;

use App\Models\Membership;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\HtmlString;

class BankMembershipNotification extends Notification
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

        $html = '';
        if ($membership->country != 'Serbia' && $membership->country != 'Srbija') {
            $html = get_option('email_template_membership_confirmation_en', '');
            $html = parseMembershipEmailTemplate($html, $this->membershipId);
            return (new MailMessage)
                ->subject($eventName . ' membership 2026')
                ->greeting(' ')
                ->salutation(new HtmlString(
                    ' '
                ))
                ->line(new HtmlString($html));
        } else {
            $html = get_option('email_template_membership_confirmation_sr', '');
            $html = parseMembershipEmailTemplate($html, $this->membershipId);
            return (new MailMessage)
                ->subject($eventName . ' članarina 2026')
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
