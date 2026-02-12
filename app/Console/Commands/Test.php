<?php

namespace App\Console\Commands;

use App\Notifications\Registration\RegistrationInvoiceNotification;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Notification;

class Test extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:test';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $paymentDate = Carbon::now();
        $formattedDate = $paymentDate->format('d/m/Y');
        Notification::route('mail', ['srdjank90@gmail.com' => 'Srdjan Kordic'])->notify(new RegistrationInvoiceNotification(595, $formattedDate));
    }
}
