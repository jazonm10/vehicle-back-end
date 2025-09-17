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
        Schema::create('employee_licenses', function (Blueprint $table) {
            $table->id();
            $table->integer('employee_id');
            $table->integer('license_id')->nullable();
            $table->string('license_type')->nullable();
            $table->string('license_code')->nullable();
            $table->integer('license_count')->nullable();
            $table->integer('license_no')->nullable();
            $table->boolean('approved')->nullable();
            $table->timestamp('approve_date')->nullable();
            $table->boolean('is_active')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employee_licenses');
    }
};
