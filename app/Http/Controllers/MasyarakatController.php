<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;


class MasyarakatController extends Controller
{
    public function index()
    {
        return view('masyarakat.dashboard');
    }
    public function edit()
    {
        // Mengambil data admin yang sedang login
        $admin = Auth::user();
        
        // Mengembalikan view dengan data admin
        return view('masyarakat.profile.edit', compact('admin'));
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
        ]);

        // Mengambil data admin yang sedang login
        $admin = Auth::user();
        
        // Mengupdate data admin
        $admin->name = $request->name;
        $admin->email = $request->email;
        $admin->phone = $request->phone;

        // Jika password diisi, update password
        if ($request->password) {
            $admin->password = Hash::make($request->password);
        }

        // Simpan perubahan
        $admin->save();

        // Redirect ke halaman profil dengan pesan sukses
        return redirect()->route('masyarakat.profile.edit')->with('success', 'Profile updated successfully.');
    }
}
