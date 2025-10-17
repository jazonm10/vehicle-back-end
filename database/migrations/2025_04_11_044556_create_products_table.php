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
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->integer('product_item_id')->nullable();
            $table->integer('product_status_id')->nullable();
            $table->string('bom_item');
            $table->string('description')->nullable();
            $table->string('bom_revision_number')->nullable();
            $table->string('product_code')->nullable();
            $table->boolean('is_build_america_buy_america')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
