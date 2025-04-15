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
        Schema::create('user_settings', function (Blueprint $table) {
            $table->id();
            $table->integer('user_id')->nullable();
            $table->boolean('is_dark')->nullable();
            $table->string('theme_header')->nullable();
            $table->string('theme_header_text')->nullable();
            $table->string('theme_background')->nullable();
            $table->string('theme_button')->nullable();
            $table->string('theme_button_text')->nullable();
            $table->string('theme_menu')->nullable();
            $table->string('theme_menu_text')->nullable();
            $table->string('theme_input')->nullable();
            $table->string('theme_color')->nullable();
            $table->string('theme_background_color')->nullable();
            $table->string('theme_component_header')->nullable();
            $table->string('theme_component_header_text')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_settings');
    }
};
