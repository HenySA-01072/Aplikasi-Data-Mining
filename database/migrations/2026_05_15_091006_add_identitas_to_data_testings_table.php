<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('data_testings', function (Blueprint $table) {
            $table->string('nama_sw')->nullable()->after('sesi_id');
            $table->string('nisn')->nullable()->after('nama_sw');
            $table->string('kelas')->nullable()->after('nisn'); // ← diganti dari jurusan
        });
    }

    public function down(): void
    {
        Schema::table('data_testings', function (Blueprint $table) {
            $table->dropColumn(['nama_sw', 'nisn', 'kelas']);
        });
    }
};