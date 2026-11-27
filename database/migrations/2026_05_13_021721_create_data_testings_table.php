<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('data_testings', function (Blueprint $table) {
            $table->id();
            $table->string('usia')->nullable();
            $table->string('pendidikan_orang_tua')->nullable();
            $table->string('pekerjaan_orang_tua')->nullable();
            $table->string('penghasilan_orang_tua')->nullable();
            $table->string('kip')->nullable();
            $table->string('lama_pkl')->nullable();
            $table->string('tempat_pkl')->nullable();
            $table->string('kualifikasi')->nullable();
            $table->string('nilai_akademik')->nullable();
            $table->string('sertifikat')->nullable();
            $table->string('ekstrakurikuler')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('data_testings');
    }
};