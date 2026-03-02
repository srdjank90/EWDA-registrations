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
        $hasInfoColumn = Schema::hasColumn('registration_section_fields', 'info');
        $hasDisplayRegistrationView = Schema::hasColumn('registration_section_fields', 'display_registration_view');

        $letterPosition = (int) (DB::table('registration_section_fields')
            ->where('registration_section_id', $sectionId)
            ->where('name', 'letter_of_invitation')
            ->value('position') ?? 1);

        $payload = [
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
            'class' => 'col-md-6',
            'input_type' => 'text',
            'options' => null,
            'predefined_content' => null,
            'conditions_js' => null,
            'position' => $letterPosition + 1,
            'for_fees' => 0,
            'active' => 1,
            'updated_at' => $now,
        ];

        if ($hasInfoColumn) {
            $payload['info'] = null;
        }

        if ($hasDisplayRegistrationView) {
            $payload['display_registration_view'] = 1;
        }

        DB::table('registration_section_fields')->updateOrInsert(
            ['name' => 'passport_no'],
            array_merge($payload, ['created_at' => $now])
        );
    }

    public function down(): void
    {
        DB::table('registration_section_fields')->where('name', 'passport_no')->delete();
    }
};
