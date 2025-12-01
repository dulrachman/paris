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
        Schema::create('telkom_transaction_details', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->foreignUlid('telkom_transaction_id')->constrained()->cascadeOnDelete();
            $table->string('periode');
            $table->integer('nilai_tagihan');
            $table->integer('fee');
            $table->integer('admin');
            $table->integer('total');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('telkom_transaction_details');
    }
};
