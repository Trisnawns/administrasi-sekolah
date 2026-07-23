<?php

namespace App\Http\Controllers;

use App\Models\Notifikasi;
use Illuminate\Http\Request;

class NotifikasiController extends Controller
{
    // Halaman daftar notifikasi (/notifikasi)
    public function index()
    {
        $notifikasis = Notifikasi::where('user_id', auth()->id())
                                ->latest()
                                ->paginate(15);

        // Tandai semua sebagai dibaca
        Notifikasi::where('user_id', auth()->id())->where('is_read', false)->update(['is_read' => true]);

        return view('notifikasi.index', compact('notifikasis'));
    }

    // Tandai 1 notifikasi dibaca
    public function markAsRead($id)
    {
        $notif = Notifikasi::where('user_id', auth()->id())->findOrFail($id);
        $notif->update(['is_read' => true]);

        if ($notif->link) {
            return redirect($notif->link);
        }

        return redirect()->back();
    }
}