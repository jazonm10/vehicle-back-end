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
        Schema::create('kit_list_received_items', function (Blueprint $table) {
            $table->id();
            $table->integer('kit_list_received_id');
            $table->integer('kit_list_item_id');
            $table->integer('kit_list_received_item_status_id');
            $table->integer('actual_quantity');
            $table->integer('short_quantity');
            $table->integer('received_quantity');
            $table->integer('used_quantity');
            $table->longtext('comment')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kit_list_received_items');
    }
};
