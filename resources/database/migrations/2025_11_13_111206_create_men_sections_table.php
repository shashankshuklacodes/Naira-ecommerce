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
        Schema::create('men_sections', function (Blueprint $table) {
            $table->id();
            $table->string('banner_image')->nullable();
            $table->string('banner_title')->default('Explore Men’s Collection');
            $table->string('banner_subtitle')->default('Fresh looks, modern vibes');
            $table->string('banner_button_text')->default('Shop Now');
            $table->string('banner_button_url')->default('#');
            $table->string('section_title')->default('Cool Coded Collection');
            $table->enum('active_tab', ['Men', 'Women'])->default('Men');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('men_sections');
    }
};
