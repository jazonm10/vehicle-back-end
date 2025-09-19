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
        Schema::create('manufacturing_order_process_check_lists', function (Blueprint $table) {
            $table->id();

            $table->integer('manufacturing_order_id')->nullable();
            $table->integer('manufacturing_order_station_id');
            $table->integer('manufacturing_order_process_id');

            $table->integer('manufacturing_order_process_check_list_status_id');
            $table->string('check_items')->nullable();
            $table->longText('remarks')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('manufacturing_order_process_check_lists');
    }
};
