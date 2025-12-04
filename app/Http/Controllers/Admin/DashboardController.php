<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Achievement;
use App\Models\ContactsandLocation;
use App\Models\EBook;
use App\Models\Extracurricular;
use App\Models\Facility;
use App\Models\Gallery;
use App\Models\Major;
use App\Models\News;
use App\Models\Organization;
use App\Models\Profile;
use App\Models\User;
use App\Models\VisionMission;
use App\Models\PPDB;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'newsCount'         => News::count(),
            'majorCount'        => Major::count(),
            'eskulCount'        => Extracurricular::count(),
            'galleryCount'      => Gallery::count(),
            'facilityCount'     => Facility::count(),
            'ebookCount'        => EBook::count(),
            'profileCount'      => Profile::count(),
            'achievementCount'  => Achievement::count(),
            'organizationCount' => Organization::count(),
            'contactCount'      => ContactsandLocation::count(),
            'visionCount'       => VisionMission::count(),
            'userCount'         => User::count(),
            'ppdbCount'         => PPDB::count(),
        ]);
    }
}
