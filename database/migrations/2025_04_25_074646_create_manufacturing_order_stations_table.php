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
        Schema::create('manufacturing_order_stations', function (Blueprint $table) {
            $table->id();
            $table->integer('sequence_number');
            $table->integer('manufacturing_order_id')->nullable();
            $table->integer('manufacturing_order_segment_id');
            $table->integer('manufacturing_order_segment_sequence_number');
            $table->integer('manufacturing_order_station_status_id');
            $table->string('name')->nullable();
            $table->integer('product_station_id')->nullable();
            $table->string('product_ref_code')->nullable();
            $table->integer('product_ref_count')->nullable();
            $table->boolean('is_serial')->default(true);
            $table->string('mo_id')->nullable();
            $table->string('serial_number')->nullable();
            $table->string('top_level_serial_number')->nullable();
            $table->integer('assign_process_id')->nullable();
            $table->string('work_number')->nullable();
            $table->boolean('is_build_america_buy_america')->default(true);
            $table->integer('license_id')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('manufacturing_order_stations');
    }
};
