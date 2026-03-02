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

        $sectionId = DB::table('registration_section_fields')
            ->where('name', 'letter_of_invitation')
            ->value('registration_section_id');

        if (!$sectionId) {
            $section = DB::table('registration_sections')
                ->whereRaw('LOWER(name) LIKE ?', ['%letter of invitation%'])
                ->orWhereRaw('LOWER(name) LIKE ?', ['%letter of incitation%'])
                ->orWhere('selector', 'ackEmail')
                ->orderByRaw("CASE WHEN selector = 'ackEmail' THEN 0 ELSE 1 END")
                ->first();

            if (!$section) {
                return;
            }

            $sectionId = (int) $section->id;
        }

        $hasInfoColumn = Schema::hasColumn('registration_section_fields', 'info');
        $hasDisplayRegistrationView = Schema::hasColumn('registration_section_fields', 'display_registration_view');

        $letterField = DB::table('registration_section_fields')->where('name', 'letter_of_invitation')->first();
        $basePosition = $letterField
            ? ((int) $letterField->position)
            : ((int) DB::table('registration_section_fields')->where('registration_section_id', $sectionId)->max('position'));

        $passportFieldPayload = [
            'registration_section_id' => $sectionId,
            'label' => 'Passport No',
            'placeholder' => null,
            'required' => 0,
            'description' => null,
            'has_payment' => 0,
            'price' => null,
            'price_text' => null,
            'price_vat' => null,
            'price_text_vat' => null,
            'class' => 'col-md-6 d-none',
            'input_type' => 'text',
            'options' => null,
            'predefined_content' => null,
            'conditions_js' => null,
            'position' => $basePosition + 1,
            'for_fees' => 0,
            'active' => 1,
            'updated_at' => $now,
        ];

        if ($hasInfoColumn) {
            $passportFieldPayload['info'] = null;
        }

        if ($hasDisplayRegistrationView) {
            $passportFieldPayload['display_registration_view'] = 1;
        }

        $passportField = DB::table('registration_section_fields')->where('name', 'passport_no')->first();

        if ($passportField) {
            DB::table('registration_section_fields')
                ->where('id', $passportField->id)
                ->update($passportFieldPayload);
        } else {
            DB::table('registration_section_fields')->insert(array_merge($passportFieldPayload, [
                'name' => 'passport_no',
                'created_at' => $now,
            ]));
        }
    }

    public function down(): void
    {
        DB::table('registration_section_fields')
            ->where('name', 'passport_no')
            ->delete();
    }
};
