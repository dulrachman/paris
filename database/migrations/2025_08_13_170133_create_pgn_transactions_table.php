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
        Schema::create('pgn_transactions', function (Blueprint $table) {
            $table->ulid('id');
            $table->string('idPel');
            $table->string('refID');
            $table->string('nama');
            $table->string('alamat');
            $table->string('periode');
            $table->string('standAwal');
            $table->string('standAkhir');
            $table->string('pemakaian');
            $table->string('ref');
            $table->integer('tagihan');
            $table->integer('admin');
            $table->integer('totalTagihan');
            $table->foreignId('user_id')->nullable()->constrained()->cascadeOnDelete();
            $table->enum('transaction_status', ['pending', 'paid', 'failed','paid_but_failed'])->default('pending');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pgn_transactions');
    }
};
