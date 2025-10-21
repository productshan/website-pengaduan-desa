<?php

namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class PenggunaController extends Controller
{
    public function index()
    {
        $users = User::whereNotIn('role', ["admin", "petugas"])->get(); // Mengambil semua data pengguna
        return view('admin.users.pengguna', compact('users'));
  
    }
    public function destroy($id)
    {
        $user = User::findOrFail($id);
        if ($user) {
            $user->delete();

            // Redirect setelah menghapus dengan pesan sukses
            return redirect()->route('masyarakat.index')->with('success', 'User deleted successfully');
        } else {
            // Jika pengguna tidak ditemukan
            return redirect()->route('masyarakat.index')->with('error', 'User not found');
        }
    }
    
}
