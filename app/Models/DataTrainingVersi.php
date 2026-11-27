<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DataTrainingVersi extends Model
{
    protected $table = 'data_training_versi';

    protected $fillable = [
        'user_id',
        'keterangan',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function dataTraining()
    {
        return $this->hasMany(DataTraining::class, 'versi_id');
    }

    public function sesiPerhitungan()
    {
        return $this->hasMany(SesiPerhitungan::class, 'versi_training_id');
    }
}