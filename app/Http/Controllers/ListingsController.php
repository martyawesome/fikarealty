<?php

namespace App\Http\Controllers;

use App\Enums\UserType;
use App\Models\Listing;
use Illuminate\Http\Request;
use App\Enums\PropertyStatus;
use App\Enums\ListingType;
use App\Enums\ListingStatus;
use App\Enums\PropertyType;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Enum;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Gate;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Spatie\MediaLibrary\Support\MediaStream;
use App\Models\User;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Pagination\LengthAwarePaginator;

class ListingsController extends Controller
{

    public function index(Request $request)
    {
        $query = Listing::query();

        // 1. Dynamic Text Search across multiple columns (partial matches)
        if ($request->filled('search')) {
            $search = $request->input('search');

            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('location', 'like', "%{$search}%")
                    ->orWhere('province', 'like', "%{$search}%")
                    ->orWhere('city', 'like', "%{$search}%")
                    ->orWhere('subd_village', 'like', "%{$search}%")
                    ->orWhere('property_type', 'like', "%{$search}%");
            });
        }

        // 2. Property Type Dropdown Filter
        if ($request->filled('property_type')) {
            $query->where('property_type', $request->input('property_type'));
        }

        // 3. Price Range Filters
        if ($request->filled('min_price')) {
            $query->where('price', '>=', $request->input('min_price'));
        }
        if ($request->filled('max_price')) {
            $query->where('price', '<=', $request->input('max_price'));
        }

        // 4. Lot Area Range Filters
        if ($request->filled('min_lot_area')) {
            $query->where('lot_area', '>=', $request->input('min_lot_area'));
        }
        if ($request->filled('max_lot_area')) {
            $query->where('lot_area', '<=', $request->input('max_lot_area'));
        }

        // 5. Floor Area Range Filters
        if ($request->filled('min_floor_area')) {
            $query->where('floor_area', '>=', $request->input('min_floor_area'));
        }
        if ($request->filled('max_floor_area')) {
            $query->where('floor_area', '<=', $request->input('max_floor_area'));
        }

        // Paginate and retain query string parameters for pagination links
        $listings = $query->latest()->paginate(10)->withQueryString();

        return view('listings.all', compact('listings'));
    }

    public function showListings()
    {
        $listings = Listing::latest()->paginate(10);
        return view('listings.all', compact('listings'));
    }

    public function showMyListings()
    {
        $listings = Listing::where('user_id', auth()->user()->id)
            ->latest()
            ->paginate(10);
        $assigned_listings = auth()->user()->getAssignedListings();


        // 1. Merge and remove duplicate models by ID (keeps the first occurrence)
        $items = $listings->getCollection()
            ->concat($assigned_listings->getCollection())
            ->unique('id')
            ->values();

        // 2. Build the new paginator
        $total = $items->count();
        $perPage = $listings->perPage() + $assigned_listings->perPage();
        $currentPage = LengthAwarePaginator::resolveCurrentPage();
        $pageItems = $items->slice(($currentPage - 1) * $perPage, $perPage)->values();

        $combined = new LengthAwarePaginator(
            $pageItems,
            $total,
            $perPage,
            $currentPage,
            [
                'path' => request()->url(),
                'query' => request()->query(),
            ]
        );

        return view('listings.my_listings', compact('combined'));
    }

    public function showAdd()
    {
        $agents = User::role(UserType::Agent->value)->get();
        return view('listings.add', compact('agents'));
    }

    /**
     * Store a newly created property listing in the database.
     */
    public function add(Request $request)
    {
        // 1. Validate incoming data
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'nullable|numeric|min:0',
            'property_type' => ['required', new Enum(PropertyType::class)],
            'listing_type' => ['required', new Enum(ListingType::class)],
            'property_status' => ['required', new Enum(PropertyStatus::class)],
            'bedrooms' => 'nullable|integer|min:0',
            'bathrooms' => 'nullable|integer|min:0',
            'parking' => 'nullable|integer|min:0',
            'floor_area' => 'nullable|numeric|min:0',
            'lot_area' => 'nullable|numeric|min:0',
            'location' => 'nullable|string|max:255',
            'barangay' => 'nullable|string|max:100',
            'subd_village' => 'nullable|string|max:100',
            'city' => 'nullable|string|max:100',
            'province' => 'nullable|string|max:100',
            'maps_link' => 'nullable|string',
            'photos.*' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:10240',
            'virtual_tour_url' => 'nullable|url|max:255',
            'is_featured' => 'nullable|boolean',
            'monthly_rent' => 'nullable|numeric|min:0',
            'security_deposit' => 'nullable|integer|min:0',
            'advanced_rent' => 'nullable|integer|min:0',
            'min_lease_term_months' => 'nullable|integer|min:0',
            'listing_agents' => 'nullable|array', // Array of user IDs submitted via checkboxes or multi-select
            'listing_agents.*' => 'exists:users,id',
        ]);

        // 2. Prepare extra fields
        $validated['slug'] = Str::slug($validated['title']) . '-' . uniqid();
        $validated['user_id'] = auth()->id();
        $validated['is_featured'] = $request->has('is_featured') ? 1 : 0;

        // Determine listing status based on role
        $validated['listing_status'] = auth()->user()->hasRole(UserType::Admin)
            ? ListingStatus::Published->value
            : ListingStatus::Pending->value;

        // 3. Create the Listing record once with all data
        $listing = Listing::create($validated);

        if (auth()->user()->isAgent()) {
            $listing->agents()->attach(auth()->user());
        }

        // Attach selected agents if present
        if (!empty($validated['listing_agents'])) {
            $listing->agents()->attach($validated['listing_agents']);
        }

        $listing->user_id = auth()->user()->id;

        if ($request->hasFile('gallery')) {
            foreach ($request->file('gallery') as $index => $file) {
                // Spatie Media Library handles multiple files sequentially. 
                // The first file ($index === 0) will naturally be your primary/cover image.
                $listing->addMedia($file)->toMediaCollection('gallery');
            }
        }

        return redirect()->route('listings.all')->with('success', 'Property listing created successfully.');
    }

    public function showEdit(Listing $listing)
    {
        Gate::authorize('update', $listing);
        $agents = User::role(UserType::Agent->value)->get();
        return view('listings.edit', compact('listing', 'agents'));
    }

    public function edit(Listing $listing, Request $request)
    {
        // 1. Validate the incoming request data
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'nullable|numeric|min:0',
            'property_type' => ['required', new Enum(PropertyType::class)],
            'listing_type' => ['required', new Enum(ListingType::class)],
            'listing_status' => ['nullable', new Enum(ListingStatus::class)],
            'property_status' => ['required', new Enum(PropertyStatus::class)],
            'bedrooms' => 'nullable|integer|min:0',
            'bathrooms' => 'nullable|integer|min:0',
            'parking' => 'nullable|integer|min:0',
            'floor_area' => 'nullable|numeric|min:0',
            'lot_area' => 'nullable|numeric|min:0',
            'location' => 'nullable|string|max:255',
            'barangay' => 'nullable|string|max:100',
            'city' => 'nullable|required|string|max:100',
            'province' => 'nullable|string|max:100',
            'subd_village' => 'nullable|string|max:100',
            'maps_link' => 'nullable|string',
            'photos.*' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:10240',
            'virtual_tour_url' => 'nullable|url|max:255',
            'is_featured' => 'nullable|boolean',
            'monthly_rent' => 'nullable|numeric|min:0',
            'security_deposit' => 'nullable|integer|min:0',
            'advanced_rent' => 'nullable|integer|min:0',
            'min_lease_term_months' => 'nullable|integer|min:0',
            'listing_agents' => 'nullable|array', // Array of user IDs submitted via checkboxes or multi-select
            'listing_agents.*' => 'exists:users,id',
        ]);

        // 2. Handle Main Image Upload & Cleanup
        if ($request->hasFile('main_image')) {
            if ($listing->main_image && Storage::disk('public')->exists($listing->main_image)) {
                Storage::disk('public')->delete($listing->main_image);
            }
            $validated['main_image'] = $request->file('main_image')->store('listings/main', 'public');
        }

        // 3. Handle multiple photo uploads
        if ($request->hasFile('photos')) {
            foreach ($request->file('photos') as $photo) {
                $path = $photo->store('listings/gallery', 'public');

                $listing->images()->create([
                    'path' => $path,
                ]);
            }
        }

        $validated['is_featured'] = $request->has('is_featured') ? 1 : 0;
        if (auth()->user()->isAgent() && !auth()->user()->isAdmin()) {
            $validated['listing_status'] = ListingStatus::Pending;
        }

        // 4. Update the listing record
        $listing->update($validated);

        // Sync updates the pivot table (removes unselected agents, adds new ones)
        $listing->agents()->sync($validated['listing_agents'] ?? []);

        // 1. Apply the reordered gallery sequence if present
        if ($request->filled('gallery_order')) {
            $requestedIds = array_map('intval', explode(',', $request->input('gallery_order')));

            // Security check: ensure IDs belong to this listing's gallery
            $validIds = $listing->getMedia('gallery')->pluck('id')->toArray();
            $orderedIds = array_values(array_intersect($requestedIds, $validIds));

            if (!empty($orderedIds)) {
                Media::setNewOrder($orderedIds);
            }
        }

        // 2. Append any newly uploaded gallery photos (they automatically go to the end)
        if ($request->hasFile('gallery')) {
            foreach ($request->file('gallery') as $photo) {
                $listing->addMedia($photo)->toMediaCollection('gallery');
            }
        }

        return redirect()->route('listings.all')->with('success', 'Listing updated successfully!');
    }

    /**
     * Remove the specified listing from storage.
     */
    public function destroy(Listing $listing)
    {
        if (Gate::allows('manage-listings')) {
            foreach ($listing->getMedia('gallery') as $media) {
                $media->delete();
            }
            // Delete assigned agents
            $listing->agents()->detach();
            $listing->delete();

            return redirect()->route('listings.all')->with('success', 'Listing deleted successfully!');
        }
    }

    public function view(Request $request, Listing $listing)
    {
        // Capture user inputs from calculator query strings/form, or use realistic defaults
        $downpaymentPercent = $request->input('dp_percent', 20) / 100;
        $reservationFee = $request->input('reservation_fee', 50000);
        $downpaymentMonths = $request->input('dp_months', 12);
        $loanYears = $request->input('loan_years', 20);
        $interestRate = $request->input('interest_rate', 8) / 100;

        // Generate the breakdown dynamically
        $breakdown = $listing->getPaymentBreakdown(
            downpaymentPercent: $downpaymentPercent,
            reservationFee: $reservationFee,
            downpaymentMonths: $downpaymentMonths,
            loanYears: $loanYears,
            annualInterestRate: $interestRate
        );

        $listing->load('agents');

        return view('listings.view', compact('listing', 'breakdown'));
    }

    public function showPending()
    {
        $listings = Listing::where('listing_status', ListingStatus::Pending)->paginate(10);
        return view('listings.pending', compact('listings'));
    }


    public function rejectPending(Request $request, Listing $listing)
    {
        $listing->listing_status = ListingStatus::Rejected;
        $listing->update();

        $listings = Listing::where('listing_status', ListingStatus::Pending)->paginate(10);
        return redirect()->route('listings.show_pending', compact('listings'))->with('success', 'Listing rejected successfully!');
    }

    public function acceptPending(Request $request, Listing $listing)
    {
        $listing->listing_status = ListingStatus::Published;
        $listing->update();

        $listings = Listing::where('listing_status', ListingStatus::Pending)->paginate(10);
        return redirect()->route('listings.show_pending', compact('listings'))->with('success', 'Listing published successfully!');
    }

    // Helper Methods located here

    public function reorder(Request $request, Listing $listing)
    {
        $request->validate([
            'order' => 'required|array',
            'order.*' => 'integer',
        ]);

        // Security check: Only allow reordering media IDs that actually belong to this listing
        $validIds = $listing->getMedia('gallery')->pluck('id')->toArray();
        $filteredOrder = array_values(array_intersect($request->order, $validIds));

        Media::setNewOrder($filteredOrder);

        return response()->json(['status' => 'success']);
    }

    public function destroyImage(Listing $listing, Media $media)
    {
        // Security check: Ensure the media belongs to this listing
        abort_if(
            $media->model_id !== $listing->id || $media->model_type !== Listing::class,
            403
        );

        // Deletes the database row, original file, and generated thumbnails
        $media->delete();

        return back()->with('success', 'Image deleted.');
    }

    public function downloadAll(Listing $listing)
    {
        $mediaItems = $listing->getMedia('gallery');

        if ($mediaItems->isEmpty()) {
            abort(404, 'No images found in this gallery.');
        }

        $zipName = Str::slug($listing->title) . '-gallery.zip';

        // Change ->add(...) to ->addMedia(...)
        return MediaStream::create($zipName)->addMedia($mediaItems);
    }
}