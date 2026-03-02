<?php

namespace App\Console\Commands;

use App\Models\Registration;
use App\Notifications\Registration\RegistrationReminderNotification;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Notification;

class SendRegistrationReminders extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'registrations:send-reminders';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send reminder emails for pending registrations after configured number of days';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        if (!get_option('send_reminder_email', 0)) {
            $this->info('Registration reminder emails are disabled.');
            return self::SUCCESS;
        }

        $allowedDays = [3, 5, 10, 15];
        $reminderDays = (int) get_option('reminder_days', 3);
        if (!in_array($reminderDays, $allowedDays, true)) {
            $reminderDays = 3;
        }

        $threshold = Carbon::now()->subDays($reminderDays);
        $processed = 0;

        Registration::query()
            ->where('status', 'Pending')
            ->whereNull('paid_at')
            ->whereNull('reminder_sent_at')
            ->where('created_at', '<=', $threshold)
            ->chunkById(100, function ($registrations) use (&$processed) {
                foreach ($registrations as $registration) {
                    $email = getFieldValue('email', $registration->id);
                    $sponsorEmail = getFieldValue('sponsor_email', $registration->id);
                    $copyEmail = get_option('email_copy', null);

                    $emails = array_values(array_unique(array_filter([
                        $email,
                        $sponsorEmail,
                        $copyEmail,
                    ])));

                    if (empty($emails)) {
                        continue;
                    }

                    Notification::route('mail', $emails)
                        ->notify(new RegistrationReminderNotification($registration->id));

                    $registration->reminder_sent_at = Carbon::now();
                    $registration->save();
                    $processed++;
                }
            });

        $this->info("Sent {$processed} registration reminder email(s).");

        return self::SUCCESS;
    }
}
