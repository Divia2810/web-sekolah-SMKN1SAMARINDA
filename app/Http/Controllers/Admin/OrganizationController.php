<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Organization;
use Illuminate\Http\Request;

class OrganizationController extends Controller
{
    public function index()
    {
        $organizations = Organization::latest()->get();
        return view('admin.organization.index', compact('organizations'));
    }

    public function create()
    {
        return view('admin.organization.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'       => 'required',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png',
            'description' => 'nullable',
        ]);

        $fileName = null;

        if ($request->hasFile('image')) {
            $fileName = time().'.'.$request->image->extension();
            $request->image->move(public_path('uploads/organization'), $fileName);
        }

        Organization::create([
            'title'       => $request->title,
            'image'       => $fileName,
            'description' => $request->description,
        ]);

        return redirect()->route('admin.organization.index')
                ->with('success', 'Struktur organisasi berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $organization = Organization::findOrFail($id);
        return view('admin.organization.edit', compact('organization'));
    }

    public function update(Request $request, $id)
    {
        $organization = Organization::findOrFail($id);

        $organization->title = $request->title;
        $organization->description = $request->description;

        if ($request->hasFile('image')) {
            if ($organization->image && file_exists(public_path('uploads/organization/'.$organization->image))) {
                unlink(public_path('uploads/organization/'.$organization->image));
            }

            $fileName = time().'.'.$request->image->extension();
            $request->image->move(public_path('uploads/organization'), $fileName);

            $organization->image = $fileName;
        }

        $organization->save();

        return redirect()->route('admin.organization.index')
                ->with('success', 'Struktur organisasi berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $organization = Organization::findOrFail($id);

        if ($organization->image && file_exists(public_path('uploads/organization/'.$organization->image))) {
            unlink(public_path('uploads/organization/'.$organization->image));
        }

        $organization->delete();

        return redirect()->route('admin.organization.index')
                ->with('success', 'Struktur organisasi berhasil dihapus!');
    }
}
