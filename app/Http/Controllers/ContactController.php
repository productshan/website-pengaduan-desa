<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function create()
    {
        return view('beranda.kontak');
    }

    // Menyimpan data kontak
    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:15',
            'email' => 'required|email',
            'message' => 'required|string',
        ]);

        // Simpan data kontak
        Contact::create([
            'name' => $request->name,
            'phone' => $request->phone,
            'email' => $request->email,
            'message' => $request->message,
        ]);

        // Mengarahkan kembali dan memberi notifikasi sukses
        return redirect()->route('contact.create')->with('success', 'Pesan Anda telah terkirim!');
    }
}
