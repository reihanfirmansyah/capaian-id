<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewKpiNotification extends Notification
{
    use Queueable;

    public $kpi;

    public function __construct($kpi)
    {
        $this->kpi = $kpi;
    }

    public function via($notifiable)
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('Notifikasi Admin: Penilaian KPI Baru')
            ->line('Ada data penilaian KPI baru yang telah disimpan.')
            ->line('Karyawan: ' . $this->kpi->nama_karyawan . ' (' . $this->kpi->divisi . ')')
            ->line('Skor KPI: ' . $this->kpi->skor_kpi)
            ->action('Lihat Daftar KPI', url('/capaian/kpi'));
    }
}