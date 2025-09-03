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
        Schema::create('kit_list_receiveds', function (Blueprint $table) {
            $table->id();
            $table->integer('kit_list_id');
            $table->integer('kit_list_received_status_id');
            $table->timestamp('received_date')->nullable();
            $table->integer('received_by');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kit_list_receiveds');
    }
};
