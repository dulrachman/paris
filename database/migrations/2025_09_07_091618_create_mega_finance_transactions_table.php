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
        Schema::create('mega_finance_transactions', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->foreignId('user_id')->nullable()->constrained()->cascadeOnDelete();
            $table->string('nomor_kontrak');
            $table->string('nama');
            $table->string('angsuran_ke');
            $table->string('tagihan');
            $table->string('product_code');
            $table->string('ref_id');
            $table->integer('denda');
            $table->integer('admin');
            $table->integer('fee');
            $table->integer('total_bayar');
            $table->enum('transaction_status', ['pending', 'paid', 'failed', 'paid_but_failed'])->default('pending');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mega_finance_transactions');
    }
};
