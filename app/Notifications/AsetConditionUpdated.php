<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;
use App\Models\Sarpras\AsetIndividual; // Asumsi model AsetIndividual

class AsetConditionUpdated extends Notification
{
    use Queueable;

    protected $aset;
    protected $newCondition;

    /**
     * Create a new notification instance.
     */
    public function __construct(AsetIndividual $aset, string $newCondition)
    {
        $this->aset = $aset;
        $this->newCondition = $newCondition;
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
        $asetName = $this->aset->nama_aset ?? 'Aset Individual';

        return [
            'title' => 'Aset Rusak: ' . $this->newCondition,
            'message' => "Kondisi aset {$asetName} ({$this->aset->kode_unik}) <br>telah diperbarui menjadi **{$this->newCondition}**. <br>Mohon tindak lanjuti.",
            'aset_id' => $this->aset->id,
            'aset_hashid' => $this->aset->hashid, // Asumsi AsetIndividual menggunakan hashid
            'condition' => $this->newCondition,
            // Ganti 'sarpras.aset.edit' dengan route yang mengarah ke form edit atau detail aset
            'url' => url('getsarpras/perbaikan'),
            'type' => 'condition_warning', // Kunci unik untuk frontend
        ];
    }
}
