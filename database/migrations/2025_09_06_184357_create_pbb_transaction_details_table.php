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
        Schema::create('pbb_transaction_details', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->foreignUlid('pbb_transaction_id')->constrained()->cascadeOnDelete();
            $table->string('periode');
            $table->string('jatuhTempo');
            $table->string('nilai_tagihan');
            $table->integer('denda');
            $table->integer('admin');
            $table->integer('total');
            $table->integer('fee');
            $table->string('referensi')->nullable();
            $table->string('referensi_pemda')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pbb_transaction_details');
    }
};
