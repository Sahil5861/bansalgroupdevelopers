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
        Schema::create('properties', function (Blueprint $table) {
            $table->id();

            $table->foreignId('property_type_id')
                ->constrained('property_types')
                ->restrictOnDelete();

            $table->string('property_code')->unique();
            $table->string('title');
            $table->string('slug')->unique();

            $table->text('description')->nullable();
            $table->string('feature_image')->nullable();

            // Listing details
            $table->string('listing_type')->default('sale');
            // sale, rent, sale_and_rent

            $table->string('ownership_type')->nullable();
            // freehold, leasehold

            // Property size
            $table->decimal('area_size', 12, 2)->nullable();
            $table->string('area_unit')->default('sq_ft');

            $table->foreignId('city_id')
                ->constrained('cities')
                ->restrictOnDelete();

            $table->string('location')->nullable();
            // sq_ft, sq_yd, sq_m, acre, hectare

            // Price
            $table->decimal('price', 15, 2)->nullable();
            $table->string('price_unit')->default('INR');

            $table->boolean('negotiable')->default(false);

            // Property status
            $table->string('possession_status')->nullable();
            // ready_to_move, under_construction

            $table->string('availability_status')->default('available');
            // available, reserved, sold, rented

            $table->boolean('featured')->default(false);
            $table->boolean('status')->default(true);

            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('properties');
    }
};
