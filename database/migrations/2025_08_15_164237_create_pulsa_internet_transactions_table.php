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
        Schema::create('pulsa_internet_transactions', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->string('product_id');
            $table->string('msisdn');
            $table->string('nominal');
            $table->string('provider');
            $table->string('trxID')->nullable();
            $table->string('VoucherSN')->nullable();
            $table->integer('total_price');
            $table->foreignId('user_id')->nullable()->constrained()->cascadeOnDelete();
            $table->enum('transaction_status', ['pending', 'paid', 'failed', 'paid_but_failed'])->default('pending');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pulsa_internet_transactions');
    }
};
