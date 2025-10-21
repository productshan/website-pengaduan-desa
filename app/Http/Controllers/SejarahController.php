<?php

namespace App\Http\Controllers;

use App\Models\Sejarah;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SejarahController extends Controller
{
    public function index()
    {
        $sejarah = Sejarah::all();
        return view('admin.sejarah.index', compact('sejarah'));
    }
    public function create()
    {
        return view('admin.sejarah.create');
    }

    public function store(Request $request)
    {
        // Validasi form
        $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048', // Validasi gambar
        ]);

        // Menangani upload gambar jika ada
        $gambarPath = null;
        if ($request->hasFile('gambar')) {
            // Upload gambar ke folder public storage
            $gambarPath = $request->file('gambar')->store('gambar', 'public');
        }

        // Simpan data sejarah ke database
        Sejarah::create([
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
            'gambar' => $gambarPath,  // Simpan path gambar
        ]);

        return redirect()->route('sejarah.index');
    }
    public function edit($id)
    {
        // Mengambil data sejarah berdasarkan ID
        $sejarah = Sejarah::findOrFail($id);
        return view('admin.sejarah.edit', compact('sejarah'));
    }

    // Menyimpan perubahan data sejarah
    public function update(Request $request, $id)
    {
        // Validasi input
        $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
        ]);

        // Ambil data sejarah berdasarkan ID
        $sejarah = Sejarah::findOrFail($id);

        // Perbarui data sejarah
        $sejarah->judul = $request->judul;
        $sejarah->deskripsi = $request->deskripsi;

        // Jika ada gambar yang di-upload
        if ($request->hasFile('gambar')) {
            // Hapus gambar lama jika ada
            if ($sejarah->gambar) {
                Storage::delete('public/' . $sejarah->gambar);
            }

            // Simpan gambar baru
            $gambarPath = $request->file('gambar')->store('gambar', 'public');
            $sejarah->gambar = $gambarPath;
        }

        // Simpan perubahan ke database
        $sejarah->save();

        return redirect()->route('sejarah.index')->with('success', 'Sejarah berhasil diperbarui.');
    }
}
