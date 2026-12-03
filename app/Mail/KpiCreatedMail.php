<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class KpiCreatedMail extends Mailable
{
    use Queueable, SerializesModels;

    public $kpi;
    public $user;

    public function __construct($kpi, $user)
    {
        $this->kpi = $kpi;
        $this->user = $user;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Penilaian KPI Baru - ' . $this->kpi->nama_karyawan,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.kpi_created',
            with: [
                'kpi' => $this->kpi,
                'user' => $this->user,
            ],
        );
    }
}