<?php

namespace App\Http\Controllers;

use App\Models\Notifikasi;
use App\Models\User;
use App\Models\Pengaduan;
use App\Models\Contact;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class AdminController extends Controller
{
    public function index()
    {
        return view('admin.dashboard');
    }
    public function edit()
    {
        // Mengambil data admin yang sedang login
        $admin = Auth::user();

        // Mengembalikan view dengan data admin
        return view('admin.profile.edit', compact('admin'));
    }

    // Mengupdate profil admin
    public function update(Request $request)
    {
        // Validasi input
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . Auth::id(),
            'phone' => 'nullable|string|max:15',
            'password' => 'nullable|confirmed|min:8',
            'nik' => 'required|string|max:255',
            'alamat' => 'required|string|max:255',
        ]);

        // Mengambil data admin yang sedang login
        $admin = Auth::user();

        // Mengupdate data admin
        $admin->name = $request->name;
        $admin->email = $request->email;
        $admin->phone = $request->phone;
        $admin->nik = $request->nik;
        $admin->alamat = $request->alamat;

        // Jika password diisi, update password
        if ($request->password) {
            $admin->password = Hash::make($request->password);
        }

        // Simpan perubahan
        $admin->save();

        // Redirect ke halaman profil dengan pesan sukses
        return redirect()->route('admin.profile.edit')->with('success', 'Profile updated successfully.');
    }
    public function pengaduanAdmin()
    {
        // Mengambil semua pengaduan dengan status 'selesai' dan menampilkan nama masyarakat yang mengajukan pengaduan
        $pengaduanAdmin = Pengaduan::with('masyarakat') // Eager load relasi masyarakat
            ->whereNotIn('status', ["selesai"])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.pengaduan.index', compact('pengaduanAdmin'));
    }
    public function pengaduanselesaiAdmin()
    {
        // Mengambil semua pengaduan dengan status 'selesai' dan menampilkan nama masyarakat yang mengajukan pengaduan
        $pengaduanSelesai = Pengaduan::with('masyarakat') // Eager load relasi masyarakat
            ->where('status', ["selesai"])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.pengaduan.selesai', compact('pengaduanSelesai'));
    }
    public function editpengaduan($id)
    {
        // Mencari pengaduan berdasarkan ID
        $pengaduan = Pengaduan::findOrFail($id);

        // Mengirim data pengaduan ke view
        return view('admin.pengaduan.edit', compact('pengaduan'));
    }

    public function updatepengaduan(Request $request, $id)
    {
        // Validasi status
        $request->validate([
            'status' => 'required|in:pending,proses,selesai', // Pastikan hanya status 'proses' atau 'selesai'
        ]);

        // Mencari pengaduan berdasarkan ID
        $pengaduan = Pengaduan::findOrFail($id);

        // Update status pengaduan
        $pengaduan->status = $request->status;
        $pengaduan->save();

        Notifikasi::create([
            'user_id' => $pengaduan->masyarakat_id,
            'judul' => 'Status Pengaduan Diperbarui',
            'pesan' => "Status pengaduan Anda kini menjadi: {$pengaduan->status}",
        ]);

        // Redirect kembali ke halaman pengaduan dengan pesan sukses
        return redirect()->route('admin.pengaduan.index')->with('success', 'Status pengaduan berhasil diperbarui!');
    }
    public function destroypengaduan($id)
    {
        // Mencari pengaduan berdasarkan ID
        $pengaduan = Pengaduan::findOrFail($id);

        // Menghapus pengaduan
        $pengaduan->delete();

        // Redirect kembali dengan pesan sukses
        return redirect()->route('admin.pengaduan.index')->with('success', 'Pengaduan berhasil dihapus!');
    }
    public function dashboard()
    {
        // Menghitung jumlah pengaduan (semua status)
        $totalPengaduan = Pengaduan::where('status', ["pending"])->count();
        $totalPengaduanSelesai = Pengaduan::where('status', ["selesai"])->count();
        $totalPengaduanProses = Pengaduan::where('status', ["proses"])->count();
        // Menghitung jumlah masyarakat yang terdaftar
        $totalMasyarakat = User::where('role', 'masyarakat')->count(); // Pastikan role masyarakat ada di kolom 'role'

        return view('admin.dashboard', compact('totalPengaduan', 'totalMasyarakat', 'totalPengaduanSelesai', 'totalPengaduanProses'));
    }
    public function laporanindex()
    {
        return view('admin.laporan.index');
    }

    public function generateLaporan(Request $request)
    {
        // Validasi input bulan dan tahun
        $request->validate([
            'bulan' => 'required|integer|min:1|max:12',
            'tahun' => 'required|integer|min:1900|max:' . Carbon::now()->year,
        ]);

        $month = $request->bulan;
        $year = $request->tahun;

        // Ambil data pengaduan berdasarkan bulan dan tahun
        $pengaduans = Pengaduan::whereYear('created_at', $year)
            ->whereMonth('created_at', $month)
            ->where('status', 'selesai')
            ->with('masyarakat') // Eager load relasi masyarakat (user)
            ->get();

        // Hitung total pengaduan untuk bulan dan tahun ini
        $totalPengaduan = $pengaduans->count();

        // Format bulan dan tahun
        $bulanTahun = Carbon::create($year, $month, 1)->format('F Y');

        // Buat PDF
        $pdf = Pdf::loadView('admin.laporan.pdf', compact('pengaduans', 'totalPengaduan', 'bulanTahun'));

        // Unduh PDF
        return $pdf->stream('laporan_pengaduan_' . $bulanTahun . '.pdf');
    }
    public function saranmasukan()
    {
        // Mengambil semua data saran
        $contacts = Contact::orderBy('updated_at', 'desc')->get();
        // Mengirim data ke view
        return view('admin.saran.index', compact('contacts'));
    }
}
