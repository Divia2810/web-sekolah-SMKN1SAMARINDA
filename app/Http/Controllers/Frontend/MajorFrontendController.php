<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Major;

class MajorFrontendController extends Controller
{
    public function index()
    {
        $majors = Major::all();
        return view('frontend.major', compact('majors'));
    }
}
