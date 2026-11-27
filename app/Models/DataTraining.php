<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DataTraining extends Model
{
    protected $table = 'data_training';
    protected $guarded = [];

    protected $fillable = [
        'user_id',               // ← BARU: siapa yang mengupload (menggantikan versi_id)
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
        'status_aktivitas',
    ];

    // Relasi ke User (siapa yang mengupload data training ini)
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
