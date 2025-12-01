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
        Schema::create('tv_transaction_details', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->foreignUlid('tv_transaction_id')->constrained()->cascadeOnDelete();
            $table->string('periode')->nullable();
            $table->string('jatuh_tempo')->nullable();
            $table->integer('nilai_tagihan')->nullable();
            $table->string('referensi')->nullable();
            $table->string('no_ref_1')->nullable();
            $table->string('no_ref_2')->nullable();
            $table->string('paket')->nullable();
            $table->string('admin')->nullable();
            $table->integer('total');
            $table->integer('fee');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tv_transaction_details');
    }
};
