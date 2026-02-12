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
        Schema::create('manufacturing_order_segments', function (Blueprint $table) {
            $table->id();
            $table->integer('sequence_number')->default(0);
            $table->integer('manufacturing_order_id');
            $table->integer('manufacturing_order_segment_status_id');
            $table->string('name')->nullable();
            $table->boolean('is_build_america_buy_america')->default(true);
            $table->boolean('is_traveler')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('manufacturing_order_segments');
    }
};
