<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fika Realty</title>

    <!-- Bootstrap 5 CSS & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <!-- Custom Stylesheet -->
    <link rel="stylesheet" href="{{ asset('css/website/landing_page.css') }}">
</head>

<body>

    <!-- Header Navigation -->
    <nav class="navbar navbar-expand-lg bg-white sticky-top py-3">
        <div class="container">
            <!-- Brand Logo -->
            <a class="navbar-brand fw-bold text-dark d-flex align-items-center gap-2" href="#">
                <img src="{{ asset('img/fika-logo.png') }}" alt="Logo Photo" class="property-thumbnail">
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarContent">
                <!-- Center Links -->
                <ul class="navbar-nav mx-auto mb-2 mb-lg-0 gap-lg-4 fs-6">
                    <li class="nav-item">
                        <a class="nav-link text-dark fw-medium active" href="#">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-muted fw-medium" href="#">Listings</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-muted fw-medium" href="#">Agents</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-muted fw-medium" href="#">Contact Us</a>
                    </li>
                </ul>

                <!-- Right Actions -->
                <div class="d-flex align-items-center gap-3">
                    <button class="btn btn-link text-dark p-0 me-2" type="button" aria-label="Account">
                        <i class="bi bi-person fs-4"></i>
                    </button>
                    <a href="#" class="btn btn-dark-custom text-white px-4 py-2 rounded-3">Sign up</a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section position-relative overflow-hidden">
        <div class="container">
            <div class="row align-items-center min-vh-75 py-5">

                <!-- Left Column: Copy & CTA -->
                <div class="col-lg-5 mb-5 mb-lg-0 z-2">
                    <h1 class="display-3 fw-bold hero-title text-dark mb-4">
                        Let's FIKA <br> Property for You
                    </h1>
                    <p class="text-muted fs-5 mb-4 hero-description">
                        Explore handpicked properties built for your next big step.
                    </p>
                    <a href="#" class="btn btn-dark-custom text-white px-4 py-2 rounded-3 fs-6">
                        See All Listings
                    </a>
                </div>

                <!-- Right Column: Hero House Render -->
                <div class="col-lg-7 text-center position-relative z-1">
                    <div class="hero-image-wrapper">
                        <!-- Replace with your clean transparent background house render -->
                        <img src="{{ asset('img/landing_house.jfif') }}" alt="Modern Dream Home"
                            class="img-fluid hero-img">
                    </div>
                </div>

            </div>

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
                                <form action="{{ route('listings.publish', $listing) }}" method="POST">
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

        </div>
    </section>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>