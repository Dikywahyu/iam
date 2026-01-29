<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;
use App\Models\Liputan\Berita; // Asumsi model Berita

class NewBeritaPost extends Notification
{
    use Queueable;

    /**
     * Objek Berita yang baru diinput.
     *
     * @var Berita
     */
    protected $berita;

    /**
     * Create a new notification instance.
     */
    public function __construct(Berita $berita)
    {
        $this->berita = $berita;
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
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toDatabase(object $notifiable): array
    {
        return [
            'title' => 'Berita Baru!',
            'message' => 'Berita baru telah ditambahkan oleh ' . $this->berita->user->name . '.',
            'berita_id' => $this->berita->id,
            'slug' => $this->berita->slug ?? null, // Asumsi ada kolom slug
        ];
    }
}
