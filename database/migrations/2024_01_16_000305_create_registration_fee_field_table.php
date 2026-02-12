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
        Schema::create('registration_fee_field', function (Blueprint $table) {
            $table->id();
            $table->foreignId('registration_fee_id')->constrained();
            $table->foreignId('registration_field_id')->constrained('registration_section_fields', 'id');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('registration_fee_field');
    }
};
