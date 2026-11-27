<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('data_testings', function (Blueprint $table) {
            // Kolom ini diisi saat upload testing dengan status_aktivitas,
            // tapi TIDAK dipakai saat prediksi — hanya untuk hitung akurasi.
            $table->string('status_aktivitas_asli')->nullable()->after('ekstrakurikuler');
        });
    }

    public function down(): void
    {
        Schema::table('data_testings', function (Blueprint $table) {
            $table->dropColumn('status_aktivitas_asli');
        });
    }
};