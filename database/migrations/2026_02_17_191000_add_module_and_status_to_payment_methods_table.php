<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('payment_methods', function (Blueprint $table) {
            if (!Schema::hasColumn('payment_methods', 'type')) {
                $table->string('type')->default('bank-transfer')->after('name');
            }

            if (!Schema::hasColumn('payment_methods', 'module')) {
                $table->string('module')->default('core')->after('mode');
            }

            if (!Schema::hasColumn('payment_methods', 'is_active')) {
                $table->boolean('is_active')->default(true)->after('module');
            }
        });

        // Backfill module ownership for existing payment methods.
        if (Schema::hasColumn('payment_methods', 'module')) {
            DB::table('payment_methods')->whereNull('module')->update(['module' => 'core']);
            DB::table('payment_methods')->where('module', '')->update(['module' => 'core']);
            DB::table('payment_methods')->where('type', 'bank-transfer')->update(['module' => 'core']);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('payment_methods', function (Blueprint $table) {
            if (Schema::hasColumn('payment_methods', 'is_active')) {
                $table->dropColumn('is_active');
            }

            if (Schema::hasColumn('payment_methods', 'module')) {
                $table->dropColumn('module');
            }

            if (Schema::hasColumn('payment_methods', 'type')) {
                $table->dropColumn('type');
            }
        });
    }
};
