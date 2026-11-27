<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('probabilitas_kelas', function (Blueprint $table) {
            $table->id();
            $table->string('nama_kelas');       // contoh: "Aktif", "Tidak Aktif"
            $table->integer('jumlah');           // jumlah data kelas ini
            $table->integer('total_data');       // total seluruh data training
            $table->decimal('p_c', 10, 6);      // P(C) = jumlah / total_data
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('probabilitas_kelas');
    }
};