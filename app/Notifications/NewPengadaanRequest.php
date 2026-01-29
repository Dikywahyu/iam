<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;
use App\Models\Sarpras\Pengadaan; // Asumsi model Pengadaan berada di sini

class NewPengadaanRequest extends Notification
{
    use Queueable;

    protected $pengadaan;

    /**
     * Create a new notification instance.
     */
    public function __construct(Pengadaan $pengadaan)
    {
        $this->pengadaan = $pengadaan;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * Get the array representation of the notification for the database.
     *
     * @return array<string, mixed>
     */
    public function toDatabase(object $notifiable): array
    {
        $itemName = $this->pengadaan->nama_aset ?? 'Aset Baru';
        $user_creator_name = $this->pengadaan->user->name ?? 'Pengguna'; // Asumsi relasi user ada

        return [
            'title' => 'Permintaan Pengadaan Baru',
            'message' => 'Pengajuan pengadaan aset "' . $itemName . '" sejumlah ' . $this->pengadaan->jumlah . '<br> unit telah dibuat oleh ' . $user_creator_name . '.',
            'pengadaan_id' => $this->pengadaan->id,
            'pengadaan_hashid' => $this->pengadaan->hashid, // Asumsi Anda menggunakan hashid
            // Ganti 'sarpras.pengadaan.show' dengan nama route detail pengadaan yang sesuai
            'url' => url('getsarpras/pengadaan'),
        ];
    }
}
