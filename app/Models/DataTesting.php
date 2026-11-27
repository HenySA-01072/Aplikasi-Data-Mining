<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DataTesting extends Model
{
    protected $table = 'data_testings';
    protected $guarded = [];

    protected $fillable = [
        'sesi_id',
        'user_id',           // ← BARU: siapa yang mengupload
        'nama_sw',
        'nisn',
        'kelas',
        'usia',
        'pendidikan_orang_tua',
        'pekerjaan_orang_tua',
        'penghasilan_orang_tua',
        'kip',
        'lama_pkl',
        'tempat_pkl',
        'kualifikasi',
        'nilai_akademik',
        'sertifikat',
        'ekstrakurikuler',
        'status_aktivitas_asli',
    ];

    // Relasi ke User (siapa yang mengupload data testing ini)
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Relasi ke SesiPerhitungan
    public function sesi()
    {
        return $this->belongsTo(SesiPerhitungan::class, 'sesi_id');
    }
}
