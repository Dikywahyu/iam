<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class ActivityInteractionNotification extends Notification
{
    use Queueable;

    protected array $details;

    public function __construct(array $details)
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
            'title'       => $this->details['title'] ?? 'Interaksi Baru pada Campus Activity Feed',
            'message'     => $this->details['message'] ?? '-',
            'url'         => $this->details['url'] ?? route('activity_feed.index'),
            'image'       => $this->details['image'] ?? null,
            'type'        => $this->details['type'] ?? 'info',
            'user_name'   => $this->details['user_name'] ?? 'Rekan Kerja',
            'post_id'     => $this->details['post_id'] ?? null,
            'author_name' => $this->details['author_name'] ?? ($this->details['user_name'] ?? 'Rekan Kerja'),
            'excerpt'     => $this->details['excerpt'] ?? '',
        ];
    }
}
