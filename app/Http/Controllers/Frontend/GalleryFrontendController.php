<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Gallery;

class GalleryFrontendController extends Controller
{
    public function index()
    {
        $data = Gallery::latest()->get();
        return view('frontend.gallery', compact('data'));
    }
}
