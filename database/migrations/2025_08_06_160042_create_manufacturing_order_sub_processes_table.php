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
        Schema::create('manufacturing_order_sub_processes', function (Blueprint $table) {
            $table->id();
            $table->integer('manufacturing_order_id')->nullable();
            $table->integer('manufacturing_order_station_id');
            $table->integer('manufacturing_order_process_id');
            $table->integer('manufacturing_order_process_status_id');
            $table->string('name')->nullable();
            $table->string('ipn_number')->nullable();
            $table->integer('serial_quantity')->nullable();
            $table->integer('serial_count')->nullable();
            $table->boolean('is_serial')->default(true);
            $table->boolean('is_kit_list')->default(true);
            $table->boolean('is_torque')->default(true);
            $table->string('invoice_serial_number')->nullable();
            $table->string('harness_serial_number')->nullable();
            $table->string('machine_tool_torque_range')->nullable();
            $table->string('machine_tool_torque_name')->nullable();
            $table->string('machine_tool_torque_value')->nullable();
            $table->boolean('is_chemical')->default(true);
            $table->string('chemical_name')->nullable();
            $table->timestamp('chemical_expiration')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('manufacturing_order_sub_processes');
    }
};
