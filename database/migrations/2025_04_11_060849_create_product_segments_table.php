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
        Schema::create('product_segments', function (Blueprint $table) {
            $table->id();
            $table->integer('sequence_number')->default(0);
            $table->integer('product_id');
            $table->string('name')->nullable();
            $table->longtext('description')->nullable();
            $table->boolean('is_serial')->default(false);
            $table->boolean('is_any')->default(false);
            $table->boolean('is_active')->default(true);
            $table->string('product_code')->nullable();
            $table->integer('order_by_id')->nullable();
            $table->boolean('is_traveler')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_segments');
    }
};
