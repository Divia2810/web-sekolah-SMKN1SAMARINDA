<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\ContactsandLocation;   
use Illuminate\Http\Request;

class ContactFrontendController extends Controller
{
    public function index()
    {
        return view('frontend.contacts');  
    }

    public function send(Request $request)
    {
        $request->validate([
            'nama'  => 'required',
            'email' => 'required|email',
            'pesan' => 'required'
        ]);

        ContactsandLocation::create([    
            'nama'  => $request->nama,
            'email' => $request->email,
            'pesan' => $request->pesan
        ]);

        return back()->with('success', 'Pesan berhasil dikirim!');
    }
}
