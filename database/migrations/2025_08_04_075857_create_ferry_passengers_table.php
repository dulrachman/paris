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
        Schema::create('ferry_passengers', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->foreignUlid('ferry_transaction_id')->constrained('ferry_transactions')->onDelete('cascade');
            $table->string('name');
            $table->date('birth_date');
            $table->string('nationality_id');
            $table->string('nationality_name');
            $table->string('country_residence_id');
            $table->string('country_residence_name');
            $table->enum('gender',['M','F']);
            $table->string('passport_no');
            $table->string('passport_place_issue');
            $table->string('passport_country_issue_id');
            $table->string('passport_country_issue_name');
            $table->string('passport_issue_date');
            $table->string('passport_expiry_date');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ferry_passengers');
    }
};
