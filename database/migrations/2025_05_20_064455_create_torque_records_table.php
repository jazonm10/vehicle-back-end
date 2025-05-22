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
        Schema::create('torque_records', function (Blueprint $table) {
            $table->id();
            $table->integer('torque_id')->nullable();
            $table->string('torque_name')->nullable();
            $table->decimal('min', 4, 2)->nullable();
            $table->decimal('max', 4, 2)->nullable();
            $table->longtext('remarks')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('torque_records');
    }
};
