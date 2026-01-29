<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\User;

class NewUserRegistered extends Notification
{
    use Queueable;
    /**
     * Objek user yang baru terdaftar.
     *
     * @var User
     */
    protected $newUser;
    /**
     * Create a new notification instance.
     */
    public function __construct(User $newUser)
    {
        //
        $this->newUser = $newUser;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database']; // Ubah channel di sini
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toDatabase(object $notifiable): array
    {
        return [
            // Gunakan properti $this->newUser untuk mengambil nama user yang baru terdaftar
            'message' => 'New User ' . $this->newUser->name,
            'user_id' => $this->newUser->id,
            'email' => $this->newUser->email,
        ];
    }
}
