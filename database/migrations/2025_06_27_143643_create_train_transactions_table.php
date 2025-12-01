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
        Schema::create('train_transactions', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->foreignId('user_id')->nullable()->constrained('users')->cascadeOnDelete();
            $table->string('bookingcode');
            $table->string('stationorigincode');
            $table->string('stationdestinationcode');
            $table->string('stasiun_origin_name');
            $table->string('stasiun_dest_name');
            $table->date('departdate');
            $table->string('customername');
            $table->string('customerphone');
            $table->string('customeremail');
            $table->integer('totalamount');
            $table->longText('eticketpdf')->nullable();
            $table->enum('status', ['lunas', 'belum_dibayar', 'pending', 'gagal','paid_but_failed'])->default('belum_dibayar');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('train_transactions');
    }
};
