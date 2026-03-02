<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('registration_fees', function (Blueprint $table) {
            $table->float('price_regular', 2)->nullable()->after('text_early_vat');
            $table->text('text_regular')->nullable()->after('price_regular');
            $table->float('price_regular_vat', 2)->nullable()->after('text_regular');
            $table->text('text_regular_vat')->nullable()->after('price_regular_vat');
        });
    }

    public function down(): void
    {
        Schema::table('registration_fees', function (Blueprint $table) {
            $table->dropColumn(['price_regular', 'text_regular', 'price_regular_vat', 'text_regular_vat']);
        });
    }
};
