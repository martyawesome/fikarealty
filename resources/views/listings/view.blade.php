@extends('main') {{-- Extend your main layout or change to your layout setup --}}

<link rel="stylesheet" href="{{ asset('css/carousell.css') }}">
<link rel="stylesheet" href="{{ asset('css/view_listing.css') }}">
<script src="{{ asset('js/carousell.js') }}" defer></script>
<script src="{{ asset('js/listing-computation.js') }}" defer></script>


@section('content')
    <div class="listing-container">
        {{-- Back Link --}}
        <a href="{{ route('listings.all') }}" class="back-link">
            ← Back to Listings
        </a>

        {{-- Header --}}
        <div class="listing-header">
            <div class="listing-title-group">
                @if($listing->status)
                    <span class="badge-yellow">{{ $listing->status }}</span>
                @endif
                <h1>{{ $listing->title }}</h1>

                <div class="price-tag">
                    <span style="color: black;">₱</span>{{ number_format($listing->price, 0) }}
                </div>
            </div>
        </div>

        {{-- Gallery Grid --}}
        <div class="gallery-grid">
            {{-- Main Cover Photo --}}
            @if($listing->getFirstMedia('gallery'))
                {{-- <img src="{{ asset('storage/' . $listing->main_image) }}" alt="Property Cover Photo" class="main-image">
                --}}
                <img src="{{ $listing->getFirstMedia('gallery')->getUrl() }}" alt="Property Cover Photo" class="main-image">

            @else
                <div class="no-thumbnail">No Cover Image</div>
            @endif
        </div>

        <section class="gallery-carousel-section">
            <div class="carousel-header">
                <h2 class="carousel-title">Gallery</h2>
                <p class="carousel-subtitle">Explore the property's photos</p>
            </div>

            @if($listing->getMedia('gallery'))
                <div class="coverflow-container" id="coverflow-carousel">
                    <div class="coverflow-stage">
                        @foreach($listing->getMedia('gallery') as $index => $path)
                            <div class="coverflow-item" data-index="{{ $index }}">
                                <div class="card-inner">
                                    <img src="{{ $path->getUrl() }}" alt="Listing Image {{ $index + 1 }}">
                                    <div class="card-reflection"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    {{-- Playback & Navigation Controls --}}
                    <div class="carousel-controls">
                        <button type="button" class="ctrl-btn" id="prevBtn" aria-label="Previous">
                            <svg width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                                <path fill-rule="evenodd"
                                    d="M11.354 1.646a.5.5 0 0 1 0 .708L5.707 8l5.647 5.646a.5.5 0 0 1-.708.708l-6-6a.5.5 0 0 1 0-.708l6-6a.5.5 0 0 1 .708 0z" />
                            </svg>
                        </button>

                        <button type="button" class="ctrl-btn" id="playPauseBtn" aria-label="Pause/Play">
                            <svg id="pauseIcon" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                                <path
                                    d="M5.5 3.5A1.5 1.5 0 0 1 7 5v6a1.5 1.5 0 0 1-3 0V5a1.5 1.5 0 0 1 1.5-1.5zm5 0A1.5 1.5 0 0 1 12 5v6a1.5 1.5 0 0 1-3 0V5a1.5 1.5 0 0 1 1.5-1.5z" />
                            </svg>
                            <svg id="playIcon" class="hidden" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                                <path
                                    d="M10.804 8 5 4.633v6.734L10.804 8zm.792-.696a.802.802 0 0 1 0 1.392l-6.363 3.692C4.713 12.69 4 12.345 4 11.692V4.308c0-.653.713-.998 1.233-.696l6.363 3.692z" />
                            </svg>
                        </button>

                        <button type="button" class="ctrl-btn" id="nextBtn" aria-label="Next">
                            <svg width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                                <path fill-rule="evenodd"
                                    d="M4.646 1.646a.5.5 0 0 1 .708 0l6 6a.5.5 0 0 1 0 .708l-6 6a.5.5 0 0 1-.708-.708L10.293 8 4.646 2.354a.5.5 0 0 1 0-.708z" />
                            </svg>
                        </button>
                    </div>

                    {{-- Dynamic Dots --}}
                    <div class="carousel-dots" id="dotsContainer"></div>
                </div>
            @else
                <p class="text-center text-gray-400 py-10">No images available for this listing.</p>
            @endif
        </section>

        {{-- Listing Body Section --}}
        <div class="listing-body">
            {{-- Main Content --}}
            <div>
                {{-- Specs Summary Bar --}}
                <h2 class="section-title">🏡 Core Details</h2>

                <div class="specs-grid">
                    @if($listing->status)
                        <div class="spec-item">
                            <div class="spec-label">Status</div>
                            <div class="spec-value">{{ $listing->status }}</div>
                        </div>
                    @endif
                    @if($listing->listing_type)
                        <div class="spec-item">
                            <div class="spec-label">Listing Type</div>
                            <div class="spec-value">{{ $listing->listing_type }}</div>
                        </div>
                    @endif
                    @if($listing->property_type)
                        <div class="spec-item">
                            <div class="spec-label">Property Type</div>
                            <div class="spec-value">{{ $listing->property_type }}</div>
                        </div>
                    @endif
                    @if($listing->lot_area)
                        <div class="spec-item">
                            <div class="spec-label">Lot Area</div>
                            <div class="spec-value">{{ $listing->lot_area }} sqm</div>
                        </div>
                    @endif

                    @if($listing->floor_area)
                        <div class="spec-item">
                            <div class="spec-label">Floor Area</div>
                            <div class="spec-value">{{ $listing->floor_area }} sqm</div>
                        </div>
                    @endif

                    @if($listing->bedrooms)
                        <div class="spec-item">
                            <div class="spec-label">Bedrooms</div>
                            <div class="spec-value">{{ $listing->bedrooms }}</div>
                        </div>
                    @endif

                    @if($listing->bathrooms)
                        <div class="spec-item">
                            <div class="spec-label">Bathrooms</div>
                            <div class="spec-value">{{ $listing->bathrooms }}</div>
                        </div>
                    @endif

                    @if($listing->parking)
                        <div class="spec-item">
                            <div class="spec-label">Parking</div>
                            <div class="spec-value">{{ $listing->parking }} Slot{{ $listing->parking > 1 ? 's' : '' }}</div>
                        </div>
                    @endif


                </div>

                <h2 class="section-title">📍 Location</h2>
                <div class="specs-grid">
                    @if($listing->location)
                        <div class="spec-item">
                            <div class="spec-label">Location</div>
                            <div class="spec-value">{{ $listing->location }}</div>
                        </div>
                    @endif
                    @if($listing->subd_village)
                        <div class="spec-item">
                            <div class="spec-label">Subdivision/Village</div>
                            <div class="spec-value">{{ $listing->subd_village }}</div>
                        </div>
                    @endif
                    @if($listing->barangay)
                        <div class="spec-item">
                            <div class="spec-label">Barangay</div>
                            <div class="spec-value">Brgy. {{ $listing->barangay }}</div>
                        </div>
                    @endif

                    @if($listing->city)
                        <div class="spec-item">
                            <div class="spec-label">City/Municipality</div>
                            <div class="spec-value">{{ $listing->city }}</div>
                        </div>
                    @endif

                    @if($listing->province)
                        <div class="spec-item">
                            <div class="spec-label">Province</div>
                            <div class="spec-value">{{ $listing->province }}</div>
                        </div>
                    @endif

                </div>

                {{-- Description --}}
                <h2 class="section-title">ℹ️ Property Description</h2>
                <div class="description-text">
                    {{ $listing->description ?? 'No detailed description provided for this listing.' }}
                </div>

                <h2 class="section-title">🤝 Assigned Agents</h2>
                <div class="specs-grid">
                    @if($listing->agents->isEmpty())
                        <div class="spec-item">
                            <div class="spec-label">No Assigned Agents</div>
                            <div class="spec-value">Anyone can sell it</div>
                        </div>
                    @else
                        @foreach ($listing->agents as $agent)
                            <div class="spec-item">
                                <div class="spec-label">{{ $agent->nickname }}</div>
                                <div class="spec-value">{{ $agent->first_name }} {{ $agent->last_name }}</div>
                            </div>
                        @endforeach
                    @endif
                </div>

            </div>

            {{-- Sidebar / Contact Callout --}}
            <div>
                <div class="contact-card">
                    <h3 style="margin-top: 0; margin-bottom: 0.5rem; font-size: 1.1rem;">What do you want to do, my friend?
                    </h3>
                    <p style="color: var(--text-muted); font-size: 0.875rem; margin-bottom: 1.25rem;">
                        If you're reading this, put it in your mind that you will sell this listing. I'm praying for you. I
                        believe in you.
                    </p>

                    <a href="{{ route('listings.showAdd') }}" class="btn-fika-primary">
                        Create a new listing
                    </a>

                    @if (!$listing->isPending() || auth()->user()->isAdmin())
                        <a href="{{ route('listings.showEdit', $listing) }}" class="btn-fika-secondary">
                            Edit this listing
                        </a>
                    @endif

                    @if (auth()->user()->isAdmin())
                        <form action="{{ route('listings.delete', $listing) }}" method="POST" style="display:inline;"
                            onsubmit="return confirm('Delete this listing?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-fika-secondary" title="Delete"
                                style="background-color: red; color: white;">Delete </button>
                        </form>
                    @endif

                    <a href="{{ route('listings.gallery.download', $listing) }}" class="btn-fika-secondary">
                        Download All Images
                    </a>
                </div>
            </div>
        </div>

        @if ($listing->isForSale())
            <div class="card shadow-sm p-4 mb-4" style="margin-top:25px;">
                <h4>Sample Computation Calculator</h4>

                <!-- Calculator Form (No submit button needed for live calculation) -->
                <div class="row g-3 mb-4">
                    <div class="col-md-3">
                        <label class="form-label">Total Price</label>
                        <!-- Store base price in a data attribute or hidden field -->
                        <input type="text" id="total_price_display" class="form-control"
                            value="P{{ number_format($breakdown['total_price'], 2) }}" disabled>
                        <input type="hidden" id="total_price" value="{{ $breakdown['total_price'] }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Reservation Fee</label>
                        <input type="number" id="reservation_fee" class="form-control calc-input"
                            value="{{ request('reservation_fee', 50000) }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Downpayment (%)</label>
                        <input type="number" id="dp_percent" class="form-control calc-input"
                            value="{{ request('dp_percent', 20) }}" step="0.1">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">DP Months to Pay</label>
                        <input type="number" id="dp_months" class="form-control calc-input"
                            value="{{ request('dp_months', 12) }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Loan Term (Years)</label>
                        <input type="number" id="loan_years" class="form-control calc-input"
                            value="{{ request('loan_years', 20) }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Interest Rate (%)</label>
                        <input type="number" id="interest_rate" class="form-control calc-input"
                            value="{{ request('interest_rate', 8) }}" step="0.1">
                    </div>
                </div>

                <!-- Results Table with Dynamic IDs -->
                <ul class="list-group list-group-flush">
                    <li class="list-group-item d-flex justify-content-between">
                        <span>Total Contract Price:</span>
                        <strong id="res_total_price">P{{ number_format($breakdown['total_price'], 2) }}</strong>
                    </li>
                    <li class="list-group-item d-flex justify-content-between">
                        <span>Reservation Fee (Deducted):</span>
                        <strong id="res_reservation_fee">P{{ number_format($breakdown['reservation_fee'], 2) }}</strong>
                    </li>
                    <li class="list-group-item d-flex justify-content-between">
                        <span id="res_dp_label">Net Downpayment ({{ $breakdown['downpayment_months'] }} mos):</span>
                        <strong id="res_net_dp">P{{ number_format($breakdown['net_downpayment'], 2) }}</strong>
                    </li>
                    <li class="list-group-item d-flex justify-content-between bg-light">
                        <span><strong>Monthly Downpayment:</strong></span>
                        <strong id="res_monthly_dp">P{{ number_format($breakdown['monthly_downpayment'], 2) }} / mo</strong>
                    </li>
                    <li class="list-group-item d-flex justify-content-between">
                        <span>Remaining Loan Amount:</span>
                        <strong id="res_loan_amount">P{{ number_format($breakdown['loan_amount'], 2) }}</strong>
                    </li>
                    <li class="list-group-item d-flex justify-content-between bg-light text-warning">
                        <span id="res_loan_label"><strong>Monthly Amortization ({{ $breakdown['loan_years'] }}
                                yrs):</strong></span>
                        <strong id="res_monthly_amortization">P{{ number_format($breakdown['monthly_amortization'], 2) }} /
                            mo</strong>
                    </li>
                </ul>
            </div>
        @endif
    </div>




@endsection