<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    // Menampilkan halaman login
    public function showLoginForm()
    {
        return view('auth.login');
    }

    // Menampilkan halaman registrasi
    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    // Registrasi pengguna baru
    public function register(Request $request)
    {
        // Validasi input
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'alamat' => 'required|string|max:255',
            'nik' => 'required|digits:16',
            'phone' => ['required', 'regex:/^(?:\+62|62|0)[0-9]{9,13}$/'],
        ], [
            'name.required' => 'Nama wajib diisi.',
            'name.string' => 'Nama harus berupa teks.',
            'name.max' => 'Nama maksimal 255 karakter.',

            'email.required' => 'Email wajib diisi.',
            'email.string' => 'Email harus berupa teks.',
            'email.email' => 'Format email tidak valid.',
            'email.max' => 'Email maksimal 255 karakter.',
            'email.unique' => 'Email sudah terdaftar, silakan gunakan email lain.',

            'password.required' => 'Password wajib diisi.',
            'password.string' => 'Password harus berupa teks.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak sesuai.',

            'alamat.required' => 'Alamat wajib diisi.',
            'alamat.string' => 'Alamat harus berupa teks.',
            'alamat.max' => 'Alamat maksimal 255 karakter.',

            'nik.required' => 'NIK wajib diisi.',
            'nik.digits' => 'NIK harus terdiri dari 16 digit angka.',

            'phone.required' => 'Nomor telepon wajib diisi.',
            'phone.regex' => 'Nomor telepon tidak valid. Gunakan format Indonesia (contoh: 08123456789 atau +628123456789).',
        ]);

        // Buat pengguna baru
        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($request->password),
            'role' => 'masyarakat',
            'alamat' => $validated['alamat'],
            'nik' => $validated['nik'],
            'phone' => $validated['phone'],
        ]);

        // Login pengguna setelah registrasi
        Auth::login($user);

        session()->flash('success', 'Pendaftaran berhasil!');

        return redirect()->route('login')->with('swal', [
            'title' => 'Registrasi Sukses!',
            'text' => 'Akun Anda berhasil terdaftar. Silakan login.',
            'icon' => 'success'
        ]);
    }

    // Login pengguna
    public function login(Request $request)
    {
        // Validasi input
        $validated = $request->validate([
            'email' => 'required|string|email|max:255',
            'password' => 'required|string|min:8',
        ]);

        // Cek kredensial pengguna
        if (Auth::attempt($validated)) {
            // Jika berhasil login
            return $this->redirectUserBasedOnRole();
        }

        return back()->withErrors(['email' => 'Email atau password salah']);
    }

    // Logout pengguna
    public function logout()
    {
        Auth::logout();

        session()->flash('swal', [
            'title' => 'Anda berhasil logout!',
            'text' => 'Terima kasih telah menggunakan aplikasi kami.',
            'icon' => 'success'
        ]);

        return redirect()->route('login');
    }

    protected function redirectUserBasedOnRole()
    {
        $role = Auth::user()->role;

        switch ($role) {
            case 'admin':
                session()->flash('swal', [
                    'title' => 'Selamat Datang, Admin!',
                    'text' => 'Anda berhasil masuk ke dashboard admin.',
                    'icon' => 'success'
                ]);
                return redirect()->route('admin.dashboard');
            case 'petugas':
                session()->flash('swal', [
                    'title' => 'Selamat Datang, Petugas!',
                    'text' => 'Anda berhasil masuk ke dashboard petugas.',
                    'icon' => 'success'
                ]);
                return redirect()->route('petugas.dashboard');
            case 'masyarakat':
            default:
                session()->flash('swal', [
                    'title' => 'Selamat Datang!',
                    'text' => 'Anda berhasil masuk ke dashboard.',
                    'icon' => 'success'
                ]);
                return redirect()->route('masyarakat.dashboard');
        }
    }
}
