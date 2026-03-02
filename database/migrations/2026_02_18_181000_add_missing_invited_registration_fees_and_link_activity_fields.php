<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $now = Carbon::now();

        $missingFees = [
            ['name' => 'Keynote Speaker', 'description' => 'Free of Charge (Invited by the Organizer)'],
            ['name' => 'Invited Speaker', 'description' => 'Free of Charge (Invited by the Organizer)'],
            ['name' => 'Official Guest', 'description' => 'Free of Charge (Invited only by the Organizer)'],
            ['name' => 'Local Organizing Committee', 'description' => 'Free of Charge (Invited by the Organizer)'],
        ];

        foreach ($missingFees as $feeData) {
            $existing = DB::table('registration_fees')->where('name', $feeData['name'])->first();
            $payload = [
                'description' => $feeData['description'],
                'price_early' => 0,
                'text_early' => null,
                'price_early_vat' => null,
                'text_early_vat' => null,
                'price_regular' => 0,
                'text_regular' => null,
                'price_regular_vat' => null,
                'text_regular_vat' => null,
                'price_late' => 0,
                'text_late' => null,
                'price_late_vat' => null,
                'text_late_vat' => null,
                'has_payment' => 0,
                'updated_at' => $now,
            ];

            if ($existing) {
                DB::table('registration_fees')->where('id', $existing->id)->update($payload);
                $feeId = (int) $existing->id;
            } else {
                $feeId = (int) DB::table('registration_fees')->insertGetId(array_merge($payload, [
                    'name' => $feeData['name'],
                    'created_at' => $now,
                ]));
            }

            $profile = ewdaRegistrationFeeActivityProfile($feeData['name']);
            $profileConfig = ewdaRegistrationActivityConfigurations()[$profile] ?? [];

            $fields = DB::table('registration_section_fields')
                ->whereIn('name', ['preconference_activities', 'inconference_activities', 'social_activities', 'other_activities'])
                ->pluck('id', 'name')
                ->all();

            foreach ($fields as $fieldName => $fieldId) {
                $hasOptions = !empty($profileConfig[$fieldName] ?? []);
                if (!$hasOptions) {
                    DB::table('registration_fee_field')
                        ->where('registration_fee_id', $feeId)
                        ->where('registration_field_id', $fieldId)
                        ->delete();
                    continue;
                }

                $exists = DB::table('registration_fee_field')
                    ->where('registration_fee_id', $feeId)
                    ->where('registration_field_id', $fieldId)
                    ->exists();

                if (!$exists) {
                    DB::table('registration_fee_field')->insert([
                        'registration_fee_id' => $feeId,
                        'registration_field_id' => $fieldId,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]);
                }
            }
        }

        // Ensure accompanying person does not show Other Activities.
        $accompanyingId = DB::table('registration_fees')->where('name', 'Accompanying person')->value('id');
        $otherFieldId = DB::table('registration_section_fields')->where('name', 'other_activities')->value('id');

        if ($accompanyingId && $otherFieldId) {
            DB::table('registration_fee_field')
                ->where('registration_fee_id', $accompanyingId)
                ->where('registration_field_id', $otherFieldId)
                ->delete();
        }
    }

    public function down(): void
    {
        $names = ['Keynote Speaker', 'Invited Speaker', 'Official Guest', 'Local Organizing Committee'];
        $feeIds = DB::table('registration_fees')->whereIn('name', $names)->pluck('id')->all();

        if (!empty($feeIds)) {
            DB::table('registration_fee_field')->whereIn('registration_fee_id', $feeIds)->delete();
            DB::table('registration_fees')->whereIn('id', $feeIds)->delete();
        }
    }
};
