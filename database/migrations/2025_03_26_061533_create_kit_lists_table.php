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
        Schema::create('kit_lists', function (Blueprint $table) {
            $table->id();
            $table->integer('kit_list_type_id')->nullable();
            $table->integer('kit_list_status_id')->nullable();
            $table->string('mo_id')->nullable();
            $table->string('pcn_number')->nullable();
            $table->string('description')->nullable();
            $table->string('location')->nullable();
            $table->string('bom_item')->nullable();
            $table->string('bom_revision_number')->nullable();
            $table->string('order_quantity')->nullable();
            $table->string('order_date')->nullable();
            $table->integer('is_build_america_buy_america')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kit_lists');
    }
};
