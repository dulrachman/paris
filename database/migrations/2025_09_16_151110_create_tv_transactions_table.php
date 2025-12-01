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
        Schema::create('tv_transactions', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->foreignId('user_id')->nullable()->constrained()->cascadeOnDelete();
            $table->string('id_pel');
            $table->string('nama');
            $table->string('reff');
            $table->string('jumlah_tagihan');
            $table->integer('total_tagihan');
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
        Schema::dropIfExists('tv_transactions');
    }
};
