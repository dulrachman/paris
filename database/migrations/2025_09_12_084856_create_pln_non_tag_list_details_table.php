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
        Schema::create('pln_non_tag_list_details', function (Blueprint $table) {
            $table->ulid('id');
            $table->foreignUlid('pln_nontaglist_id')->constrained('pln_non_tagihan_listriks')->cascadeOnDelete();
            $table->string('nama');
            $table->string('registration_number');
            $table->string('transaction_name');
            $table->dateTime('registration_date');
            $table->integer('nilai_tagihan');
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
        Schema::dropIfExists('pln_non_tag_list_details');
    }
};
