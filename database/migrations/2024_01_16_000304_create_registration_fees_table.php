<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('registration_fees', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description')->nullable();
            $table->float('price_early', 2)->nullable();
            $table->text('text_early')->nullable();
            $table->float('price_early_vat', 2)->nullable();
            $table->text('text_early_vat')->nullable();
            $table->float('price_regular', 2)->nullable();
            $table->text('text_regular')->nullable();
            $table->float('price_regular_vat', 2)->nullable();
            $table->text('text_regular_vat')->nullable();
            $table->float('price_late', 2)->nullable();
            $table->text('text_late')->nullable();
            $table->float('price_late_vat', 2)->nullable();
            $table->text('text_late_vat')->nullable();
            $table->text('conditions_js')->nullable();
            $table->boolean('has_payment')->default(1);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('registration_fees');
    }
};
