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
        Schema::create('bpjskes_transactions', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->foreignId('user_id')->nullable()->constrained()->cascadeOnDelete();
            $table->string('no_va');
            $table->string('nama');
            $table->string('nama_cabang');
            $table->string('jumlah_periode');
            $table->string('jumlah_peserta');
            $table->integer('tagihan');
            $table->integer('admin');
            $table->integer('total');
            $table->string('customer_data');
            $table->string('product_code');
            $table->string('ref_id');
            $table->enum('transaction_status', ['pending', 'paid', 'failed', 'paid_but_failed'])->default('pending');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bpjskes_transactions');
    }
};
