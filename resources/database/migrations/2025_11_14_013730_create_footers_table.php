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
        Schema::create('footers', function (Blueprint $table) {
            $table->id();
            $table->string('address')->default('BME 2/937A, HEMANT VIHAR SECTOR 4, KANPUR, UP - 208027, INDIA');
            $table->string('email')->default('cavineetdwivedi@gmail.com');
            $table->string('phone')->default('+91-81-7884-8884');
            $table->string('address_icon')->default('bi-geo-alt-fill');
            $table->string('email_icon')->default('bi-envelope-fill');
            $table->string('phone_icon')->default('bi-telephone-fill');

            $table->string('about_title')->default('ABOUT');
            $table->string('account_title')->default('ACCOUNT');
            $table->string('policy_title')->default('POLICY');
            $table->string('support_title')->default('SUPPORT');

            $table->string('facebook_url')->default('#');
            $table->string('instagram_url')->default('#');
            $table->string('twitter_url')->default('#');
            $table->string('linkedin_url')->default('#');
            $table->string('facebook_icon')->default('bi-facebook');
            $table->string('instagram_icon')->default('bi-instagram');
            $table->string('twitter_icon')->default('bi-twitter-x');
            $table->string('linkedin_icon')->default('bi-linkedin');

            $table->string('copyright')->default('© 2025 Zen-X. All rights reserved.');

            $table->json('about_links')->nullable();
            $table->json('account_links')->nullable();
            $table->json('policy_links')->nullable();
            $table->json('support_links')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('footers');
    }
};
