<?php

namespace App\Http\Controllers;
use App\Models\Sejarah;
use App\Models\Visimisi;
use App\Models\PemerintahanDesa;
use Illuminate\Http\Request;

class BerandaController extends Controller
{
    public function index()
    {
        $sejarah = Sejarah::first();
        return view('beranda.sejarah', compact('sejarah'));
    }
    public function visimisi()
    {
        $visimisi = visimisi::first();
        return view('beranda.visimisi', compact('visimisi'));
    }
    public function pemerintahandesa()
    {
        $pemerintahan = PemerintahanDesa::all();
        // if ($pemerintahan->isEmpty()) {
        //     // Jika data kosong, kirim pesan 'Data tidak ditemukan' ke tampilan
        //     return view('admin.pemerintahan.index', ['message' => 'Data tidak ditemukan']);
        // }
        return view('beranda.pemerintahandesa', compact('pemerintahan'));
    }
    public function kontak()
    {
        return view('beranda.kontak');
    }
}
