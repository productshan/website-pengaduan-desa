<?php

namespace App\Http\Controllers;

use App\Models\PemerintahanDesa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PemerintahanDesaController extends Controller
{
    public function index()
    {
        $pemerintahan = PemerintahanDesa::all();
        if ($pemerintahan->isEmpty()) {
            // Jika data kosong, kirim pesan 'Data tidak ditemukan' ke tampilan
            return view('admin.pemerintahan.index', ['message' => 'Data tidak ditemukan']);
        }
        return view('admin.pemerintahan.index', compact('pemerintahan'));
    }

    public function create()
    {
        return view('admin.pemerintahan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'jabatan' => 'required|string|max:255',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Menyimpan data gambar jika ada
        $gambarPath = null;
        $gambarPath = null;
        if ($request->hasFile('gambar')) {
            // Upload gambar ke folder public storage
            $gambarPath = $request->file('gambar')->store('gambar', 'public');
        }

        // Menyimpan data pemerintahan desa ke database
        PemerintahanDesa::create([
            'nama' => $request->nama,
            'jabatan' => $request->jabatan,
            'gambar' => $gambarPath,
        ]);

        return redirect()->route('pemerintahan.index')->with('success', 'Data pemerintahan desa berhasil ditambahkan.');
    }
    public function edit($id)
    {
        $pemerintahan = PemerintahanDesa::findOrFail($id);
        return view('admin.pemerintahan.edit', compact('pemerintahan'));
    }
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'jabatan' => 'required|string|max:255',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $pemerintahan = PemerintahanDesa::findOrFail($id);

        // Menyimpan gambar baru jika ada
        $gambarPath = $pemerintahan->gambar; // Simpan gambar lama jika tidak ada gambar baru
        $gambarPath = null;
        if ($request->hasFile('gambar')) {
            // Upload gambar ke folder public storage
            $gambarPath = $request->file('gambar')->store('gambar', 'public');
        }

        // Update data pemerintahan desa
        $pemerintahan->update([
            'nama' => $request->nama,
            'jabatan' => $request->jabatan,
            'gambar' => $gambarPath,
        ]);

        return redirect()->route('pemerintahan.index')->with('success', 'Data pemerintahan desa berhasil diperbarui.');
    }
    public function destroy($id)
    {
        $pemerintahan = PemerintahanDesa::findOrFail($id);

        // Hapus gambar jika ada
        if ($pemerintahan->gambar) {
            Storage::delete($pemerintahan->gambar);
        }

        // Hapus data dari database
        $pemerintahan->delete();

        return redirect()->route('pemerintahan.index')->with('success', 'Data pemerintahan desa berhasil dihapus.');
    }
}
