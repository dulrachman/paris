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
        Schema::create('tourist_destinations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('destination_category_id')->constrained()->cascadeOnDelete();
            $table->longText('embed_gmap');
            $table->string('destination_img');
            $table->string('destination_name');
            $table->string('city');
            $table->longText('desc');
            $table->longText('rundown');
            $table->longText('include');
            $table->integer('price_adult');
            $table->integer('total_adult_ticket');
            $table->integer('price_child');
            $table->integer('total_child_ticket');
            $table->integer('price_infant');
            $table->integer('total_infant_ticket');
            $table->integer('minimum_total_tourist');
            $table->string('days');
            $table->integer('ratings')->nullable();
            $table->integer('discount')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tourist_destinations');
    }
};
