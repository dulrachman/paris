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
        Schema::create('train_passengers', function (Blueprint $table) {
            $table->id();
            $table->foreignUlid('tran_transaction_id')->constrained('train_transactions')->cascadeOnDelete();
            $table->string('idnumber');
            $table->string('name');
            $table->string('passengertype');
            $table->date('birthdate');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('train_passengers');
    }
};
