<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class WebsiteController extends Controller
{
   public function showLandingPage()
    {
        return view('website.landing_page');
    } 
}
