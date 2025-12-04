<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactsandLocation;  
use Illuminate\Http\Request;

class ContactsandLocationController extends Controller
{
    public function indexAdmin()
    {
        $pesan = ContactsandLocation::latest()->get();   // ← GANTI
        return view('admin.contacts.index', compact('pesan'));
    }

    public function edit($id)
    {
        $contact = ContactsandLocation::findOrFail($id);   // ← GANTI
        return view('admin.contacts.edit', compact('contact'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama'  => 'required',
            'email' => 'required|email',
            'pesan' => 'required'
        ]);

        $contact = ContactsandLocation::findOrFail($id);   // ← GANTI

        $contact->update([
            'nama'  => $request->nama,
            'email' => $request->email,
            'pesan' => $request->pesan
        ]);

        return redirect()->route('admin.contacts.index')
                         ->with('success', 'Pesan berhasil diperbarui!');
    }
}
