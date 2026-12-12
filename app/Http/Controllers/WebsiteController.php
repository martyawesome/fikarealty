<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Listing;
use App\Enums\ListingStatus;

class WebsiteController extends Controller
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

        // Paginate and retain query string parameters for pagination links
        $listings = $query->latest()->paginate(20)->withQueryString();

        return view('website.listings_page', compact('listings'));
    }

    public function showLandingPage()
    {
        return view('website.landing_page');
    }

    public function showListingsPage()
    {
        $listings = Listing::where('listing_status', ListingStatus::Published->value)
            ->latest()
            ->paginate(10);

        return view('website.listings_page', compact('listings'));
    }
}
