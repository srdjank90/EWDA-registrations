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
        Schema::create('registration_sections', function (Blueprint $table) {
            $table->id();
            $table->string('selector')->unique();
            $table->string('name')->unique();
            $table->text('description')->nullable();
            $table->text('settings')->nullable();
            $table->boolean('is_initial_visible')->default(1);
            $table->boolean('show_name')->default(1);
            $table->boolean('show_description')->default(1);
            $table->text('conditions_js')->nullable();
            $table->integer('position')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('registration_sections');
    }
};
