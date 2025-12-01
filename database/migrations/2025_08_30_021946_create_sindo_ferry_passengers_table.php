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
        Schema::create('sindo_ferry_passengers', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->string('passenger_id');
            $table->foreignUlid('sindo_ferry_transaction_id')->constrained('sindo_ferry_transactions')->onDelete('cascade');
            $table->string('passport_number');
            $table->string('issuance_country_id');
            $table->date('issue_date');
            $table->date('expiry_date');
            $table->date('date_of_birth');
            $table->string('full_name');
            $table->enum('gender', [0, 1]);
            $table->string('place_of_birth')->nullable();
            $table->string('nationality_id');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sindo_ferry_passengers');
    }
};
