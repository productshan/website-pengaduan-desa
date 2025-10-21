<?php

namespace App\Http\Controllers;

use App\Models\Pengaduan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PengaduanController extends Controller

{
    // Menampilkan form pengaduan
    public function create()
    {
        $kategori = \App\Models\KategoriPengaduan::all();
        return view('masyarakat.pengaduan.create', compact('kategori'));
    }

    // Menyimpan pengaduan
    public function store(Request $request)
    {
        $validated = $request->validate([
            'masyarakat_id' => 'required|exists:users,id',
            'kategori_id'   => 'required|exists:kategori_pengaduans,id',
            'deskripsi'     => 'required|string',
            'gambar'        => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
        ], [
            'masyarakat_id.required' => 'ID masyarakat tidak boleh kosong.',
            'masyarakat_id.exists'   => 'ID masyarakat tidak valid.',
            'kategori_id.required'   => 'Kategori pengaduan harus dipilih.',
            'kategori_id.exists'     => 'Kategori yang dipilih tidak valid.',
            'deskripsi.required'     => 'Deskripsi pengaduan wajib diisi.',
            'deskripsi.max'          => 'Deskripsi maksimal 255 karakter.',
            'gambar.image'           => 'File harus berupa gambar.',
            'gambar.mimes'           => 'Gambar harus berformat jpg, jpeg, png, atau gif.',
            'gambar.max'             => 'Ukuran gambar maksimal 2 MB.',
        ]);

        $gambarPath = null;
        if ($request->hasFile('gambar')) {
            $gambarPath = $request->file('gambar')->store('pengaduan_images', 'public');
        }

        $pengaduan = \App\Models\Pengaduan::create([
            'masyarakat_id' => $validated['masyarakat_id'],
            'kategori_id'   => $validated['kategori_id'],
            'deskripsi'     => $validated['deskripsi'],
            'status'        => 'pending', // default
            'gambar'        => $gambarPath,
        ]);

        return redirect()->route('pengaduan.index')->with('success', 'Pengaduan berhasil diajukan!');
    }

    // Menampilkan daftar pengaduan
    public function index()
    {
        $pengaduan = Pengaduan::with('kategori') // eager load kategori
            ->whereNotIn('status', ["selesai"])
            ->where('masyarakat_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get();

        return view('masyarakat.pengaduan.index', compact('pengaduan'));
    }

    public function riwayat()
    {
        $pengaduanSelesai  = Pengaduan::where('status', 'selesai')
            ->where('masyarakat_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get(); // Ambil pengaduan yang dimiliki oleh pengguna yang sedang login
        return view('masyarakat.pengaduan.riwayat', compact('pengaduanSelesai'));
    }
}
