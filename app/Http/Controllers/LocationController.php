<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LocationController extends Controller
{
    // Example endpoint to get cities/municipalities based on province
    public function getCities(Request $request)
    {
        $province = $request->get('province');
        
        // Fetch cities based on province (replace with your database logic or static mapping)
        // e.g., If province is 'Rizal', include 'Cainta', 'Antipolo', etc.
        $cities = $this->fetchCitiesForProvince($province);

        return response()->json($cities);
    }

    // Example endpoint to get barangays based on city/municipality
    public function getBarangays(Request $request)
    {
        $city = $request->get('city'); // e.g., 'Cainta'
        
        // Fetch barangays for Cainta (e.g., San Andres, Santo Domingo, etc.)
        $barangays = $this->fetchBarangaysForCity($city);

        return response()->json($barangays);
    }

    private function fetchCitiesForProvince($province)
    {
        // Mock data or database query
        if ($province === 'Rizal') {
            return ['Cainta', 'Antipolo', 'Taytay', 'San Mateo'];
        }
        return [];
    }

    private function fetchBarangaysForCity($city)
    {
        if ($city === 'Cainta') {
            return ['San Andres', 'San Juan', 'Santo Domingo', 'Sto. Niño', 'Greenwoods'];
        }
        return [];
    }
}