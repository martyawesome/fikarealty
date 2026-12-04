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
                        <form action="#" method="GET" class="row g-3 align-items-center">

                            <!-- Location Input -->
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
                                <button type="submit" class="btn btn-dark-custom text-white w-100 py-2 rounded-3">
                                    Search
                                </button>
                            </div>

                        </form>
                    </div>
                </div>
            </div>
        </div>
        <div class="container py-4">
            <div class="row g-4">
                @foreach($listings as $listing)
                    <div class="col-12 col-md-6 col-lg-4">
                        <article class="fika-card h-100">

                            <!-- Top Image Area -->
                            <div class="fika-card-media">
                                <a href="{{ $listing['url'] ?? '#' }}" class="d-block w-100 h-100 position-relative">
                                    <img src="{{ $listing->getFirstMedia('gallery') ? $listing->getFirstMediaUrl('gallery'): asset('img/listing-placeholder.avif') }}"
                                        alt="Listing image" class="fika-card-img" loading="lazy">

                                    <!-- Badge Pill (Sponsored / VIP Listing / Premium) -->
                                    @if(!empty($listing['badge']))
                                        <span class="fika-badge">
                                            {{ $listing['badge'] }}
                                        </span>
                                    @endif
                                </a>
                            </div>

                            <!-- Card Body -->
                            <div class="fika-card-body">
                                <!-- Title & Address -->
                                <h3 class="fika-card-title">
                                    <a href="{{ $listing['url'] ?? '#' }}" class="text-decoration-none">
                                        {{ $listing['title'] ?? 'Modern Villa with Pool' }}
                                    </a>
                                </h3>

                                <p class="fika-card-address text-truncate" title="{{ $listing['address'] ?? '' }}">
                                   {{ $listing['subd_village'] }} Brgy. {{ $listing['barangay'] }}, {{ $listing['city'] }}, {{ $listing['province'] }}
                                </p>

                                <!-- Price -->
                                <div class="fika-card-price">
                                    ₱{{ number_format($listing['price'] , 2) }}
                                </div>

                                <!-- Amenities Bar (Beds, Baths, Area, Garage) -->
                                <div class="fika-card-specs">
                                    @if(isset($listing['bedrooms']))
                                        <div class="fika-spec-item" title="Bedrooms">
                                            <i class="bi bi-door-closed fika-spec-icon"></i>
                                            <span>{{ $listing['bedrooms'] }}</span>
                                        </div>
                                    @endif

                                    @if(isset($listing['bathrooms']))
                                        <div class="fika-spec-item" title="Bathrooms">
                                            <i class="bi bi-pip fika-spec-icon"></i>
                                            <span>{{ $listing['baths'] }}</span>
                                        </div>
                                    @endif

                                    @if(isset($listing['lot_area']))
                                        <div class="fika-spec-item" title="Lot Area">
                                            <i class="bi bi-bounding-box-circles fika-spec-icon"></i>
                                            <span>{{ $listing['lot_area'] }} sqm</span>
                                        </div>
                                    @endif

                                    @if(isset($listing['floor_area']))
                                        <div class="fika-spec-item" title="Floor Area">
                                            <i class="bi bi-bounding-box-circles fika-spec-icon"></i>
                                            <span>{{ $listing['floor_area'] }} sqm</span>
                                        </div>
                                    @endif

                                    @if(isset($listing['parking']))
                                        <div class="fika-spec-item" title="Parking">
                                            <i class="bi bi-car-front fika-spec-icon"></i>
                                            <span>{{ $listing['parking'] }}</span>
                                        </div>
                                    @endif
                                </div>
                            </div>

                        </article>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection