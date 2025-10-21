<?php
// app/Http/Controllers/UserController.php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    // Menampilkan halaman daftar pengguna
    public function index()
    {
        $users = User::where('role', ["petugas"])->get(); // Mengambil semua data pengguna
        return view('admin.users.index', compact('users'));
    }
   

    // Menampilkan halaman form untuk menambahkan pengguna baru
    public function create()
    {
        return view('admin.users.create');
    }

    // Menyimpan data pengguna baru
    public function store(Request $request)
    {
        // Validasi data
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'phone' => 'required|string|max:15', // Validasi phone, bisa disesuaikan dengan panjang maksimal
            'role' => 'required|in:admin,petugas', // Validasi role hanya boleh 'admin' atau 'petugas'
            'password' =>  'required|string',
            'alamat' => 'required|string|max:255',
            'nik' => 'required|string|max:255',
        ]);

        // Menyimpan data pengguna baru
        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'role' => $request->role,  // Menyimpan nilai role
            'password' => Hash::make($request->password), // Enkripsi password
            'alamat' => $validated['alamat'],
            'nik' => $validated['nik'],
        ]);
        return redirect()->route('users.index')->with('success', 'User berhasil ditambahkan.');
    }

    // Menampilkan halaman form untuk mengedit pengguna
    public function edit($id)
    {
        $user = User::findOrFail($id);
        return view('admin.users.edit', compact('user'));
    }

    // Mengupdate data pengguna
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
            'phone' => 'required|string|max:15',
            'role' => 'required|in:admin,petugas',
            'password' => 'nullable|string', // Password opsional
            'alamat' => 'required|string|max:255',
            'nik' => 'required|string|max:255',
        ]);

        $user = User::findOrFail($id); // Menemukan user berdasarkan ID

        // Update data pengguna tanpa password jika tidak ada perubahan password
        $user->name = $request->name;
        $user->email = $request->email;
        $user->phone = $request->phone;
        $user->role = $request->role;
        $user->alamat = $request->alamat;
        $user->nik = $request->nik;
        // Jika ada input password baru, enkripsi dan simpan
        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save(); // Simpan perubahan
        return redirect()->route('users.index')->with('success', 'User berhasil diperbarui.');
    }

    // Menghapus data pengguna
    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();
        return redirect()->route('users.index')->with('success', 'User berhasil dihapus.');
    }
}
