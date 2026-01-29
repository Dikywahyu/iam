<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;
use App\Models\Sarpras\Pengadaan; // Asumsi model Pengadaan
use Illuminate\Support\Facades\Auth;

class PengadaanStatusUpdated extends Notification
{
    use Queueable;

    protected $pengadaan;
    protected $oldStatus;
    protected $newStatus;

    public function __construct(Pengadaan $pengadaan, string $oldStatus, string $newStatus)
    {
        $this->pengadaan = $pengadaan;
        $this->oldStatus = $oldStatus;
        $this->newStatus = $newStatus;
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toDatabase(object $notifiable): array
    {
        $itemName = $this->pengadaan->nama_aset;
        $user_updater = Auth::user()->name ?? 'Petugas Sarpras';

        $title = 'Status Pengadaan Diperbarui';
        $message = "Pengadaan aset \"{$itemName}\"<br> telah diubah statusnya dari '{$this->oldStatus}'<br> menjadi '{$this->newStatus}' oleh {$user_updater}.";
        $iconClass = 'ti ti-bell-ringing text-info fs-6'; // Default info

        if ($this->newStatus === 'Selesai') {
            $title = 'Pengadaan Selesai & Aset Tercatat!';
            $message = "Pengadaan aset \"{$itemName}\" telah selesai.<br> Aset/Stok telah berhasil dicatat.";
            $iconClass = 'ti ti-circle-check text-success fs-6';
        } elseif ($this->newStatus === 'Ditolak') {
            $title = 'Pengadaan Ditolak';
            $message = "Pengajuan pengadaan aset \"{$itemName}\"<br> telah Ditolak oleh {$user_updater}.";
            $iconClass = 'ti ti-circle-x text-danger fs-6';
        }

        return [
            'title' => $title,
            'message' => $message,
            'pengadaan_id' => $this->pengadaan->id,
            'pengadaan_hashid' => $this->pengadaan->hashid,
            'new_status' => $this->newStatus,
            'icon_class' => $iconClass, // Digunakan di frontend untuk ikon
            'url' => url('getsarpras/pengadaan'),
        ];
    }
}
