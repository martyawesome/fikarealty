<?php

namespace Database\Factories;

use App\Enums\ListingStatus;
use App\Enums\ListingType;
use App\Enums\PropertyStatus;
use App\Enums\PropertyType;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
use Faker\Factory as FakerFactory;

class ListingFactory extends Factory
{
    public function definition(): array
    {
        $title = fake()->randomElement(['Modern Condo', 'Subdivision House', 'Luxury Villa', 'Townhouse']) . ' in ' . fake()->city();
        $phFaker = FakerFactory::create('en_PH');

        return [
            'title' => $title,
            'slug' => Str::slug($title),
            'price' => fake()->numberBetween(2500000, 15000000), // Random price range
            'property_status' => PropertyStatus::Available,
            'listing_status' => ListingStatus::Published,
            'listing_type' => ListingType::ForSale,
            'property_type' => fake()->randomElement([PropertyType::HouseAndLot, PropertyType::ResidentialLot, PropertyType::Townhouse]),
            'description' => fake()->paragraph(),
            'user_id' => 1,
            'province' => $phFaker->province(),       // Generates a PH province
            'city' => $phFaker->municipality(),       // Generates a PH municipality
            'barangay' => $phFaker->barangay(),
        ];
    }
}