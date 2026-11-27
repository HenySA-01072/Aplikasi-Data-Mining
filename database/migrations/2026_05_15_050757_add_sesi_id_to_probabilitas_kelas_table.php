<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('probabilitas_kelas', function (Blueprint $table) {
            $table->unsignedBigInteger('sesi_id')->nullable()->after('id');
        });
    }

    public function down(): void
    {
        Schema::table('probabilitas_kelas', function (Blueprint $table) {
            $table->dropColumn('sesi_id');
        });
    }
};