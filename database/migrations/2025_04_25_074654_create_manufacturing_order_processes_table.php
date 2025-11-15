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
        Schema::create('manufacturing_order_processes', function (Blueprint $table) {
            $table->id();
            $table->integer('manufacturing_order_id')->nullable();
            $table->integer('manufacturing_order_station_id');
            $table->integer('manufacturing_order_process_status_id');
            $table->string('name')->nullable();
            $table->boolean('is_build_america_buy_america')->default(true);
            $table->boolean('operator_completed')->default(false);
            $table->boolean('is_quality')->default(true);
            $table->boolean('quality_validated')->default(false);
            $table->string('cycle_time')->nullable();
            $table->boolean('is_hold')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('manufacturing_order_processes');
    }
};
