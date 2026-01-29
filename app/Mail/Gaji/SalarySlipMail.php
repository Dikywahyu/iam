<?php

namespace App\Mail\Gaji;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

use App\Models\Gaji\Employee;
use App\Models\Gaji\PayrollPeriod;
// use Barryvdh\DomPDF\Facade\Pdf; // Tidak perlu di-import/digunakan untuk sementara

class SalarySlipMail extends Mailable
{
    use Queueable, SerializesModels;

    public $employee;
    public $period;

    /**
     * Create a new message instance.
     */
    public function __construct(Employee $employee, PayrollPeriod $period)
    {
        $this->employee = $employee;
        $this->period = $period;
    }
    
    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "Informasi Gaji Periode {$this->period->name}",
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        // Ganti dengan view yang berisi teks "Halo" dan tombol/link
        return new Content(
            markdown: 'gaji.emails.salary_slip_simple', // Contoh menggunakan Markdown view
            with: [
                'url' => 'https://s.cwcu.ac.id/gaji/'.$this->period->hashid.'/'.$this->employee->hashid.'/cetak', 
            ],
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return []; // Lampiran dikosongkan untuk sementara
    }
}