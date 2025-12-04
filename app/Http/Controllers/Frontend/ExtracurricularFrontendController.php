<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Extracurricular;   

class ExtracurricularFrontendController extends Controller
{
    public function index()
    {
        $eskul = Extracurricular::all();
        return view('frontend.extracurricular', compact('eskul'));
    }

    public function show($id)
    {
        $eskul = Extracurricular::findOrFail($id);
        return view('frontend.extracurricular', compact('eskul'));
    }
}
