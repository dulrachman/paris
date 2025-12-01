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
        Schema::create('telkom_transactions', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->string('ref_id');
            $table->string('id_pel');
            $table->string('kode_area');
            $table->string('divre');
            $table->string('datel');
            $table->string('nama');
            $table->integer('jumlah_tagihan');
            $table->string('product_code');
            $table->foreignId('user_id')->nullable()->constrained()->cascadeOnDelete();
            $table->integer('total_tagihan');
            $table->enum('transaction_status', ['pending', 'paid', 'failed', 'paid_but_failed'])->default('pending');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('telkom_transactions');
    }
};
