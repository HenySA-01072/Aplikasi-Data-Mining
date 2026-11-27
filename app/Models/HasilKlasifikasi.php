<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HasilKlasifikasi extends Model
{
    protected $table = 'hasil_klasifikasi';

    protected $fillable = [
        'sesi_id',
        'data_testing_id',
        'nama_hasil',
        'nilai_posterior',
    ];

    public function sesi()
    {
        return $this->belongsTo(SesiPerhitungan::class, 'sesi_id');
    }

    public function dataTesting()
    {
        return $this->belongsTo(DataTesting::class, 'data_testing_id');
    }
}