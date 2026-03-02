<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $now = Carbon::now();
        $eurToRsd = 120;
        $studentDescription = 'Participants enrolled in a university or residency program at the time of registration. Students/residents that are not EWDA members are asked to upload a proof of eligibility (university enrolment) when registering.';

        $fees = [
            ['name' => 'EWDA Participant Member', 'description' => 'The reduced fee applies only to current EWDA members. Your membership status will be verified with the Association. If your membership is not active, you will be informed and provided with alternative options.', 'early' => 550.00, 'regular' => 600.00, 'late' => 650.00],
            ['name' => 'EWDA Student Member', 'description' => 'The reduced fee applies only to current EWDA Student members. Your membership status will be verified with the Association. If your membership is not active, you will be informed and provided with alternative options. ' . $studentDescription, 'early' => 330.00, 'regular' => 380.00, 'late' => 450.00],
            ['name' => 'Participant Non-Member', 'description' => null, 'early' => 600.00, 'regular' => 650.00, 'late' => 700.00],
            ['name' => 'Student Non-Member', 'description' => $studentDescription, 'early' => 380.00, 'regular' => 420.00, 'late' => 480.00],
            ['name' => 'Participant from Regional Lower Income Countries', 'description' => null, 'early' => 380.00, 'regular' => 420.00, 'late' => 500.00],
            ['name' => 'Virtual Participant', 'description' => null, 'early' => 150.00, 'regular' => 180.00, 'late' => 200.00],
            ['name' => 'Virtual Student', 'description' => $studentDescription, 'early' => 100.00, 'regular' => 120.00, 'late' => 150.00],
            ['name' => 'Accompanying person', 'description' => 'Each registered participant may register only one accompanying person. The accompanying person must be a family member or a friend who is not professionally involved in the Conference.', 'early' => 200.00, 'regular' => 250.00, 'late' => 250.00],
        ];

        foreach ($fees as $fee) {
            $payload = [
                'description' => $fee['description'],
                'price_early' => $fee['early'],
                'text_early' => $this->formatText($fee['early'], $eurToRsd),
                'price_early_vat' => null,
                'text_early_vat' => null,

                'price_regular' => $fee['regular'],
                'text_regular' => $this->formatText($fee['regular'], $eurToRsd),
                'price_regular_vat' => null,
                'text_regular_vat' => null,

                'price_late' => $fee['late'],
                'text_late' => $this->formatText($fee['late'], $eurToRsd),
                'price_late_vat' => null,
                'text_late_vat' => null,

                'has_payment' => 1,
                'updated_at' => $now,
            ];

            DB::table('registration_fees')->where('name', $fee['name'])->update($payload);
        }
    }

    public function down(): void
    {
        // Keep data as-is on rollback.
    }

    private function formatText(float $eurAmount, int $eurToRsd): string
    {
        $rsdAmount = $eurAmount * $eurToRsd;

        return number_format($eurAmount, 2, ',', '.') . ' EUR (' . number_format($rsdAmount, 2, ',', '.') . ' RSD)';
    }
};
