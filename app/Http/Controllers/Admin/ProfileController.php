<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Profile;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function index()
    {
        $profiles = Profile::all();
        return view('admin.profile.index', compact('profiles'));
    }

    public function create()
    {
        return view('admin.profile.create');
    }

    public function store(Request $r)
{
    $r->validate([
        'title'   => 'required',
        'content' => 'required',
        'image'   => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        'video'   => 'nullable|string'
    ]);

    $imageName = null;

    if ($r->hasFile('image')) {
        $imageName = time().'_'.$r->image->getClientOriginalName();
        $r->image->move(public_path('uploads/profile'), $imageName);
    }

    Profile::create([
        'title'   => $r->title,
        'content' => $r->content,
        'image'   => $imageName,
        'video'   => $r->video ?? null,   // <── BIARKAN NULL
    ]);

    return redirect()->route('admin.profiles.index')
        ->with('success', 'Profile created!');
}


    public function edit($id)
    {
        $profile = Profile::findOrFail($id);
        return view('admin.profile.edit', compact('profile'));
    }

    public function update(Request $r, $id)
{
    $profile = Profile::findOrFail($id);

    $imageName = $profile->image; 

    if ($r->hasFile('image')) {
        $imageName = time() . '_' . $r->image->getClientOriginalName();
        $r->image->move(public_path('uploads/profile'), $imageName);
    }

    $profile->update([
        'title'   => $r->title,
        'content' => $r->content,
        'image'   => $imageName,
        'video'   => $r->video,  
    ]);

    return redirect()->route('admin.profiles.index')
        ->with('success', 'Profil sekolah berhasil diperbarui!');
}



    public function destroy($id)
    {
        $profile = Profile::findOrFail($id);

        if ($profile->image && file_exists(public_path('uploads/profile/'.$profile->image))) {
            unlink(public_path('uploads/profile/'.$profile->image));
        }

        $profile->delete();

        return redirect()->route('admin.profiles.index');
    }
}
