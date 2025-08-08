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
        Schema::create('manufacturing_order_headers', function (Blueprint $table) {
            $table->id();
            $table->integer('kit_list_id')->nullable();
            $table->integer('manufacturing_order_header_status_id')->nullable();
            $table->string('ref_number')->nullable();
            $table->integer('ref_number_count')->nullable();
            $table->integer('product_id');
            $table->string('product_name')->nullable();
            $table->string('mo_id')->nullable();
            $table->string('bom_item')->nullable();
            $table->string('bom_revision_number')->nullable();
            $table->boolean('is_build_america_buy_america')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('manufacturing_order_headers');
    }
};
