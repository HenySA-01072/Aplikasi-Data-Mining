<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::create('data_training', function (Blueprint $table) {
        $table->id();
        $table->string('usia');
        $table->string('pendidikan_orang_tua');
        $table->string('pekerjaan_orang_tua');
        $table->string('penghasilan_orang_tua');
        $table->string('kip');
        $table->string('lama_pkl');
        $table->string('tempat_pkl');
        $table->string('kualifikasi');
        $table->string('nilai_akademik');
        $table->string('sertifikat');
        $table->string('ekstrakurikuler');
        $table->string('status_aktivitas');
        $table->timestamps();
    });
}
};
