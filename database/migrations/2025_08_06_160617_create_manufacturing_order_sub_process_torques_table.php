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
        Schema::create('manufacturing_order_sub_process_torques', function (Blueprint $table) {
            $table->id();
            $table->integer('manufacturing_order_sub_process_id');
            $table->integer('product_segment_sub_process_id');
            $table->string('torque_name')->nullable();
            $table->decimal('min', 4, 2);
            $table->decimal('max', 4, 2);
            $table->decimal('value', 4, 2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('manufacturing_order_sub_process_torques');
    }
};
