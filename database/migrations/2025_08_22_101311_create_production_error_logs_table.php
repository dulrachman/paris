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
        Schema::create('production_error_logs', function (Blueprint $table) {
            $table->id();
            $table->string('transaction_id')->nullable();
            $table->string('booking_id')->nullable();
            $table->string('response_code')->nullable();
            $table->string('transaction_type')->nullable();
            $table->string('customer_number')->nullable();
            $table->string('developer_message')->nullable();
            $table->enum('error_status', ['fixed', 'still error'])->default('still error')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('production_error_logs');
    }
};
