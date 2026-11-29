@extends('main')

@section('title', 'Add New Listing - Fika Realty')
<link rel="stylesheet" href="{{ asset('css/gallery.css') }}">
<script src="https://cdn.jsdelivr.net/npm/sortablejs@latest/Sortable.min.js"></script>
<script src="{{ asset('js/gallery.js') }}" defer></script>
<script src="{{ asset('js/add_gallery.js') }}" defer></script>


@section('content')
    <div class="dashboard-layout-grid">
        <script>
            const FOR_LEASE = "{{ \App\Enums\ListingType::ForLease->value  }}";
        </script>

        <!-- Main Form Area -->
        <div class="main-content-column">

            <!-- Top Header Navigation Bar -->
            <header class="dashboard-topbar">
                <div class="page-title-area">
                    <h1>Add New Property</h1>
                    <p class="subtitle">Fill out the details below to publish a new inventory listing.</p>
                </div>
            </header>

            <!-- Form Card Container -->
            <div class="card form-card">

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

                <form action="{{ route('listings.add') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <!-- Section: Core Details -->
                    <h3 class="form-section-title">Core Information</h3>
                    <div class="form-grid">
                        <div class="form-group full-width">
                            <label for="title">Property Title *</label>
                            <input type="text" id="title" name="title" value="{{ old('title') }}" required
                                placeholder="e.g., Modern Townhouse in Antipolo">
                        </div>

                        <div class="form-group">
                            <label for="price">Price (₱) </label>
                            <input type="number" step="0.01" id="price" name="price" value="{{ old('price') }}" 
                                placeholder="e.g., 5500000">
                        </div>

                        <div class="form-group">
                            <label for="property_status">Property Status *</label>
                            <select id="property_status" name="property_status" required>
                                @foreach(\App\Enums\PropertyStatus::cases() as $status)
                                    <option value="{{ $status->value }}" {{ old('property_status') === $status->value ? 'selected' : '' }}>
                                        {{ ucwords(str_replace('_', ' ', $status->value)) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="property_type">Property Type *</label>
                            <select id="property_type" name="property_type" required>
                                @foreach(\App\Enums\PropertyType::cases() as $type)
                                    <option value="{{ $type->value }}" {{ old('property_type') === $type->value ? 'selected' : '' }}>
                                        {{ $type->value }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="listing_type">Listing Type *</label>
                            <select id="listing_type" name="listing_type" required>
                                @foreach(\App\Enums\ListingType::cases() as $type)
                                    <option value="{{ $type->value }}" {{ old('listing_type') === $type->value ? 'selected' : '' }}>
                                        {{ $type->value }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <!-- Section: Property Specifications -->
                    <h3 class="form-section-title">Specifications & Dimensions</h3>
                    <div class="form-grid">
                        <div class="form-group">
                            <label for="bedrooms">Bedrooms</label>
                            <input type="number" id="bedrooms" name="bedrooms" value="{{ old('bedrooms') }}"
                                placeholder="e.g., 3">
                        </div>

                        <div class="form-group">
                            <label for="bathrooms">Bathrooms</label>
                            <input type="number" id="bathrooms" name="bathrooms" value="{{ old('bathrooms') }}"
                                placeholder="e.g., 2">
                        </div>

                        <div class="form-group">
                            <label for="parking">Parking</label>
                            <input type="number" id="parking" name="parking" value="{{ old('parking') }}"
                                placeholder="e.g., 1">
                        </div>

                        <div class="form-group">
                            <label for="lot_area">Lot Area (sqm)</label>
                            <input type="number" step="0.01" id="lot_area" name="lot_area" value="{{ old('lot_area') }}"
                                placeholder="e.g., 100">
                        </div>

                        <div class="form-group">
                            <label for="floor_area">Floor Area (sqm)</label>
                            <input type="number" step="0.01" id="floor_area" name="floor_area"
                                value="{{ old('floor_area') }}" placeholder="e.g., 120.5">
                        </div>

                    </div>

                    <!-- Section: Location & Mobile Map Coordinates -->
                    <h3 class="form-section-title">Location & Map Data</h3>
                    <div class="form-grid">
                        
                        <div class="form-group full-width">
                            <label for="location">Location</label>
                            <input type="text" id="location" name="location" value="{{ old('location') }}" 
                                placeholder="e.g., 123 Sumulong Highway">
                        </div>

                        <!-- Province Selection -->
                        <div class="form-group">
                            <label for="province">Province *</label>
                            <select id="province" name="province" class="form-control" required>
                                <option value="">Select Province</option>
                            </select>
                        </div>

                        <!-- City / Municipality Selection (Depends on Province) -->
                        <div class="form-group">
                            <label for="city">City / Municipality *</label>
                            <select id="city" name="city" class="form-control" required disabled>
                                <option value="">Select Province First</option>
                            </select>
                        </div>

                        <!-- Barangay Selection (Depends on City, e.g., Cainta) -->
                        <div class="form-group">
                            <label for="barangay">Barangay *</label>
                            <select id="barangay" name="barangay" class="form-control" required disabled>
                                <option value="">Select City First</option>
                            </select>
                        </div>

                         <!-- Subdivision/Village Selection -->
                        <div class="form-group">
                            <label for="subd_village">Subdivision/Village</label>
                            <select id="subd_village" name="subd_village" class="form-control" disabled>
                                <option value="">Select Subdivision/Village</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="latitude">Latitude (Mobile GPS)</label>
                            <input type="number" step="0.00000001" id="latitude" name="latitude"
                                value="{{ old('latitude') }}" placeholder="14.5826">
                        </div>

                        <div class="form-group">
                            <label for="longitude">Longitude (Mobile GPS)</label>
                            <input type="number" step="0.00000001" id="longitude" name="longitude"
                                value="{{ old('longitude') }}" placeholder="121.1733">
                        </div>
                    </div>

                    <!-- Section: Media & Description -->
                    <h3 class="form-section-title">Description & Media</h3>
                    <div class="form-grid">
                        <div class="mb-3">
                            <label for="gallery_input" class="form-label">Gallery Images (Drag to reorder, first image is the cover)</label>
                            <!-- Hidden actual file input that submits to Laravel -->
                            <input type="file" name="gallery[]" id="gallery_input" class="d-none" multiple accept="image/*">
                            
                            <!-- Upload Dropzone / Button -->
                            <div id="upload-dropzone" class="border border-dashed rounded p-4 text-center bg-light" style="cursor: pointer; border: 2px dashed #cbd5e1;">
                                <p class="mb-1 text-muted">Click to select images or drag them here</p>
                                <button type="button" class="btn btn-sm btn-yellow-outline" style="pointer-events: auto;">Browse Files</button>
                            </div>

                            <!-- Preview & Reorder Grid -->
                            <div id="gallery-preview-grid" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(150px, 1fr)); gap: 12px; margin-top: 16px;">
                                <!-- Dynamic items appear here -->
                            </div>
                        </div>        

                        <div class="form-group full-width">
                            <label for="virtual_tour_url">Virtual Tour Link</label>
                            <input type="url" id="virtual_tour_url" name="virtual_tour_url"
                                value="{{ old('virtual_tour_url') }}" placeholder="https://tiktok.com/@...">
                        </div>

                        <div class="form-group full-width">
                            <label for="description">Property Description</label>
                            <textarea id="description" name="description" rows="5"
                                placeholder="Highlight key property features, proximity to malls/schools, etc.">{{ old('description') }}</textarea>
                        </div>

                        @if (auth()->user()->isAdmin())
                            <div class="form-group full-width checkbox-group">
                                <label>
                                    <input type="checkbox" name="is_featured" value="1" {{ old('is_featured') ? 'checked' : '' }}>
                                    Feature this property on the dashboard & mobile app banner
                                </label>
                            </div>
                            <div class="form-group full-width">
                            <label for="listing_agents" class="block font-medium text-sm text-gray-700">Assign Listing Agent/s</label>
                                <select name="listing_agents[]" id="listing_agents" multiple
                                    class="form-multiselect block w-full rounded-md border-gray-300 shadow-sm">
                                    @foreach($agents as $agent)
                                        <option value="{{ $agent->id }}" 
                                            {{ (isset($listing) && $listing->agents->contains($agent->id)) ? 'selected' : '' }}>
                                            {{ $agent->first_name }} {{ $agent->last_name }} ({{ $agent->nickname }})
                                        </option>
                                    @endforeach
                                </select>
                                <small class="text-gray-500">Hold Ctrl (Windows) or Cmd (Mac) to select multiple roles.</small>
                            </div>
                        @endif

                        <!-- Lease Section -->
                        <div id="lease_fields" class="p-5 border bg-slate-50 border-slate-200 rounded-xl space-y-4" style="display: none;">
                            <h4 class="form-section-title">🔑 Lease & Financial Terms</h4>

                            <div class="form-grid">
                                <div class="form-group">
                                    <label for="monthly_rent">Monthly Rent</label>
                                    <input type="number" id="monthly_rent" name="monthly_rent" value="{{ old('monthly_rent') }}" placeholder="e.g., 10000">
                                </div>

                                <div class="form-group">
                                    <label for="security_deposit">Security Deposit</label>
                                    <input type="number" id="security_deposit" name="security_deposit" value="{{ old('security_deposit') }}" placeholder="in months">
                                </div>

                                 <div class="form-group">
                                    <label for="advanced_rent">Advanced Rent</label>
                                    <input type="number" id="advanced_rent" name="advanced_rent" value="{{ old('advanced_rent') }}" placeholder="in months">
                                </div>

                                <div class="form-group">
                                    <label for="min_lease_term_months">Minimum Number of Months of Lease</label>
                                    <input type="number" id="min_lease_term_months" name="min_lease_term_months" value="{{ old('min_lease_term_months') }}" placeholder="in months">
                                </div>

                            </div>

                        </div>
                    </div>

                    <!-- Form Action Buttons -->
                    <div class="form-actions">
                        <a href="{{ route('listings.all') }}" class="btn-cancel">Cancel</a>
                        <button type="submit" class="btn-yellow-outline">Publish Listing</button>
                    </div>

                   
                </form>
            </div>

        </div>

        <!-- Right-hand Action Card -->
        <aside class="side-action-column">
            <div class="dark-promo-card">
                <h2>Quick Tips</h2>
                <p class="subtitle">Media & GPS Sync</p>
                <p class="description">Adding precise GPS coordinates allows agents and clients to view and navigate
                    properties smoothly via the integrated mobile app map screen.</p>
                <a href="{{ route('listings.all') }}" class="btn-yellow-outline">Back to Listings</a>
            </div>
        </aside>

    </div>

    <script src="{{ asset('js/form-location.js') }}" defer></script>
<script src="{{ asset('js/listing-type-form.js') }}" defer></script>
@endsection