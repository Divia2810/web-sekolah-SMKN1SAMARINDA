<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ppdb;
use Illuminate\Http\Request;

class PpdbController extends Controller
{
    public function index()
    {
        $ppdb = Ppdb::first(); // Hanya satu PPDB aktif
        return view('admin.ppdb.index', compact('ppdb'));
    }

    public function create()
    {
        return view('admin.ppdb.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'schedule' => 'required',
            'description' => 'required',
            'image' => 'nullable|image',
        ]);

        $imageName = null;

        if ($request->hasFile('image')) {
            $imageName = time() . '.' . $request->image->extension();
            $request->image->move(public_path('uploads/ppdb'), $imageName);
        }

        Ppdb::create([
            'title' => $request->title,
            'schedule' => $request->schedule,
            'description' => $request->description,
            'link' => $request->link,
            'image' => $imageName,
        ]);

        return redirect()->route('admin.ppdb.index')->with('success', 'PPDB berhasil ditambahkan!');
    }

    public function edit(Ppdb $ppdb)
    {
        return view('admin.ppdb.edit', compact('ppdb'));
    }

    public function update(Request $request, Ppdb $ppdb)
    {
        $request->validate([
            'title' => 'required',
            'schedule' => 'required',
            'description' => 'required',
            'image' => 'nullable|image',
        ]);

        $imageName = $ppdb->image;

        if ($request->hasFile('image')) {
            $imageName = time() . '.' . $request->image->extension();
            $request->image->move(public_path('uploads/ppdb'), $imageName);
        }

        $ppdb->update([
            'title' => $request->title,
            'schedule' => $request->schedule,
            'description' => $request->description,
            'link' => $request->link,
            'image' => $imageName,
        ]);

        return redirect()->route('admin.ppdb.index')->with('success', 'PPDB berhasil diperbarui!');
    }
}
