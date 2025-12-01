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
        Schema::create('flight_transactions', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->foreignId('user_id')->nullable()->constrained('users')->cascadeOnDelete();
            $table->string('booking_code');
            $table->string('buyer_phone');
            $table->string('buyer_email');
            $table->string('buyer_name');
            $table->string('origin_name');
            $table->date('departure_date');
            $table->string('destination_name');
            $table->integer('price');
            $table->longText('eticketpdf')->nullable();
            $table->enum('status', ['lunas', 'belum_dibayar', 'pending', 'gagal','paid_but_failed']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('flight_transactions');
    }
};
