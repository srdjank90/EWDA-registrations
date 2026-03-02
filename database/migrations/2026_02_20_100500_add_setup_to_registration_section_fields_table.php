<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('registration_section_fields', 'setup')) {
            Schema::table('registration_section_fields', function (Blueprint $table) {
                $table->json('setup')->nullable()->after('options');
            });
        }

        $activityFieldNames = [
            'preconference_activities',
            'inconference_activities',
            'social_activities',
            'other_activities',
        ];

        $fields = DB::table('registration_section_fields')
            ->select(['id', 'name', 'options', 'setup'])
            ->whereIn('name', $activityFieldNames)
            ->get();

        foreach ($fields as $field) {
            if (!empty($field->setup)) {
                continue;
            }

            $options = (string) ($field->options ?? '');
            if ($options === '') {
                continue;
            }

            $decoded = json_decode($options, true);
            if (!is_array($decoded) || !isset($decoded['items']) || !is_array($decoded['items'])) {
                continue;
            }

            DB::table('registration_section_fields')
                ->where('id', $field->id)
                ->update([
                    'setup' => json_encode([
                        'mode' => 'fee_matrix',
                        'items' => $decoded['items'],
                    ], JSON_UNESCAPED_UNICODE),
                ]);
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('registration_section_fields', 'setup')) {
            Schema::table('registration_section_fields', function (Blueprint $table) {
                $table->dropColumn('setup');
            });
        }
    }
};
