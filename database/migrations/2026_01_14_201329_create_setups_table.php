<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('setups', function (Blueprint $table) {
            $table->id();
            
            // Brand Identity
            $table->string('brand_name');
            $table->string('tagline')->nullable();
            $table->text('short_description')->nullable();
            $table->string('logo')->nullable();
            $table->string('favicon')->nullable();
            $table->string('primary_color', 7)->default('#4f46e5');
            $table->string('secondary_color', 7)->default('#10b981');
            
            // Contact Information
            $table->string('email');
            $table->string('phone', 20);
            $table->string('alternate_phone', 20)->nullable();
            $table->string('whatsapp', 20)->nullable();
            
            // Address
            $table->string('address', 500)->nullable();
            $table->string('city', 100)->nullable();
            $table->string('state', 100)->nullable();
            $table->string('zip_code', 20)->nullable();
            $table->string('country', 100)->nullable();
            
            // Social Media
            $table->string('facebook')->nullable();
            $table->string('twitter')->nullable();
            $table->string('instagram')->nullable();
            $table->string('linkedin')->nullable();
            $table->string('youtube')->nullable();
            
            // Business Hours
            $table->text('business_hours')->nullable();
            
            // SEO & Legal
            $table->string('meta_description', 160)->nullable();
            $table->string('meta_keywords')->nullable();
            $table->string('copyright')->nullable();
            
            // Additional Settings
            $table->boolean('enable_notifications')->default(true);
            $table->boolean('enable_newsletter')->default(true);
            $table->boolean('maintenance_mode')->default(false);
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('setups');
    }
};
