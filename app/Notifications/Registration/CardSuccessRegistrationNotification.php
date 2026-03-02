<?php

namespace App\Notifications\Registration;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\HtmlString;

class CardSuccessRegistrationNotification extends Notification
{
    use Queueable;

    protected $transaction;
    protected $registration;
    /**
     * Create a new notification instance.
     */
    public function __construct($transaction, $registration)
    {
        $this->transaction = $transaction;
        $this->registration = $registration;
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
        $country = getFieldValue('country', $this->registration['id']);
        if ($country == 'Serbia' || $country == 'Srbija') {
            $price = number_format($this->registration['price_rsd'], 2, '.', ',')  . get_option('price_rsd_sign');
        } else {
            $price = number_format($this->registration['price'], 2, '.', ',')  . get_option('price_eur_sign');
        }
        $html = '<h1 style="color:green">Your registration and payment is successfully done!</h1>';
        $html .= '<h3>Transaction data</h3>';
        $html .= '  <table>
                        <tr>
                            <td style="width:40%">Registration ID:</td>
                            <td>' . $this->registration['key'] . '</td>
                        </tr>
                        <tr>
                            <td style="width:40%">Title:</td>
                            <td>' . getFieldValue('title', $this->registration['id']) . '</td>
                        </tr>
                        <tr>
                            <td style="width:40%">Name:</td>
                            <td>' . getFieldValue('first_name', $this->registration['id']) . ' ' . getFieldValue('last_name', $this->registration['id']) . '</td>
                        </tr>
                        <tr>
                            <td style="width:40%">Country:</td>
                            <td>' . getFieldValue('country', $this->registration['id']) . '</td>
                        </tr>
                        <tr>
                            <td style="width:40%">City:</td>
                            <td>' . getFieldValue('city', $this->registration['id']) . '</td>
                        </tr>
                        <tr>
                            <td style="width:40%">Postal:</td>
                            <td>' . getFieldValue('postal_code', $this->registration['id']) . '</td>
                        </tr>
                        <tr>
                            <td style="width:40%">Address:</td>
                            <td>' . getFieldValue('address', $this->registration['id']) . '</td>
                        </tr>
                        <tr>
                            <td style="width:40%">Email:</td>
                            <td>' . getFieldValue('email', $this->registration['id']) . '</td>
                        </tr>
                        <tr>
                            <td style="width:40%">Institution:</td>
                            <td>' . getFieldValue('institution', $this->registration['id']) . '</td>
                        </tr>
                        <tr>
                            <td style="width:40%">Dietary:</td>
                            <td>' . getFieldValue('dietary_requirements', $this->registration['id']) . '</td>
                        </tr>
                        <tr>
                            <td style="width:40%">Order ID:</td>
                            <td>' . $this->transaction['customerId'] . '</td>
                        </tr>
                        <tr>
                            <td style="width:40%">Transaction ID:</td>
                            <td>' . $this->transaction['pgTranId'] . '</td>
                        </tr>
                        <tr>
                            <td style="width:40%">Description:</td>
                            <td>' . registration_format_payment_summary_html((string) ($this->registration['payment_text'] ?? '')) . '</td>
                        </tr>
                        <tr>
                            <td style="width:40%">Transaction date:</td>
                            <td>' . $this->transaction['pgTranDate'] . '</td>
                        </tr>
                        <tr>
                            <td style="width:40%">Amount:</td>
                            <td>' . $price . '</td>
                        </tr>
                        <tr>
                            <td style="width:40%">Transaction Status:</td>
                            <td>' . $this->transaction['responseMsg'] . '</td>
                        </tr>
                        <tr>
                            <td style="width:40%">Transaction Status Code:</td>
                            <td>' . $this->transaction['responseCode'] . '</td>
                        </tr>
                        <tr>
                            <td style="width:40%">Company:</td>
                            <td>CONGREXPO d.o.o.</td>
                        </tr>
                        <tr>
                            <td style="width:40%">TIN:</td>
                            <td>TIN: RS103454345</td>
                        </tr>
                        <tr>
                            <td style="width:40%">Address:</td>
                            <td>Svetozara Markovica 81/5, 11000 Belgrade,Serbia</td>
                        </tr>
                    </table>';

        return (new MailMessage)
            ->subject('Payment and registration success')
            ->greeting('Dear ' . getFieldValue('title', $this->registration['id']) . ' ' . getFieldValue('last_name', $this->registration['id']))
            ->line('Your card payment for registration ' . $this->registration['key'] . ' is successfully done!')
            ->line(new HtmlString($html))
            ->salutation(' ');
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
