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
        Schema::create('product_segment_stations', function (Blueprint $table) {
            $table->id();
            $table->integer('sequence_number')->default(0);
            $table->integer('product_segment_id');
            $table->string('name')->nullable();
            $table->longtext('description')->nullable();
            $table->string('product_code')->nullable();
            $table->boolean('is_serial')->default(false);
            $table->integer('license_id')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_segment_stations');
    }
};
