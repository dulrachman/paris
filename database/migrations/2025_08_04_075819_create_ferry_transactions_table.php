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
        Schema::create('ferry_transactions', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('cascade');
            $table->string('contact_name')->nullable();
            $table->string('contact_email')->nullable();
            $table->string('contact_phone')->nullable();
            $table->string('vessel_name')->nullable();
            $table->string('cabin_class')->nullable();
            $table->string('depart_trip_id');
            $table->string('depart_date')->nullable();
            $table->string('return_date')->nullable();
            $table->string('depart_port_origin_name')->nullable();
            $table->string('depart_port_destination_name')->nullable();
            $table->string('depart_port_origin_id')->nullable();
            $table->string('depart_port_destination_id')->nullable();
            $table->string('country_origin')->nullable();
            $table->string('country_destination')->nullable();
            $table->boolean('is_round_trip');
            $table->boolean('is_return_open');
            $table->string('return_trip_id')->nullable();
            $table->string('return_port_origin_id')->nullable();
            $table->string('return_port_origin_name')->nullable();
            $table->string('return_port_destination_name')->nullable();
            $table->string('return_port_destination_id')->nullable();
            $table->integer('adult_qty');
            $table->integer('child_qty');
            $table->integer('infant_qty');
            $table->enum('status_transaction', ['pending', 'paid', 'fail','paid_but_failed'])->default('pending');
            $table->integer('diskon');
            $table->integer('normal_price');
            $table->string('reserve_booking_id')->nullable();
            $table->integer('total_price')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ferry_transactions');
    }
};
