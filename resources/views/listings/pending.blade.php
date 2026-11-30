@extends('main')
@section('title', 'Property Listings - Fika Realty')
@section('content')
    <div class="dashboard-layout-grid">

        <!-- Main Table Area -->
        <div class="main-content-column">
            <h2>Pending Listings</h2>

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

                                        @if ($listing->isPending() || auth()->user()->isAdmin())
                                            <a href="{{ route('listings.reject_pending', $listing) }}" class="action-btn"
                                                title="pending" onsubmit="return confirm('Reject this listing?');">Reject❌</a>
                                            <a href="{{ route('listings.accept_pending', $listing) }}" class="action-btn"
                                                title="pending" onsubmit="return confirm('Publish this listing?');">Publish✔️</a>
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

    </div>
@endsection