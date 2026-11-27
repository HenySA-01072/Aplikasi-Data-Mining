<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SesiPerhitungan extends Model
{
    protected $table = 'sesi_perhitungan';

    protected $fillable = [
        'user_id',
        'jumlah_training',
        'jumlah_testing',
        'akurasi',        // ← tambahkan ini
    ];

    protected $casts = [
        'akurasi' => 'decimal:2',   // ← tambahkan ini
    ];

    // Relasi ke User (siapa yang menjalankan sesi)
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function dataTesting()
    {
        return $this->hasMany(DataTesting::class, 'sesi_id');
    }

    public function probabilitasKelas()
    {
        return $this->hasMany(ProbabilitasKelas::class, 'sesi_id');
    }

    public function probabilitasAtribut()
    {
        return $this->hasMany(ProbabilitasAtribut::class, 'sesi_id');
    }

    public function hasilKlasifikasi()
    {
        return $this->hasMany(HasilKlasifikasi::class, 'sesi_id');
    }
}