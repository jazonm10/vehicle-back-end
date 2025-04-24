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
            $table->longtext('description')->nullable();
            $table->boolean('is_serial')->default(false);
            $table->boolean('is_active')->default(true);
            $table->string('product_code')->nullable();
            $table->string('serial_quantity')->nullable();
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
