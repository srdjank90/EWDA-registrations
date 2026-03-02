<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('registration_section_fields')
            ->whereIn('name', [
                'preconference_activities',
                'inconference_activities',
                'social_activities',
                'other_activities',
            ])
            ->update([
                'input_type' => 'activities',
            ]);
    }

    public function down(): void
    {
        DB::table('registration_section_fields')
            ->whereIn('name', [
                'preconference_activities',
                'inconference_activities',
                'social_activities',
                'other_activities',
            ])
            ->where('input_type', 'activities')
            ->update([
                'input_type' => 'radio',
            ]);
    }
};
