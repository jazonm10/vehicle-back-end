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
        Schema::create('kit_list_items', function (Blueprint $table) {
            $table->id();
            $table->integer('kit_list_id')->nullable();
            $table->integer('kit_list_item_type_id')->nullable();
            $table->integer('kit_list_item_status_id')->nullable();
            $table->string('mo_id')->nullable();
            $table->string('item_number')->nullable();
            $table->string('group')->nullable();
            $table->string('ipn')->nullable();
            $table->string('description')->nullable();
            $table->string('type')->nullable();
            $table->string('manufacturing')->nullable();
            $table->string('manufacturing_product_code')->nullable();
            $table->string('source_location')->nullable();
            $table->string('stock')->nullable();
            $table->string('unit_quantity')->nullable();
            $table->integer('mo_quantity')->nullable();
            $table->integer('wip_quantity')->nullable();
            $table->integer('pick_quantity')->nullable();
            $table->integer('short_quantity')->nullable();
            
            $table->integer('kit_quatity')->nullable();
            $table->integer('received_quantity')->nullable();
            $table->integer('used_quantity')->nullable();
            $table->integer('reject_quantity')->nullable();

            $table->integer('part_serial')->nullable();

            $table->string('unit')->nullable();
            $table->string('invoice_number')->nullable();
            $table->string('kitted')->nullable();
            $table->string('individual_kitting')->nullable();
            $table->string('track')->nullable();
            $table->string('rack')->nullable();
            $table->string('comment')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kit_list_items');
    }
};
