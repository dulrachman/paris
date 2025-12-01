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
        Schema::create('bpjskes_transaction_details', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->foreignUlid('bpjskes_transaction_id')->constrained()->cascadeOnDelete();
            $table->string('no_peserta');
            $table->string('nama');
            $table->string('premi');
            $table->string('saldo');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bpjskes_transaction_details');
    }
};
