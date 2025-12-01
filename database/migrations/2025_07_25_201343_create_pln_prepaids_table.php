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
        Schema::create('pln_prepaids', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->foreignId('user_id')->nullable()->constrained()->cascadeOnDelete();
            $table->string('ref_id');
            $table->string('subscriber_id');
            $table->string('nama');
            $table->string('msn');
            $table->string('tarif');
            $table->string('daya');
            $table->integer('admin');
            $table->string('power_purchase_unsold')->nullable();
            $table->string('product_code');
            $table->integer('power_purchase_denomination')->nullable();
            $table->string('token_number')->nullable();
            $table->bigInteger('total_tagihan')->nullable();
            $table->enum('transaction_status', ['pending', 'paid', 'failed','paid_but_failed'])->default('pending');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pln_prepaids');
    }
};
