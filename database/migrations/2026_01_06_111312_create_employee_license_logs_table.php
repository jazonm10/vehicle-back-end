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
        Schema::create('employee_license_logs', function (Blueprint $table) {
            $table->id();
            $table->integer('employee_license_id');
            $table->integer('employee_license_status_id')->nullable();
            $table->timestamp('approved_date')->nullable();
            $table->timestamp('renew_date')->nullable();
            $table->timestamp('expiry_date')->nullable();
            $table->longtext('remarks')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employee_license_logs');
    }
};
