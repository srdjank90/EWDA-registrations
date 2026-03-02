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
        Schema::create('registration_section_fields', function (Blueprint $table) {
            $table->id();
            $table->foreignId('registration_section_id')->constrained('registration_sections');
            $table->string('name');
            $table->string('label')->nullable();
            $table->string('placeholder')->nullable();
            $table->text('info')->nullable();
            $table->boolean('required')->default(0);
            $table->text('description')->nullable();
            $table->boolean('has_payment')->default(0);
            $table->float('price')->nullable();
            $table->text('price_text')->nullable();
            $table->float('price_vat')->nullable();
            $table->text('price_text_vat')->nullable();
            $table->string('input_type')->default('text');
            $table->string('class')->nullable();
            $table->text('options')->nullable();
            $table->json('setup')->nullable();
            $table->text('predefined_content')->nullable();
            $table->text('conditions_js')->nullable();
            $table->integer('position')->default(0);
            $table->boolean('for_fees')->default(0);
            $table->boolean('active')->default(1);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('registration_section_fields');
    }
};
