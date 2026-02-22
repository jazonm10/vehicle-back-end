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
        Schema::create('preparation_costs', function (Blueprint $table) {
            $table->id();
            $table->integer('vehicle_id')->nullable();
            $table->longtext('description')->nullable();
            $table->decimal('cost', 10, 2);
            $table->timestamp('date_added')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('preparation_costs');
    }
};
