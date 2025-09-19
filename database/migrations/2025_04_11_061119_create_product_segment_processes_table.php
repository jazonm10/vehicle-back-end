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
        Schema::create('product_segment_processes', function (Blueprint $table) {
            $table->id();
            $table->integer('product_segment_station_id');
            $table->string('name')->nullable();
            $table->longText('description')->nullable();
            $table->boolean('is_quality')->default(false);
            $table->string('cycle_time')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_segment_processes');
    }
};
