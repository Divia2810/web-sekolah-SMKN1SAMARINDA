<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\EBook;
use Illuminate\Http\Request;

class EBookController extends Controller
{
    public function index()
    {
        $ebooks = EBook::all();
        return view('admin.ebook.index', compact('ebooks'));
    }

    public function create()
    {
        return view('admin.ebook.create');
    }

   public function store(Request $request)
{
    $request->validate([
        'title' => 'required',
        'file' => 'required|mimes:pdf',
        'cover' => 'nullable|image|mimes:jpg,jpeg,png'
    ]);

    $filename = time().'.'.$request->file('file')->extension();
    $request->file('file')->move(public_path('uploads/ebook'), $filename);

    $covername = null;
    if ($request->hasFile('cover')) {
        $covername = time().'_cover.'.$request->cover->extension();
        $request->cover->move(public_path('uploads/ebook'), $covername);
    }

    EBook::create([
        'title' => $request->title,
        'file' => $filename,
        'cover' => $covername
    ]);

    return redirect()->route('admin.ebook.index')
                     ->with('success', 'E-Book berhasil ditambahkan!');
}

    public function edit($id)
    {
        $ebook = EBook::findOrFail($id);
        return view('admin.ebook.edit', compact('ebook'));
    }

    public function update(Request $request, $id)
{
    $ebook = EBook::findOrFail($id);

    $ebook->title = $request->title;

    if ($request->hasFile('file')) {
        $filename = time().'.'.$request->file->extension();
        $request->file->move(public_path('uploads/ebook'), $filename);

        if ($ebook->file && file_exists(public_path('uploads/ebook/'.$ebook->file))) {
            unlink(public_path('uploads/ebook/'.$ebook->file));
        }
        $ebook->file = $filename;
    }

    if ($request->hasFile('cover')) {
        $covername = time().'_cover.'.$request->cover->extension();
        $request->cover->move(public_path('uploads/ebook'), $covername);

        if ($ebook->cover && file_exists(public_path('uploads/ebook/'.$ebook->cover))) {
            unlink(public_path('uploads/ebook/'.$ebook->cover));
        }
        $ebook->cover = $covername;
    }

    $ebook->save();

    return redirect()->route('admin.ebook.index')->with('success', 'E-Book berhasil diperbarui!');
}

    public function destroy($id)
    {
        $ebook = EBook::findOrFail($id);

        if ($ebook->file && file_exists(public_path('uploads/ebook/'.$ebook->file))) {
            unlink(public_path('uploads/ebook/'.$ebook->file));
        }

        $ebook->delete();
        return redirect()->route('admin.ebook.index')->with('success', 'E-Book berhasil dihapus!');
    }
}
