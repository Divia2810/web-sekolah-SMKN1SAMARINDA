<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Major;

class MajorController extends Controller
{
    public function index()
    {
        $majors = Major::all();
        return view('admin.major.index', compact('majors'));
    }

    public function create()
    {
        return view('admin.major.create');
    }

    public function store(Request $r)
    {
        $r->validate([
            'name' => 'required',
            'description' => 'nullable',
            'image' => 'nullable|image|max:2048',
        ]);

        $imageName = null;

        if ($r->hasFile('image')) {
            $imageName = time().'_'.$r->image->getClientOriginalName();
            $r->image->move(public_path('uploads/major'), $imageName);
        }

        Major::create([
            'name' => $r->name,
            'description' => $r->description,
            'image' => $imageName,
        ]);

        return redirect()->route('admin.major.index')->with('success', 'Jurusan berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $major = Major::findOrFail($id);
        return view('admin.major.edit', compact('major'));
    }

    public function update(Request $r, $id)
{
    $r->validate([
        'name' => 'required',
        'description' => 'nullable',
        'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
    ]);

    $major = Major::findOrFail($id);

    $imageName = $major->image;

    if ($r->hasFile('image')) {

        if ($major->image && file_exists(public_path('uploads/major/'.$major->image))) {
            unlink(public_path('uploads/major/'.$major->image));
        }

        $imageName = time().'_'.$r->image->getClientOriginalName();
        $r->image->move(public_path('uploads/major'), $imageName);
    }

    $major->update([
        'name' => $r->name,
        'description' => $r->description,
        'image' => $imageName,
    ]);

    return redirect()->route('admin.major.index')->with('success', 'Major updated!');
}

}
