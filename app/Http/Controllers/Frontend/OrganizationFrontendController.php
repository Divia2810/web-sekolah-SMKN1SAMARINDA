<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Organization;

class OrganizationFrontendController extends Controller
{
    public function index()
    {
        $organizations = Organization::latest()->get();
        return view('frontend.organization', compact('organizations'));
    }
}
