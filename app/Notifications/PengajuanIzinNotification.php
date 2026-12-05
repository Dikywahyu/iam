<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Auth;

class PengajuanIzinNotification extends Notification
{
    use Queueable;

    protected $details;

    public function __construct($details)
    {
        $this->details = $details;
    }

    public function via(object $notifiable): array
    {
        return ['database']; 
    }

    public function toDatabase(object $notifiable): array
    {
        return [
            'title'     => $this->details['title'] ?? 'Sistem Notifikasi Izin',
            'message'   => $this->details['message'] ?? '-',
            'url'       => $this->details['url'] ?? '#',
            'image'     => Auth::user()->avatar ?? ($this->details['image'] ?? null),
            'type'      => $this->details['type'] ?? 'info', 
            'user_name' => Auth::user()->name ?? 'System',
        ];
    }
}