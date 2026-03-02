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
            ->whereRaw('LOWER(name) LIKE ?', ['%letter of invitation%'])
            ->orWhereRaw('LOWER(name) LIKE ?', ['%letter of incitation%'])
            ->orWhere('selector', 'ackEmail')
            ->orderByRaw("CASE WHEN selector = 'ackEmail' THEN 0 ELSE 1 END")
            ->first();

        if (!$section) {
            return;
        }

        $hasDisplayRegistrationView = Schema::hasColumn('registration_section_fields', 'display_registration_view');
        $hasInfoColumn = Schema::hasColumn('registration_section_fields', 'info');

        $basePosition = (int) DB::table('registration_section_fields')
            ->where('registration_section_id', $section->id)
            ->max('position');

        $letterFieldPayload = [
            'registration_section_id' => $section->id,
            'label' => 'Letter of Invitation',
            'placeholder' => null,
            'required' => 0,
            'description' => null,
            'has_payment' => 0,
            'price' => null,
            'price_text' => null,
            'price_vat' => null,
            'price_text_vat' => null,
            'class' => 'col-md-6',
            'input_type' => 'radio',
            'options' => 'Yes|No',
            'predefined_content' => null,
            'conditions_js' => null,
            'position' => $basePosition + 1,
            'for_fees' => 0,
            'active' => 1,
            'updated_at' => $now,
        ];

        if ($hasInfoColumn) {
            $letterFieldPayload['info'] = null;
        }

        if ($hasDisplayRegistrationView) {
            $letterFieldPayload['display_registration_view'] = 1;
        }

        $letterField = DB::table('registration_section_fields')->where('name', 'letter_of_invitation')->first();
        if ($letterField) {
            DB::table('registration_section_fields')->where('id', $letterField->id)->update($letterFieldPayload);
        } else {
            DB::table('registration_section_fields')->insert(array_merge($letterFieldPayload, [
                'name' => 'letter_of_invitation',
                'created_at' => $now,
            ]));
        }

        $passportConditions = <<<'JS'
let passportNoField = document.getElementById('passport_no');
if (passportNoField) {
    let passportNoWrapper = passportNoField.closest('.col-12, .col-md-12, .col-md-6, .col-md-4, .col-md-3, .col-md-2') || passportNoField.parentElement;
    let showPassportNo = (formData.letter_of_invitation || '').toLowerCase() === 'yes';

    if (showPassportNo) {
        passportNoWrapper.classList.remove('d-none');
    } else {
        passportNoField.value = '';
        passportNoWrapper.classList.add('d-none');
    }
}
JS;

        $passportFieldPayload = [
            'registration_section_id' => $section->id,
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
            'conditions_js' => $passportConditions,
            'position' => $basePosition + 2,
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
            DB::table('registration_section_fields')->where('id', $passportField->id)->update($passportFieldPayload);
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
            ->whereIn('name', ['letter_of_invitation', 'passport_no'])
            ->delete();
    }
};
