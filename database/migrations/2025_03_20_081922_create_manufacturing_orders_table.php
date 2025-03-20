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
            $table->string('mo_id')->nullable();
            $table->string('pcn_number')->nullable();
            $table->string('description')->nullable();
            $table->string('location')->nullable();
            $table->string('bom_item')->nullable();
            $table->string('bom_revision_number')->nullable();
            $table->string('order_quantity')->nullable();
            $table->string('order_date')->nullable();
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
