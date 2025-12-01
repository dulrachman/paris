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
        Schema::create('sindo_ferry_transactions', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->foreignId('user_id')->nullable()->constrained('users')->cascadeOnDelete();
            $table->string('booking_code');
            $table->string('name')->nullable();
            $table->boolean('is_return_trip');
            $table->boolean('is_return_trip_open');
            $table->date('departure_date');
            $table->string('route_id');
            $table->string('trip_id');
            $table->string('departure_time');
            $table->string('departure_time_arrival');
            $table->string('gate_open');
            $table->string('gate_close');
            $table->date('return_date')->nullable();
            $table->string('return_route_id')->nullable();
            $table->string('return_trip_id')->nullable();
            $table->string('return_time')->nullable();
            $table->string('return_time_arrival')->nullable();
            $table->string('return_gate_open')->nullable();
            $table->string('return_gate_close')->nullable();
            $table->string('departure_code')->nullable();
            $table->string('return_code')->nullable();
            $table->string('nama_pemesan_tiket')->nullable();
            $table->string('no_pemesan_tiket')->nullable();
            $table->string('email_pemesan_tiket')->nullable();
            $table->integer('dewasa');
            $table->integer('anak');
            $table->integer('balita');
            $table->integer('total_price')->nullable();
            $table->enum('transaction_status', ['pending', 'paid', 'failed', 'paid_but_failed'])->default('pending');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sindo_ferry_transactions');
    }
};
