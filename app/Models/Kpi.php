<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kpi extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected $casts = [
        'tanggal_evaluasi' => 'date',
    ];

    public function photos()
    {
        return $this->hasMany(KpiGaleri::class, 'kpi_id', 'id');
    }
}