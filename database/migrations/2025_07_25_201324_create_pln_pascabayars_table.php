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
        Schema::create('pln_pascabayars', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->string('ref_id');
            $table->foreignId('user_id')->nullable()->constrained()->cascadeOnDelete();
            $table->string('subscriber_id');
            $table->string('nama');
            $table->string('tarif');
            $table->string('daya');
            $table->string('lembar_tagihan_total');
            $table->string('lembar_tagihan');
            $table->string('periode');
            $table->string('nilai_tagihan');
            $table->integer('denda');
            $table->integer('admin');
            $table->integer('total');
            $table->string('product_code');
            $table->enum('transaction_status', ['pending', 'paid', 'failed', 'paid_but_failed'])->default('pending');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pln_pascabayars');
    }
};
