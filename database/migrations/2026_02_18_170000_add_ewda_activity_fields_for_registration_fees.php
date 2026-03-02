<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $registrationFeeSelector = DB::table('registration_section_fields')
            ->where('name', 'registration_fee_id')
            ->orWhere('input_type', 'registration-fees-radio')
            ->orderByRaw("CASE WHEN name = 'registration_fee_id' THEN 0 ELSE 1 END")
            ->first();

        if (!$registrationFeeSelector) {
            return;
        }

        $sectionId = (int) $registrationFeeSelector->registration_section_id;
        $position = (int) DB::table('registration_section_fields')
            ->where('registration_section_id', $sectionId)
            ->max('position') + 1;

        $allOptions = [
            'preconference_activities' => implode(',', [
                'network_workshop_participant:EWDA Network Workshop - Participant',
                'student_wildlife_workshop:Student Wildlife Workshop',
                'network_workshop_student:EWDA Network Workshop - Student',
                'network_workshop_participant_online:Network Workshop - Participant Online',
                'student_wildlife_workshop_online:Student Wildlife Workshop Online',
                'network_workshop_student_online:Network Workshop Student Online',
                'not_interested:Not interested',
                'none_of_above:None of above',
            ]),
            'inconference_activities' => implode(',', [
                'regional_workshop_participant:Regional Workshop - Participant',
                'regional_workshop_student:Regional Workshop - Student',
                'regional_workshop_participant_online:Regional Workshop - Participant Online',
                'regional_workshop_student_online:Regional Workshop - Student Online',
                'not_interested:Not interested',
            ]),
            'social_activities' => implode(',', [
                'welcome_reception:Welcome Reception in Garden Hall',
                'gala_dinner:Gala Dinner',
                'ewda_celebration:EWDA 40th Anniversary Celebration',
                'dance_floorshow:Dance floor show and music in Lobby area',
                'student_mentor_mixer:Student and Mentor Mixer',
                'full_day_excursion_participant:Full Day Excursion - Participant',
                'full_day_excursion_student:Full Day Excursion - Student',
                'none_of_above:None of above',
            ]),
            'other_activities' => implode(',', [
                'mentor_program_interest:Mentor Program Interest',
                'charity_auction_item:Charity Auction Item',
                'none_of_above:None of above',
            ]),
        ];

        $fields = [
            [
                'name' => 'preconference_activities',
                'label' => 'Pre-Conference Activities',
                'description' => 'Activity options and prices change automatically based on selected registration fee.',
            ],
            [
                'name' => 'inconference_activities',
                'label' => 'In-Conference Activities',
                'description' => 'Activity options and prices change automatically based on selected registration fee.',
            ],
            [
                'name' => 'social_activities',
                'label' => 'Social Activities',
                'description' => 'Activity options and prices change automatically based on selected registration fee.',
            ],
            [
                'name' => 'other_activities',
                'label' => 'Other Activities',
                'description' => 'Activity options and prices change automatically based on selected registration fee.',
            ],
        ];

        $hasDisplayRegistrationView = Schema::hasColumn('registration_section_fields', 'display_registration_view');
        $hasInfoColumn = Schema::hasColumn('registration_section_fields', 'info');
        $now = Carbon::now();
        $fieldIds = [];

        foreach ($fields as $field) {
            $payload = [
                'registration_section_id' => $sectionId,
                'label' => $field['label'],
                'placeholder' => null,
                'required' => 0,
                'description' => $field['description'],
                'has_payment' => 0,
                'price' => null,
                'price_text' => null,
                'price_vat' => null,
                'price_text_vat' => null,
                'class' => 'col-md-12',
                'input_type' => 'radio',
                'options' => $allOptions[$field['name']],
                'predefined_content' => null,
                'conditions_js' => null,
                'position' => $position,
                'for_fees' => 1,
                'active' => 1,
                'updated_at' => $now,
            ];

            if ($hasInfoColumn) {
                $payload['info'] = null;
            }

            if ($hasDisplayRegistrationView) {
                $payload['display_registration_view'] = 1;
            }

            $existing = DB::table('registration_section_fields')->where('name', $field['name'])->first();

            if ($existing) {
                DB::table('registration_section_fields')->where('id', $existing->id)->update($payload);
                $fieldId = (int) $existing->id;
            } else {
                $fieldId = (int) DB::table('registration_section_fields')->insertGetId(array_merge($payload, [
                    'name' => $field['name'],
                    'created_at' => $now,
                ]));
                $position++;
            }

            $fieldIds[$field['name']] = $fieldId;
        }

        $activityConfigs = ewdaRegistrationActivityConfigurations();
        $fees = DB::table('registration_fees')->select('id', 'name')->get();

        foreach ($fees as $fee) {
            $profile = ewdaRegistrationFeeActivityProfile((string) $fee->name);
            $profileFields = $activityConfigs[$profile] ?? [];

            foreach ($fieldIds as $fieldName => $fieldId) {
                $hasOptions = !empty($profileFields[$fieldName] ?? []);
                if (!$hasOptions) {
                    continue;
                }

                $exists = DB::table('registration_fee_field')
                    ->where('registration_fee_id', $fee->id)
                    ->where('registration_field_id', $fieldId)
                    ->exists();

                if (!$exists) {
                    DB::table('registration_fee_field')->insert([
                        'registration_fee_id' => $fee->id,
                        'registration_field_id' => $fieldId,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]);
                }
            }
        }
    }

    public function down(): void
    {
        $names = [
            'preconference_activities',
            'inconference_activities',
            'social_activities',
            'other_activities',
        ];

        $fieldIds = DB::table('registration_section_fields')
            ->whereIn('name', $names)
            ->pluck('id')
            ->all();

        if (!empty($fieldIds)) {
            DB::table('registration_fee_field')->whereIn('registration_field_id', $fieldIds)->delete();
            DB::table('registration_section_fields')->whereIn('id', $fieldIds)->delete();
        }
    }
};
