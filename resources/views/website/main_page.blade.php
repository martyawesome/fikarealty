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
    <link rel="stylesheet" href="{{ asset('css/website/listings_page.css') }}">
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
                        <a class="nav-link text-dark fw-medium {{ request()->routeIs('website.show_landing_page') ? 'active' : '' }}" href="{{ route('website.show_landing_page') }}">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-muted fw-medium  {{ request()->routeIs('website.show_listings_page') ? 'active' : '' }}"
                            href="{{ route('website.show_listings_page') }}">Listings</a>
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
            @yield('content')
        </div>
    </section>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>