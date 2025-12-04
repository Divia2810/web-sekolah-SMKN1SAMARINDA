<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\EBook;

class EBookFrontendController extends Controller
{
    public function index()
    {
        $ebooks = EBook::all(); 

        return view('frontend.ebook', compact('ebooks'));
    }
}
