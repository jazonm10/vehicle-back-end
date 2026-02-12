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
        Schema::create('manufacturing_order_process_logs', function (Blueprint $table) {
            $table->id();
            $table->integer('manufacturing_order_process_id');
            $table->integer('manufacturing_order_process_status_id');
            $table->integer('manufacturing_order_process_type_id');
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
        Schema::dropIfExists('manufacturing_order_process_logs');
    }
};
