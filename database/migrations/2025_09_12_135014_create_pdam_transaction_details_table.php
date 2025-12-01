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
        Schema::create('pdam_transaction_details', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->foreignUlid('pdam_transaction_id')->constrained()->cascadeOnDelete();
            $table->string('periode');
            $table->string('pemakaian');
            $table->string('meter_awal');
            $table->string('meter_akhir');
            $table->string('nilai_tagihan');
            $table->string('penalty');
            $table->string('tagihan_lain');
            $table->string('alamat')->nullable();
            $table->integer('admin');
            $table->integer('total');
            $table->integer('tarif')->nullable();
            $table->integer('fee');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pdam_transaction_details');
    }
};
