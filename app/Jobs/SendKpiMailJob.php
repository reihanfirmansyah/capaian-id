<?php

namespace App\Jobs;

use App\Mail\KpiCreatedMail;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

class SendKpiMailJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $kpi;
    public $user;

    public function __construct($kpi, $user)
    {
        $this->kpi = $kpi;
        $this->user = $user;
    }

    public function handle(): void
    {
        Mail::to($this->user->email)
            ->send(new KpiCreatedMail($this->kpi, $this->user));
    }
}