<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\VisionMission;
use Illuminate\Http\Request;

class VisionMissionController extends Controller
{
    public function index()
    {
        $data = VisionMission::first();
        return view('admin.visionmission.index', compact('data'));
    }

    public function create()
    {
        return view('admin.visionmission.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'visi' => 'required',
            'misi' => 'required',
        ]);

        VisionMission::create([
            'visi' => $request->visi,
            'misi' => $request->misi,
        ]);

        return redirect()->route('admin.visionmission.index')
            ->with('success', 'Visi & Misi berhasil disimpan!');
    }

    public function edit($id)
    {
        $data = VisionMission::findOrFail($id);
        return view('admin.visionmission.edit', compact('data'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'visi' => 'required',
            'misi' => 'required',
        ]);

        $data = VisionMission::findOrFail($id);
        $data->update([
            'visi' => $request->visi,
            'misi' => $request->misi,
        ]);

        return redirect()->route('admin.visionmission.index')
            ->with('success', 'Visi & Misi berhasil diperbarui!');
    }

    public function destroy($id)
    {
        VisionMission::findOrFail($id)->delete();

        return redirect()->route('admin.visionmission.index')
            ->with('success', 'Data dihapus!');
    }

    public function indexFrontend()
    {
        $data = VisionMission::first();
        return view('frontend.visionmission', compact('data'));
    }
}
