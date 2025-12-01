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
        Schema::create('mega_central_finance_transactions', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('cascade');
            $table->string('provider');
            $table->string('cabang')->nullable();
            $table->string('contract_no');
            $table->string('customer_name');
            $table->string('customer_address')->nullable();
            $table->string('item_name')->nullable();
            $table->string('no_rangka')->nullable();
            $table->string('no_pol')->nullable();
            $table->string('last_paid_period');
            $table->date('last_paid_due_date');
            $table->string('tenor')->nullable();
            $table->integer('bill_amount');
            $table->integer('penalty_bill')->nullable();
            $table->integer('min_payment');
            $table->integer('max_payment');
            $table->integer('admin');
            $table->integer('fee');
            $table->string('reff');
            $table->string('ref_id');
            $table->string('product_code');
            $table->enum('transaction_status', ['pending', 'paid', 'failed', 'paid_but_failed'])->default('pending');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mega_central_finance_transactions');
    }
};
