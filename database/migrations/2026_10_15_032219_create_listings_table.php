<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('listings', function (Blueprint $table) {
            $table->id();

            // --- Core Details ---
            $table->string('title'); // e.g., "Modern Townhouse in Antipolo"
            $table->string('slug')->unique(); // For clean web URLs and mobile deep links
            $table->text('description')->nullable();
            $table->decimal('price', 14, 2)->nullable(); // Supports high-value property amounts

            // --- Classification ---
            $table->string('property_type'); // e.g., Townhouse, Condominium, Lot, House & Lot
            $table->string('listing_type');  // For Sale vs. For Rent
            $table->string('listing_status')->default('Pending'); // Available, Reserved, Sold, Under Contract
            $table->string('property_status')->default('Available');

            // --- Property Specifications ---
            $table->unsignedInteger('bedrooms')->nullable();
            $table->unsignedInteger('bathrooms')->nullable();
            $table->unsignedInteger('parking')->nullable();
            $table->decimal('floor_area', 10, 2)->nullable(); // in sqm
            $table->decimal('lot_area', 10, 2)->nullable();   // in sqm

            // --- Location & Mobile Map Data ---
            $table->string('location')->nullable();
            ; // General address text
            $table->string('subd_village')->nullable();
            $table->string('barangay')->nullable();
            $table->string('city')->nullable();; // e.g., Marikina, Antipolo, QC
            $table->string('province')->nullable();
            $table->decimal('latitude', 10, 8)->nullable();   // Essential for mobile Google Maps integration
            $table->decimal('longitude', 11, 8)->nullable();  // Essential for mobile Google Maps integration

            // --- Media & Assets ---
            $table->string('main_image')->nullable();
            $table->string('virtual_tour_url')->nullable(); // Video tour link (TikTok/YouTube/Matterport)

            // --- Team & Tracking (Great for agent management) ---
            $table->foreignId('user_id')->constrained()->cascadeOnDelete(); // The agent/broker who posted it
            $table->boolean('is_featured')->default(false); // For pinning properties on the dashboard or mobile banner

            // --- If listing if For Lease --- //
            $table->decimal('monthly_rent', 10, 2)->nullable();
            $table->integer('security_deposit')->nullable();
            $table->integer('advanced_rent')->nullable();
            $table->integer('min_lease_term_months')->nullable(); // e.g., 12 months minimum

            $table->timestamps();
            $table->softDeletes(); // Allows restoring accidentally deleted listings, crucial for mobile sync safety
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('listings');
    }
};