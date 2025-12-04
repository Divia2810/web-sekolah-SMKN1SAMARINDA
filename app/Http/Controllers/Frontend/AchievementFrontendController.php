<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Achievement;

class AchievementFrontendController extends Controller
{
    public function index()
    {
        $achievements = Achievement::latest()->get();
        return view('frontend.achievement', compact('achievements'));
    }
}
