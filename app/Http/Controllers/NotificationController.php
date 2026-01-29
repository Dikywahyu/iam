<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    //
    public function markAsRead($id)
    {
        // Pastikan user sudah login
        if (auth()->check()) {
            // Ambil notifikasi milik user yang sedang login
            $notification = auth()->user()->notifications()->where('id', $id)->first();

            // Jika notifikasi ditemukan, tandai sebagai sudah dibaca
            if ($notification) {
                $notification->markAsRead();

                // Mengembalikan respons JSON
                return response()->json(['success' => true]);
            }
        }

        // Mengembalikan respons JSON jika gagal
        return response()->json(['success' => false, 'message' => 'Notifikasi tidak ditemukan'], 404);
    }

    /**
     * Tandai semua notifikasi belum terbaca sebagai sudah terbaca.
     */
    public function markAllAsRead()
    {
        // Pastikan user sudah login sebelum melakukan aksi
        if (auth()->check()) {
            // Mengambil semua notifikasi yang belum terbaca milik user dan menandainya sebagai sudah terbaca
            auth()->user()->unreadNotifications->markAsRead();

            // Mengembalikan respons JSON
            return response()->json(['success' => true]);
        }

        return response()->json(['success' => false, 'message' => 'Tidak ada notifikasi untuk ditandai'], 404);
    }
}
