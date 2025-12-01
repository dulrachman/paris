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
        Schema::create('pbb_transactions', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->string('ref_id');
            $table->string('id_pel');
            $table->string('nop');
            $table->string('tahun_pajak');
            $table->string('nama');
            $table->string('lokasi_op');
            $table->string('jumlah_tagihan');
            $table->string('product_code');
            $table->foreignId('user_id')->nullable()->constrained()->cascadeOnDelete();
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
        Schema::dropIfExists('pbb_transactions');
    }
};
