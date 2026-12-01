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
        Schema::create('settings', function (Blueprint $table) {
            $table->id();

            // General
            $table->string('site_name')->nullable();
            $table->string('site_tagline')->nullable();
            $table->string('site_logo')->nullable();
            $table->string('site_footer_logo')->nullable();
            $table->string('site_favicon')->nullable();
            $table->string('site_url')->nullable();

            // Contact
            $table->string('contact_email')->nullable();
            $table->string('contact_alt_email')->nullable();
            $table->string('contact_phone')->nullable();
            $table->string('contact_alt_phone')->nullable();
            $table->string('whatsapp_number')->nullable();
            $table->string('working_hours')->nullable();
            $table->text('office_address')->nullable();
            $table->text('google_map_url')->nullable();

            // Social Media
            $table->string('facebook_url')->nullable();
            $table->string('instagram_url')->nullable();
            $table->string('linkedin_url')->nullable();
            $table->string('youtube_url')->nullable();
            $table->string('twitter_url')->nullable();

            // Footer
            $table->text('footer_description')->nullable();
            $table->string('footer_copyright')->nullable();
            $table->string('footer_bottom_text')->nullable();

            $table->timestamps();
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};
