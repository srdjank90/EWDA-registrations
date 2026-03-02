<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $now = Carbon::now();

        $section = DB::table('registration_sections')
            ->where('selector', 'ackEmail')
            ->orWhereRaw('LOWER(name) LIKE ?', ['%letter of invitation%'])
            ->orWhereRaw('LOWER(name) LIKE ?', ['%letter of incitation%'])
            ->orderByRaw("CASE WHEN selector = 'ackEmail' THEN 0 ELSE 1 END")
            ->first();

        if (!$section) {
            return;
        }

        $sectionId = (int) $section->id;
        $hasDisplayRegistrationView = Schema::hasColumn('registration_section_fields', 'display_registration_view');
        $hasInfoColumn = Schema::hasColumn('registration_section_fields', 'info');

        $basePosition = (int) DB::table('registration_section_fields')
            ->where('registration_section_id', $sectionId)
            ->max('position');

        $common = [
            'registration_section_id' => $sectionId,
            'placeholder' => null,
            'required' => 0,
            'description' => null,
            'has_payment' => 0,
            'price' => null,
            'price_text' => null,
            'price_vat' => null,
            'price_text_vat' => null,
            'for_fees' => 0,
            'active' => 1,
            'updated_at' => $now,
        ];

        if ($hasInfoColumn) {
            $common['info'] = null;
        }

        if ($hasDisplayRegistrationView) {
            $common['display_registration_view'] = 1;
        }

        $letterPayload = array_merge($common, [
            'label' => 'Letter of Invitation',
            'class' => 'col-md-6',
            'input_type' => 'radio',
            'options' => 'Yes|No',
            'predefined_content' => null,
            'conditions_js' => null,
            'position' => $basePosition + 1,
        ]);

        $letter = DB::table('registration_section_fields')->where('name', 'letter_of_invitation')->first();
        if ($letter) {
            DB::table('registration_section_fields')->where('id', $letter->id)->update($letterPayload);
            $letterPosition = (int) ($letter->position ?? ($basePosition + 1));
        } else {
            DB::table('registration_section_fields')->insert(array_merge($letterPayload, [
                'name' => 'letter_of_invitation',
                'created_at' => $now,
            ]));
            $letterPosition = $basePosition + 1;
        }

        $passportPayload = array_merge($common, [
            'label' => 'Passport No',
            'class' => 'col-md-6 d-none',
            'input_type' => 'text',
            'options' => null,
            'predefined_content' => null,
            'conditions_js' => null,
            'position' => $letterPosition + 1,
        ]);

        $passport = DB::table('registration_section_fields')->where('name', 'passport_no')->first();
        if ($passport) {
            DB::table('registration_section_fields')->where('id', $passport->id)->update($passportPayload);
        } else {
            DB::table('registration_section_fields')->insert(array_merge($passportPayload, [
                'name' => 'passport_no',
                'created_at' => $now,
            ]));
        }
    }

    public function down(): void
    {
        // keep data on rollback
    }
};
