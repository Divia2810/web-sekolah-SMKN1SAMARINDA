<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use Illuminate\Http\Request;

class GalleryController extends Controller
{
    public function index()
    {
        return $this->indexAdmin();
    }

    public function indexFrontend()
    {
        $data = Gallery::latest()->get();
        return view('frontend.gallery', compact('data'));
    }

    public function indexAdmin()
    {
        $data = Gallery::latest()->get();
        return view('admin.gallery.index', compact('data'));
    }

    public function create()
    {
        return view('admin.gallery.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'nullable|string|max:255',
            'gambar' => 'required|image|mimes:jpg,png,jpeg|max:2048',
        ]);

        $path = $request->file('gambar')->store('gallery', 'public');

        Gallery::create([
            'judul' => $request->judul,
            'gambar' => $path,
        ]);

        return redirect()->route('admin.gallery.index')
            ->with('success', 'Foto berhasil ditambahkan!');
    }

    public function destroy($id)
    {
        Gallery::findOrFail($id)->delete();
        return back()->with('success', 'Foto berhasil dihapus!');
    }
}
