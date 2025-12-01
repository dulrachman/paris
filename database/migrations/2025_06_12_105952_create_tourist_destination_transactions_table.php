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
        Schema::create('tourist_destination_transactions', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->string('user_id')->nullable();
            $table->string('name')->nullable();
            $table->string('email');
            $table->string('contact');
            $table->string('contact_person_name');
            $table->string('tourist_destination_id');
            $table->string('tourist_destination_name');
            $table->integer('adult_tourist');
            $table->integer('child_tourist');
            $table->integer('infant_tourist');
            $table->integer('total_price');
            $table->dateTime('activity_date');
            $table->enum('status_transaction', ['paid', 'hold', 'expired','fail','pending'])->default('hold');
            $table->timestamp('payment_expired_time');
            $table->string('string_date');
            $table->integer('ratings')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tourist_destination_tracsactions');
    }
};
