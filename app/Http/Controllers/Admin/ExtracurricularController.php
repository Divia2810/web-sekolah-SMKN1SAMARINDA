<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Extracurricular;
use Illuminate\Http\Request;

class ExtracurricularController extends Controller
{
    public function index()
    {
        $eskul = Extracurricular::all();
        return view('admin.extracurricular.index', compact('eskul'));
    }

    public function create()
    {
        return view('admin.extracurricular.create');
    }

    public function store(Request $request)
{
    $request->validate([
        'nama'        => 'required',
        'deskripsi'   => 'required',
        'gambar'      => 'image|max:2048',
    ]);

    $filename = null;
    if ($request->hasFile('gambar')) {
        $filename = time().'.'.$request->gambar->extension();
        $request->gambar->move(public_path('uploads/extracurricular'), $filename);
    }

    Extracurricular::create([
        'nama'      => $request->nama,
        'deskripsi' => $request->deskripsi,
        'gambar'    => $filename,
    ]);

    return redirect()->route('admin.extracurricular.index')
                     ->with('success', 'Ekskul berhasil ditambahkan!');
}

    public function edit($id)
    {
    $eskul = Extracurricular::findOrFail($id);
    return view('admin.extracurricular.edit', compact('eskul'));
    }

    public function update(Request $request, $id)
    {
        $eskul = Extracurricular::findOrFail($id);

        $eskul->nama = $request->name;
        $eskul->deskripsi = $request->description;

        if ($request->hasFile('image')) {
            if ($eskul->gambar && file_exists(public_path('uploads/extracurricular/' . $eskul->gambar))) {
                unlink(public_path('uploads/extracurricular/' . $eskul->gambar));
            }

            $filename = time() . '.' . $request->image->extension();
            $request->image->move(public_path('uploads/extracurricular'), $filename);

            $eskul->gambar = $filename;
        }

        $eskul->save();

        return redirect()->route('admin.extracurricular.index')->with('success', 'Ekskul berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $eskul = Extracurricular::findOrFail($id);

        if ($eskul->gambar && file_exists(public_path('uploads/extracurricular/' . $eskul->gambar))) {
            unlink(public_path('uploads/extracurricular/' . $eskul->gambar));
        }

        $eskul->delete();

        return redirect()->route('admin.extracurricular.index')->with('success', 'Ekskul berhasil dihapus!');
    }
}
