<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Achievement;
use Illuminate\Http\Request;

class AchievementController extends Controller
{
    public function index()
    {
        $achievements = Achievement::latest()->get();
        return view('admin.achievement.index', compact('achievements'));
    }

    public function create()
    {
        return view('admin.achievement.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'image' => 'image|mimes:jpg,png,jpeg',
            'description' => 'nullable'
        ]);

        $imageName = null;

        if ($request->hasFile('image')) {
            $imageName = time().'.'.$request->image->extension();
            $request->image->move(public_path('uploads/achievement'), $imageName);
        }

        Achievement::create([
            'title' => $request->title,
            'image' => $imageName,
            'description' => $request->description
        ]);

        return redirect()->route('admin.achievement.index')->with('success', 'Prestasi berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $achievement = Achievement::findOrFail($id);
        return view('admin.achievement.edit', compact('achievement'));
    }

    public function update(Request $request, $id)
    {
        $achievement = Achievement::findOrFail($id);

        $achievement->title = $request->title;
        $achievement->description = $request->description;

        if ($request->hasFile('image')) {
            $imageName = time().'.'.$request->image->extension();
            $request->image->move(public_path('uploads/achievement'), $imageName);

            if ($achievement->image && file_exists(public_path('uploads/achievement/'.$achievement->image))) {
                unlink(public_path('uploads/achievement/'.$achievement->image));
            }

            $achievement->image = $imageName;
        }

        $achievement->save();

        return redirect()->route('admin.achievement.index')->with('success', 'Prestasi berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $achievement = Achievement::findOrFail($id);

        if ($achievement->image && file_exists(public_path('uploads/achievement/'.$achievement->image))) {
            unlink(public_path('uploads/achievement/'.$achievement->image));
        }

        $achievement->delete();

        return redirect()->route('admin.achievement.index')->with('success', 'Prestasi berhasil dihapus!');
    }
}
