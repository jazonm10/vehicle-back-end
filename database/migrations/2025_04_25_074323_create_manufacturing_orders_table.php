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
        Schema::create('manufacturing_orders', function (Blueprint $table) {
            $table->id();
            $table->integer('manufacturing_order_header_id')->nullable();
            $table->string('product_ref_code')->nullable();
            $table->integer('product_ref_count')->nullable();
            $table->string('serial_number')->nullable();
            $table->integer('product_id');
            $table->string('product_name')->nullable();
            $table->integer('manufacturing_order_status_id')->nullable();
            $table->string('mo_id')->nullable();
            $table->string('bom_item')->nullable();
            $table->string('bom_revision_number')->nullable();
            $table->boolean('is_build_america_buy_america')->default(true);
            $table->string('license_no')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('manufacturing_orders');
    }
};
