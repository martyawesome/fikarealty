@extends('website/main_page')
@section('title', 'Fika Realty')
@section('content')

    <!-- Hero Section -->
    <section class="hero-section position-relative overflow-hidden">
        <div class="container">

            <!-- Floating Search Filter Bar -->
            <div class="row">
                <div class="col-12">
                    <div class="search-filter-card p-3 p-md-4 rounded-4 shadow-sm mb-5">
                        <form action="{{ route('website.show_listings_page') }}" method="GET"
                            class="row g-3 align-items-center" <-- Location Input -->
                            <div class="col-12 col-md-3">
                                <div class="filter-input-group d-flex align-items-center bg-white px-3 py-2 rounded-3">
                                    <input type="text" name="location" class="form-control border-0 shadow-none ps-0"
                                        placeholder="Location">
                                    <i class="bi bi-geo-alt text-muted fs-5"></i>
                                </div>
                            </div>

                            <!-- Property Type Dropdown -->
                            <div class="col-12 col-md-3">
                                <div class="filter-input-group d-flex align-items-center bg-white px-3 py-3 rounded-3">
                                    <select name="type"
                                        class="form-select custom-select border-0 shadow-none ps-0 text-muted">
                                        <option value="" selected disabled>Type</option>
                                        @foreach(\App\Enums\PropertyType::cases() as $type)
                                            <option value="{{ $type->value }}" {{ old('property_type') === $type->value ? 'selected' : '' }}>
                                                {{ ucwords(str_replace('_', ' ', $type->value)) }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <i class="bi bi-house text-muted fs-5"></i>
                                </div>
                            </div>

                            <!-- Price Range Dropdown -->
                            <div class="col-12 col-md-2">
                                <div class="filter-input-group d-flex align-items-center bg-white px-3 py-2 rounded-3">
                                    <input type="number" name="min_range" class="form-control border-0 shadow-none ps-0"
                                        placeholder="Min Price Range">
                                    <span class="fw text-dark fs-5 ms-2">₱</span>
                                </div>
                            </div>
                            <div class="col-12 col-md-2">
                                <div class="filter-input-group d-flex align-items-center bg-white px-3 py-2 rounded-3">
                                    <input type="number" name="max_range" class="form-control border-0 shadow-none ps-0"
                                        placeholder="Max Price Range">
                                    <span class="fw text-dark fs-5 ms-2">₱</span>
                                </div>
                            </div>

                            <!-- Search Submit Button -->
                            <div class="col-12 col-md-2">
                                <form action="{{ route('website.show_listings_page') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-dark-custom text-white w-100 py-2 rounded-3">
                                        Search
                                    </button>
                                </form>
                            </div>

                        </form>
                    </div>
                </div>
            </div>
            <div class="row align-items-center min-vh-75 py-5">

                <!-- Left Column: Copy & CTA -->
                <div class="col-lg-5 mb-5 mb-lg-0 z-2">
                    <h1 class="display-3 fw-bold hero-title text-dark mb-4">
                        Let's FIKA <br> Property for You
                    </h1>
                    <p class="text-muted fs-5 mb-4 hero-description">
                        Explore handpicked properties built for your next big step.
                    </p>
                    <a href="{{ route('website.show_listings_page') }}" class="btn btn-dark-custom text-white px-4 py-2 rounded-3 fs-6">
                        See All Listings
                    </a>
                </div>

                <!-- Right Column: Hero House Render -->
                <div class="col-lg-7 text-center position-relative z-1">
                    <div class="hero-image-wrapper">
                        <!-- Replace with your clean transparent background house render -->
                        <img src="{{ asset('img/landing_house.jfif') }}" alt="Modern Dream Home" class="img-fluid hero-img">
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection