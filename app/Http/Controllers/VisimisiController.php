<?php

namespace App\Http\Controllers;

use App\Models\Visimisi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class VisimisiController extends Controller
{
    public function index()
    {
        $visimisi = visimisi::all();
        return view('admin.visimisi.index', compact('visimisi'));
    }
    public function create()
    {
        return view('admin.visimisi.create');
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

        // Simpan data visimisi ke database
        visimisi::create([
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
            'gambar' => $gambarPath,  // Simpan path gambar
        ]);

        return redirect()->route('visimisi.index');
    }
    public function edit($id)
    {
        // Mengambil data visimisi berdasarkan ID
        $visimisi = visimisi::findOrFail($id);
        return view('admin.visimisi.edit', compact('visimisi'));
    }

    // Menyimpan perubahan data visimisi
    public function update(Request $request, $id)
    {
        // Validasi input
        $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
        ]);

        // Ambil data visimisi berdasarkan ID
        $visimisi = visimisi::findOrFail($id);

        // Perbarui data visimisi
        $visimisi->judul = $request->judul;
        $visimisi->deskripsi = $request->deskripsi;

        // Jika ada gambar yang di-upload
        if ($request->hasFile('gambar')) {
            // Hapus gambar lama jika ada
            if ($visimisi->gambar) {
                Storage::delete('public/' . $visimisi->gambar);
            }

            // Simpan gambar baru
            $gambarPath = $request->file('gambar')->store('gambar', 'public');
            $visimisi->gambar = $gambarPath;
        }

        // Simpan perubahan ke database
        $visimisi->save();

        return redirect()->route('visimisi.index')->with('success', 'Visi Misi berhasil diperbarui.');
    }
}
