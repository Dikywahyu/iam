<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;
use App\Models\Sarpras\Pemusnahan; // Pastikan menggunakan model Pemusnahan yang benar
use Illuminate\Support\Facades\Auth;

class NewPemusnahanRequest extends Notification
{
    use Queueable;

    /**
     * Objek Pemusnahan yang baru diinput.
     *
     * @var Pemusnahan
     */
    protected $pemusnahan;

    /**
     * Create a new notification instance.
     */
    public function __construct(Pemusnahan $pemusnahan)
    {
        $this->pemusnahan = $pemusnahan;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        // Kita gunakan channel 'database' agar notifikasi tersimpan di DB (untuk ditampilkan di UI)
        return ['database'];
    }

    /**
     * Get the array representation of the notification for the database.
     *
     * @return array<string, mixed>
     */
    public function toDatabase(object $notifiable): array
    {
        // Asumsi user yang login adalah yang melakukan pemusnahan
        $user_creator = Auth::user();
        $nama_aset = $this->pemusnahan->asetIndividual->kode_unik ?? 'Aset Tidak Diketahui';

        return [
            'title' => 'Permintaan Pemusnahan Baru',
            'message' => 'Aset: ' . $nama_aset . ' <br>oleh ' . ($user_creator->name ?? 'Pengguna') . '.',
            'pemusnahan_id' => $this->pemusnahan->id,
            'pemusnahan_hashid' => $this->pemusnahan->hashid, // Jika Anda menggunakan hashid
            'url' => url('getsarpras/pemusnahan'), // Ganti dengan route yang benar ke detail pemusnahan
        ];
    }
}
