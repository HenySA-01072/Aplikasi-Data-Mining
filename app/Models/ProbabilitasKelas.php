<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProbabilitasKelas extends Model
{
    protected $table = 'probabilitas_kelas';

    protected $fillable = [
        'sesi_id',      // ← FIX: ditambahkan agar sesi_id tersimpan saat create()
        'nama_kelas',
        'jumlah',
        'total_data',
        'p_c',
    ];

    // Relasi ke SesiPerhitungan
    public function sesi()
    {
        return $this->belongsTo(SesiPerhitungan::class, 'sesi_id');
    }
}