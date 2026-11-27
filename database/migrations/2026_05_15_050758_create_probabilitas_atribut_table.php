<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('probabilitas_atribut', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('probabilitas_kelas_id');
            $table->string('nama_atribut');
            $table->string('nilai_atribut');
            $table->integer('jumlah_kasus');
            $table->decimal('probabilitas', 10, 6);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('probabilitas_atribut');
    }
};