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
        Schema::create('manufacturing_order_station_durations', function (Blueprint $table) {
            $table->id();
            $table->integer('manufacturing_order_station_id');
            $table->integer('manufacturing_order_station_status_id');
            $table->string('serial_number')->nullable();
            $table->timestamp('start_time')->nullable();
            $table->timestamp('end_time')->nullable();
            $table->longtext('remarks')->nullable();
            $table->integer('manage_user_start')->nullable();
            $table->integer('manage_user_stop')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('manufacturing_order_station_durations');
    }
};
