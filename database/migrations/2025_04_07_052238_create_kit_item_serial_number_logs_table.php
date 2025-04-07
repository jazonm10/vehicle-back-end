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
        Schema::create('kit_item_serial_number_logs', function (Blueprint $table) {
            $table->id();
            $table->integer('kit_list_item_serial_number_id');
            $table->integer('kit_list_item_serial_number_status_id');
            $table->longtext('remarks')->nullable();
            $table->json('job');
            $table->integer('manage_user');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kit_item_serial_number_logs');
    }
};
