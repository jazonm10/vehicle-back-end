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
        Schema::create('vehicles', function (Blueprint $table) {
            $table->id();
            $table->string('registration_number')->nullable();
            $table->string('make')->nullable();
            $table->string('model')->nullable();
            $table->integer('year')->nullable();
            $table->timestamp('date_purchased')->nullable();
            $table->decimal('purchase_price', 10, 2)->nullable();
            $table->decimal('auction_transport_fee', 10, 2)->nullable();
            $table->decimal('advert_price', 10, 2)->nullable();
            $table->decimal('sold_price', 10, 2)->nullable();
            $table->timestamp('date_sold')->nullable();
            $table->decimal('cap_value', 10, 2)->nullable();
            $table->integer('mileage')->nullable();
            $table->timestamp('mot_expiry')->nullable();
            $table->longtext('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vehicles');
    }
};
