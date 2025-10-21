<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\PetugasController;
use App\Http\Controllers\MasyarakatController;
use App\Http\Controllers\PenggunaController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\SejarahController;
use App\Http\Controllers\VisimisiController;
use App\Http\Controllers\BerandaController;
use App\Http\Controllers\PemerintahanDesaController;
use App\Http\Controllers\PengaduanController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\NotifikasiController;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('beranda.welcome');
});

Route::get('/notifikasi', [App\Http\Controllers\NotifikasiController::class, 'index'])->name('notifikasi.index');
Route::post('/notifikasi/{id}/read', [App\Http\Controllers\NotifikasiController::class, 'markAsRead'])->name('notifikasi.read');

Route::get('login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('login', [AuthController::class, 'login']);
Route::get('register', [AuthController::class, 'showRegistrationForm'])->name('register');
Route::post('register', [AuthController::class, 'register'])->name('masyarakat.register');

Route::post('logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(['auth'])->get('/admin/dashboard', function () {
    return view('admin.dashboard');
})->name('admin.dashboard');
Route::middleware('auth', 'role:admin')->group(function () {
    // Halaman Dashboard Admin
    Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
});
Route::get('/admin/profile/edit', [AdminController::class, 'edit'])->name('admin.profile.edit');
Route::put('/admin/profile/update', [AdminController::class, 'update'])->name('admin.profile.update');

Route::middleware(['auth'])->get('/petugas/dashboard', function () {
    return view('petugas.dashboard');
})->name('petugas.dashboard');
Route::middleware('auth', 'role:petugas')->group(function () {
    // Halaman Dashboard Admin
    Route::get('/petugas/dashboard', [PetugasController::class, 'dashboard'])->name('petugas.dashboard');
});
Route::get('/petugas/profile/edit', [PetugasController::class, 'edit'])->name('petugas.profile.edit');
Route::put('/petugas/profile/update', [PetugasController::class, 'update'])->name('petugas.profile.update');

Route::middleware(['auth'])->get('/masyarakat/dashboard', function () {
    return view('masyarakat.dashboard');
})->name('masyarakat.dashboard');
Route::get('/masyarakat/profile/edit', [MasyarakatController::class, 'edit'])->name('masyarakat.profile.edit');
Route::put('/masyarakat/profile/update', [MasyarakatController::class, 'update'])->name('masyarakat.profile.update');

Route::resource('admin/users', UserController::class);

Route::get('admin/masyarakat', [PenggunaController::class, 'index'])->name('masyarakat.index');
Route::delete('admin/masyarakat/{id}', [PenggunaController::class, 'destroy'])->name('masyarakat.destroy');

Route::get('/admin/sejarah/create', [SejarahController::class, 'create'])->name('sejarah.create');
Route::post('/admin/sejarah/store', [SejarahController::class, 'store'])->name('sejarah.store');
Route::get('/admin/sejarah/{id}/edit', [SejarahController::class, 'edit'])->name('sejarah.edit');
Route::put('/admin/sejarah/{id}', [SejarahController::class, 'update'])->name('sejarah.update');
Route::get('/admin/sejarah', [SejarahController::class, 'index'])->name('sejarah.index');;

Route::get('/admin/visimisi/create', [VisimisiController::class, 'create'])->name('visimisi.create');
Route::post('/admin/visimisi/store', [VisimisiController::class, 'store'])->name('visimisi.store');
Route::get('/admin/visimisi/{id}/edit', [VisimisiController::class, 'edit'])->name('visimisi.edit');
Route::put('/admin/visimisi/{id}', [VisimisiController::class, 'update'])->name('visimisi.update');
Route::get('/admin/visimisi', [VisimisiController::class, 'index'])->name('visimisi.index');

Route::get('/admin/pemerintahan', [PemerintahanDesaController::class, 'index'])->name('pemerintahan.index');
Route::get('/admin/pemerintahan/create', [PemerintahanDesaController::class, 'create'])->name('pemerintahan.create');
Route::post('/admin/pemerintahan', [PemerintahanDesaController::class, 'store'])->name('pemerintahan.store');
Route::get('/admin/pemerintahan/{id}/edit', [PemerintahanDesaController::class, 'edit'])->name('pemerintahan.edit');
Route::put('/admin/pemerintahan/{id}', [PemerintahanDesaController::class, 'update'])->name('pemerintahan.update');
Route::delete('/admin/pemerintahan/{id}', [PemerintahanDesaController::class, 'destroy'])->name('pemerintahan.destroy');

Route::middleware('auth', 'role:admin')->group(function () {
    Route::get('/admin/pengaduan', [AdminController::class, 'pengaduanAdmin'])->name('admin.pengaduan.index');
});
Route::middleware('auth', 'role:admin')->group(function () {
    Route::get('/admin/pengaduan/selesai', [AdminController::class, 'pengaduanselesaiAdmin'])->name('admin.pengaduan.selesai');
});
Route::get('/admin/pengaduan/{id}/edit', [AdminController::class, 'editpengaduan'])->name('admin.pengaduan.edit');
Route::put('/admin/pengaduan/{id}', [AdminController::class, 'updatepengaduan'])->name('admin.pengaduan.update');
Route::delete('/admin/pengaduan/{id}', [AdminController::class, 'destroypengaduan'])->name('admin.pengaduan.destroy');
Route::middleware('auth', 'role:admin')->group(function () {
    Route::get('/admin/laporan/', [AdminController::class, 'laporanindex'])->name('admin.laporan.index');
    Route::post('/admin/laporan/generate', [AdminController::class, 'generateLaporan'])->name('admin.laporan.pdf');
});
Route::get('/admin/saran/', [AdminController::class, 'saranmasukan'])->name('saran.index');

Route::get('/beranda/sejarah', [BerandaController::class, 'index'])->name('profildesa');;
Route::get('/beranda/visimisi', [BerandaController::class, 'visimisi'])->name('visimisi');;
Route::get('/beranda/pemerintahandesa', [BerandaController::class, 'pemerintahandesa'])->name('pemerintahandesa');;
Route::get('/beranda/kontak', [BerandaController::class, 'kontak'])->name('kontak');;
Route::get('/beranda/contact', [ContactController::class, 'create'])->name('contact.create');
Route::post('/beranda/contact', [ContactController::class, 'store'])->name('contact.store');

Route::middleware('auth')->group(function () {
    Route::get('/masyarakat/pengaduan/create', [PengaduanController::class, 'create'])->name('pengaduan.create');
    Route::post('/masyarakat/pengaduan', [PengaduanController::class, 'store'])->name('pengaduan.store');
    Route::get('/masyarakat/pengaduan', [PengaduanController::class, 'index'])->name('pengaduan.index');
    Route::get('/masyarakat/pengaduan/riwayat', [PengaduanController::class, 'riwayat'])->name('pengaduan.riwayat');
});

Route::middleware('auth', 'role:petugas')->group(function () {
    Route::get('/petugas/pengaduan', [PetugasController::class, 'pengaduanPetugas'])->name('petugas.pengaduan.index');
});
Route::middleware('auth', 'role:petugas')->group(function () {
    Route::get('/petugas/pengaduan/selesai', [PetugasController::class, 'pengaduanselesaiPetugas'])->name('petugas.pengaduan.selesai');
});
Route::get('/petugas/pengaduan/{id}/edit', [PetugasController::class, 'editpengaduan'])->name('petugas.pengaduan.edit');
Route::put('/petugas/pengaduan/{id}', [PetugasController::class, 'updatepengaduan'])->name('petugas.pengaduan.update');
Route::delete('/petugas/pengaduan/{id}', [PetugasController::class, 'destroypengaduan'])->name('petugas.pengaduan.destroy');
Route::middleware('auth', 'role:petugas')->group(function () {
    Route::get('/petugas/laporan/', [PetugasController::class, 'laporanindex'])->name('petugas.laporan.index');
    Route::post('/petugas/laporan/generate', [PetugasController::class, 'generateLaporan'])->name('petugas.laporan.pdf');
});
