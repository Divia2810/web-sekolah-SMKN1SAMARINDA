<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Facility;
use Illuminate\Http\Request;

class FacilityController extends Controller
{
    public function index()
    {
        $facilities = Facility::all();
        return view('admin.facility.index', compact('facilities'));
    }

    public function create()
    {
        return view('admin.facility.create');
    }

    public function store(Request $r)
    {
        $filename = null;

        if ($r->hasFile('image')) {
            $filename = time().'.'.$r->image->extension();
            $r->image->move(public_path('uploads/facility'), $filename);
        }

        Facility::create([
            'name' => $r->name,
            'description' => $r->description,
            'image' => $filename
        ]);

        return redirect()->route('admin.facility.index')->with('success', 'Data berhasil ditambah');
    }

    public function edit($id)
    {
        $data = Facility::findOrFail($id);
        return view('admin.facility.edit', compact('data'));
    }

    public function update(Request $r, $id)
    {
        $data = Facility::findOrFail($id);

        $filename = $data->image;
        if ($r->hasFile('image')) {
            $filename = time().'.'.$r->image->extension();
            $r->image->move(public_path('uploads/facility'), $filename);
        }

        $data->update([
            'name' => $r->name,
            'description' => $r->description,
            'image' => $filename
        ]);

        return redirect()->route('admin.facility.index')->with('success', 'Data berhasil diperbarui');
    }

    public function destroy($id)
    {
        Facility::destroy($id);
        return redirect()->route('admin.facility.index')->with('success', 'Data berhasil dihapus');
    }
}
