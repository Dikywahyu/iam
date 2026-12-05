<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Auth;

class PengajuanCutiNotification extends Notification
{
    use Queueable;

    protected $details;

    /**
     * Create a new notification instance.
     */
    public function __construct($details)
    {
        $this->details = $details;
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
            'title'     => $this->details['title'] ?? 'Sistem Notifikasi',
            'message'   => $this->details['message'] ?? '-',
            'url'       => $this->details['url'] ?? '#',
            'image'     => Auth::user()->avatar ?? ($this->details['image'] ?? null),
            'type'      => $this->details['type'] ?? 'info', 
            'user_name' => Auth::user()->name ?? 'System',
        ];
    }
}