<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sesi_perhitungan', function (Blueprint $table) {
            $table->unsignedBigInteger('versi_training_id')->nullable()->after('user_id');
            $table->foreign('versi_training_id')->references('id')->on('data_training_versi')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('sesi_perhitungan', function (Blueprint $table) {
            $table->dropForeign(['versi_training_id']);
            $table->dropColumn('versi_training_id');
        });
    }
};