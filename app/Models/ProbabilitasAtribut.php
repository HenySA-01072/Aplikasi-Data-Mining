<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProbabilitasAtribut extends Model
{
    protected $table = 'probabilitas_atribut';

    protected $fillable = [
        'sesi_id',
        'nama_atribut',
        'nilai_atribut',
        'jumlah_kasus',
        'probabilitas',
    ];

    public function sesi()
    {
        return $this->belongsTo(SesiPerhitungan::class, 'sesi_id');
    }
}