<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('data_testings', function (Blueprint $table) {
            $table->renameColumn('jurusan', 'kelas');
        });
    }

    public function down(): void
    {
        Schema::table('data_testings', function (Blueprint $table) {
            $table->renameColumn('kelas', 'jurusan');
        });
    }
};