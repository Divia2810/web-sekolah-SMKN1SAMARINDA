<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Facility;

class FacilityFrontendController extends Controller
{
    public function index()
    {
        $facilities = Facility::all();
        return view('frontend.facility', compact('facilities'));
    }
}
