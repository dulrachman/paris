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
        Schema::create('top_up_transactions', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->string('idPel');
            $table->string('ref')->nullable();
            $table->string('trxID')->nullable();
            $table->string('category');
            $table->string('productCode');
            $table->integer('totalPrice');
            $table->foreignId('user_id')->nullable()->constrained()->cascadeOnDelete();
            $table->enum('transaction_status', ['pending', 'paid', 'failed', 'paid_but_failed'])->default('pending');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('top_up_transactions');
    }
};
