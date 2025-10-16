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
        Schema::create('product_segment_sub_processes', function (Blueprint $table) {
            $table->id();
            $table->integer('product_segment_process_id');
            $table->string('name')->nullable();
            $table->string('ipn_number')->nullable();
            $table->longtext('description')->nullable();
            $table->boolean('is_serial')->default(false);
            $table->boolean('is_active')->default(true);
            $table->boolean('is_kit_list')->default(true);
            $table->string('sub_assembly_serial')->nullable();
            $table->boolean('is_torque')->default(false);
            $table->integer('serial_quantity')->nullable();
            $table->boolean('is_chemical')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_segment_sub_processes');
    }
};
