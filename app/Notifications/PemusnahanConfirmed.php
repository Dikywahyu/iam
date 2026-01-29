<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;
use App\Models\Sarpras\Pemusnahan;
use Illuminate\Support\Facades\Auth;

class PemusnahanConfirmed extends Notification
{
    use Queueable;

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
        return ['database'];
    }

    /**
     * Get the array representation of the notification for the database.
     *
     * @return array<string, mixed>
     */
    public function toDatabase(object $notifiable): array
    {
        $user_confirmer = Auth::user();
        $nama_aset = $this->pemusnahan->asetIndividual->kode_unik ?? 'Aset Tidak Diketahui';

        return [
            'title' => 'Pemusnahan Aset Dikonfirmasi!',
            'message' => 'Aset (' . $nama_aset . ') telah dikonfirmasi dan<br>statusnya menjadi \'Musnah\' oleh ' . ($user_confirmer->name ?? 'Petugas') . '.',
            'pemusnahan_id' => $this->pemusnahan->id,
            'pemusnahan_hashid' => $this->pemusnahan->hashid,
            'url' => url('getsarpras/pemusnahan'),
            'type' => 'success_pemusnahan', // Tambahkan kunci tipe untuk tampilan yang berbeda
        ];
    }
}
