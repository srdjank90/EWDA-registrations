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
        Schema::create('registrations', function (Blueprint $table) {
            $table->id();
            $table->string('key'); // Key of registration XX-XXXXXXXX
            $table->float('price', 2)->nullable();
            $table->text('payment_text')->nullable();
            $table->integer('payment_method_id')->nullable();
            $table->string('payment_method_type')->nullable();
            $table->boolean('sent_confirmation_email')->default(0);
            $table->boolean('sent_invoice_email')->default(0);
            $table->string('status'); // Status of registration (submited, approved, rejected)
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('registrations');
    }
};
