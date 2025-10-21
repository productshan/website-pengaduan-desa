<?php
// app/Http/Controllers/NotifikasiController.php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Notifikasi;
use Illuminate\Support\Facades\Auth;

class NotifikasiController extends Controller
{
    public function index()
    {
        $userId = Auth::id();
        $notifikasi = Notifikasi::where('user_id', $userId)->latest()->get();

        return response()->json($notifikasi);
    }

    public function markAsRead($id)
    {
        $notif = Notifikasi::findOrFail($id);
        if ($notif->user_id === Auth::id()) {
            $notif->update(['is_read' => true]);
        }

        return response()->json(['success' => true]);
    }
}
