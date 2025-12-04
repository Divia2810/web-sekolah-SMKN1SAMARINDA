<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Profile;

class ProfileFrontendController extends Controller
{
    public function index()
    {
        $profile = Profile::first(); 
        return view('frontend.profile', compact('profile'));
    }
}
