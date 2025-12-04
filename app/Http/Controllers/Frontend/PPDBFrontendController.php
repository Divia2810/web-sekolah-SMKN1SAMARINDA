<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Ppdb;

class PpdbFrontendController extends Controller
{
    public function index()
    {
        $ppdb = PPDB::first();
        return view('frontend.ppdb', compact('ppdb'));

    }
}
