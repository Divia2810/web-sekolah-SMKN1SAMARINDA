<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\News;

class NewsFrontendController extends Controller
{
    public function index()
{
    $news = News::latest()->get();
    return view('frontend.news', compact('news'));
}

public function show($id)
{
    $detail = News::findOrFail($id);
    return view('frontend.news', compact('detail'));
}

}
