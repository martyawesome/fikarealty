<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fika</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="{{ asset('css/forms.css') }}">
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    <link rel="icon" href="{{ asset('favicon.ico') }}">
</head>

<body>
    <div class="dashboard-layout">
        <!-- Sidebar -->
        <aside class="dashboard-sidebar">
            <div>
                <!-- Inside your sidebar -->
                <div class="sidebar-logo">
                    <img src="{{ asset('img/fika-logo.png') }}" alt="Company Logo"
                        style="max-height: 100px; width: auto;">
                </div>
                <ul class="nav-links">
                    <!--<li><a href="{{ route('dashboard') }}"
                            class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">Dashboard</a></li>-->
                    <!--<li><a href="#" class="nav-link">Messages<span class="nav-badge">3</span></a></li>-->

                    <div class="nav-group">
                        <li class="nav-item-group">
                            <!-- Section Header -->
                            <div class="nav-parent {{ request()->routeIs('listings.*') ? 'active' : '' }}">
                                <span class="icon">📋</span>
                                <span>Listings</span>
                            </div>

                            <!-- Nested Links -->
                            <ul class="nav-sub-list">
                                <li>
                                    <a href="{{ route('listings.all') }}"
                                        class="nav-link {{ request()->routeIs('listings.all') ? 'active' : '' }}">Inventory</a>
                                </li>
                                <li>
                                    <a href="{{ route('listings.show_add') }}"
                                        class="nav-link {{ request()->routeIs('listings.show_add') ? 'active' : '' }}">Create
                                        New</a>
                                </li>
                                @if (auth()->user()->isAdmin())
                                    <li>
                                        <a href="{{ route('listings.show_pending') }}"
                                            class="nav-link {{ request()->routeIs('listings.show_pending') ? 'active' : '' }}">Pending
                                            Listings</a>
                                    </li>
                                @endif
                                <!--<li>
                                    <a href="{{ route('listings.show_my_listings') }}"
                                        class="nav-link {{ request()->routeIs('listings.show_my_listings') ? 'active' : '' }}">My Listings</a>
                                </li>-->

                            </ul>
                        </li>
                        <li class="nav-item-group" style="margin-top: 25px;">
                            <!-- Section Header -->
                            <div class="nav-parent {{ request()->routeIs('users.*') ? 'active' : '' }}">
                                <span class="icon">👤‍💼</span>
                                <span>Users</span>
                            </div>

                            <!-- Nested Links -->
                            <ul class="nav-sub-list">
                                <li>
                                    <a href="{{ route('users.all') }}"
                                        class="nav-link {{ request()->routeIs('users.all') ? 'active' : '' }}">Everyone</a>
                                </li>
                                @if (auth()->user()->isAdmin())
                                    <li>
                                        <a href="{{ route('users.showAdd') }}"
                                            class="nav-link {{ request()->routeIs('users.showAdd') ? 'active' : '' }}">Add
                                            New</a>
                                    </li>
                                @endif
                            </ul>
                        </li>
                    </div>
                </ul>
            </div>

            <!-- Log Out -->
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-yellow-outline">Logout</button>
            </form>
        </aside>

        <!-- Main Content -->
        <main class="dashboard-main">
            <!-- Header -->
            <header class="dashboard-header">
                <div class="user-profile">
                    <div>
                        @if (auth()->user()->profile_photo)
                            <img src="{{ asset('storage/' . auth()->user()->profile_photo) }}" alt="User Photo"
                                class="property-thumbnail user-thumbnail">
                        @else
                            <img src="{{ asset('img/user_placeholder.jpg') }}" alt="User Photo"
                                class="property-thumbnail user-thumbnail">
                        @endif
                    </div>
                    <div>
                        <h2 class="user-name">{{ auth()->user()->nickname }} </h2>
                        <p class="user-sub">{{ auth()->user()->email }}</p>
                    </div>
                </div>

                <!--<div class="search-bar">
                    <input type="text" placeholder="Search...">
                </div>-->
            </header>

            <!-- Grid Content -->
            <div class="dashboard-grid">
                @yield('content')
            </div>
        </main>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
        crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
        crossorigin="anonymous"></script>
</body>

</html>