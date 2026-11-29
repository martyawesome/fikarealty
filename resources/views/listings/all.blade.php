@extends('main')
@section('title', 'Property Listings - Fika Realty')
@section('content')
    <div class="dashboard-layout-grid">

        <!-- Main Table Area -->
        <div class="main-content-column">
            <h2>All Listings</h2>

            <!-- Display Validation Errors if any -->
            @if ($errors->any())
                <div class="alert-error">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if (session('success'))
                <div class="mb-4 p-4 text-sm text-green-700 btn-yellow-outline rounded-lg shadow-sm" role="alert">
                    <span class="font-medium">Success!</span> {{ session('success') }}
                </div>
            @endif

            <!-- Rest of your listings view -->

            <!-- Search & Filter Card -->
            <div class="card p-4 mb-4 shadow-sm">
                <form action="{{ route('listings.index') }}" method="GET">
                    <div class="row g-3">

                        <!-- Keyword Search -->
                        <div class="col-md-4">
                            <label for="search" class="form-label">Keyword Search</label>
                            <input type="text" id="search" name="search" value="{{ request('search') }}"
                                class="form-control" placeholder="Title, location, city, village...">
                        </div>

                        <!-- Property Type Dropdown -->
                        <div class="col-md-4">
                            <label for="property_type" class="form-label">Property Type</label>
                            <select id="property_type" name="property_type" class="form-select">
                                <option value="">All Property Types</option>
                                @foreach(\App\Enums\PropertyType::cases() as $type)
                                    <option value="{{ $type->value }}" {{ request('property_type') === $type->value ? 'selected' : '' }}>
                                        {{ ucwords(str_replace('_', ' ', $type->value)) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Price Range -->
                        <div class="col-md-2">
                            <label for="min_price" class="form-label">Min Price (₱)</label>
                            <input type="number" id="min_price" name="min_price" value="{{ request('min_price') }}"
                                class="form-control" placeholder="Min" step="1000">
                        </div>
                        <div class="col-md-2">
                            <label for="max_price" class="form-label">Max Price (₱)</label>
                            <input type="number" id="max_price" name="max_price" value="{{ request('max_price') }}"
                                class="form-control" placeholder="Max" step="1000">
                        </div>

                        <!-- Lot Area Range -->
                        <div class="col-md-3">
                            <label for="min_lot_area" class="form-label">Min Lot Area (sqm)</label>
                            <input type="number" step="0.01" id="min_lot_area" name="min_lot_area"
                                value="{{ request('min_lot_area') }}" class="form-control" placeholder="Min sqm">
                        </div>
                        <div class="col-md-3">
                            <label for="max_lot_area" class="form-label">Max Lot Area (sqm)</label>
                            <input type="number" step="0.01" id="max_lot_area" name="max_lot_area"
                                value="{{ request('max_lot_area') }}" class="form-control" placeholder="Max sqm">
                        </div>

                        <!-- Floor Area Range -->
                        <div class="col-md-3">
                            <label for="min_floor_area" class="form-label">Min Floor Area (sqm)</label>
                            <input type="number" step="0.01" id="min_floor_area" name="min_floor_area"
                                value="{{ request('min_floor_area') }}" class="form-control" placeholder="Min sqm">
                        </div>
                        <div class="col-md-3">
                            <label for="max_floor_area" class="form-label">Max Floor Area (sqm)</label>
                            <input type="number" step="0.01" id="max_floor_area" name="max_floor_area"
                                value="{{ request('max_floor_area') }}" class="form-control" placeholder="Max sqm">
                        </div>

                        <!-- Action Buttons -->
                        <div class="col-12 d-flex justify-content-end gap-2 mt-3">
                            <a href="{{ route('listings.index') }}" class="btn btn-yellow-outline">Reset Filters</a>
                            <button type="submit" class="btn btn-yellow-outline">Apply Filters</button>
                        </div>

                    </div>
                </form>
            </div>

            <!-- Listings Data Table Card -->
            <div class="card table-card">
                <div class="table-responsive">
                    <table class="custom-table">
                        <thead>
                            <tr>
                                <th>IMAGE</th>
                                <th>TITLE</th>
                                <th>PROVINCE</th>
                                <th>CITY/ MUNICIPALITY</th>
                                <th>SUBDIVISION/ VILLAGE</th>
                                <th>PRICE</th>
                                <th>PROPERTY STATUS</th>
                                <th>PROPERTY TYPE</th>
                                <th>LISTING TYPE</th>
                                <th>LISTING STATUS</th>
                                <th>ACTIONS</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($listings as $listing)
                                <tr>
                                    <td>
                                        @if($listing->getFirstMedia('gallery'))
                                            <img src="{{ $listing->getFirstMediaUrl('gallery')}}" alt="Property Photo"
                                                class="property-thumbnail">
                                        @else
                                            <div class="no-thumbnail">No Image</div>
                                        @endif
                                    </td>
                                    <td>{{ $listing->title }}</td>
                                    <td>{{ $listing->province }}</td>
                                    <td>{{ $listing->city }}</td>
                                    <td>{{ $listing->subd_village }}</td>
                                    <td>₱{{ number_format($listing->price, 2) }}</td>
                                    <td>
                                        @php
                                            $statusValue = is_object($listing->property_status) ? $listing->property_status->value : $listing->property_status;
                                            $badgeClass = match ($statusValue) {
                                                \App\Enums\PropertyStatus::Available->value => 'badge-green',
                                                \App\Enums\PropertyStatus::Sold->value => 'badge-brown',
                                                \App\Enums\PropertyStatus::Reserved->value => 'badge-brown',
                                                default => 'badge-gray'
                                            };
                                        @endphp
                                        <span class="badge {{ $badgeClass }}">{{ $statusValue }}</span>
                                    </td>
                                    <td>{{ $listing->property_type }}</td>
                                    <td>{{ $listing->listing_type }}</td>
                                    <td>
                                        @php
                                            $statusValue = is_object($listing->listing_status) ? $listing->listing_status->value : $listing->listing_status;
                                            $badgeClass = match ($statusValue) {
                                                \App\Enums\ListingStatus::Published->value => 'badge-green',
                                                \App\Enums\ListingStatus::Pending->value => 'badge-brown',
                                                \App\Enums\ListingStatus::Rejected->value => 'badge-brown',
                                                default => 'badge-gray'
                                            };
                                        @endphp
                                        <span class="badge {{ $badgeClass }}">{{ $statusValue }}</span>
                                    </td>
                                    <td class="actions-column">
                                        <a href="{{ route('listings.view', $listing) }}" class="action-btn" title="View">View
                                            👁️</a>
                                        @if (!$listing->isPending() || auth()->user()->isAdmin())
                                            <a href="{{ route('listings.edit', $listing) }}" class="action-btn" title="Edit">Edit
                                                ✏️</a>
                                        @endif
                                        @if (auth()->user()->isAdmin())
                                            <form action="{{ route('listings.delete', $listing) }}" method="POST"
                                                style="display:inline;" onsubmit="return confirm('Delete this listing?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="action-btn delete-btn" title="Delete">Delete
                                                    🗑️</button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="empty-state">No property listings found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination Links -->
                <div class="pagination-wrapper">
                    {{ $listings->links() }}
                </div>
            </div>

        </div>

        <!-- Right-hand Action Card (New Listing Banner) -->
        <aside class="side-action-column">
            <div class="dark-promo-card">
                <h2>New Listing</h2>
                <a href="{{ route('listings.showAdd') }}" class="btn-yellow-outline">ADD NEW LISTING</a>
            </div>
        </aside>

    </div>
@endsection