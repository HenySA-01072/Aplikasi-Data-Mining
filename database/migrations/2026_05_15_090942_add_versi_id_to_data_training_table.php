<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('data_training', function (Blueprint $table) {
            $table->unsignedBigInteger('versi_id')->nullable()->after('id');
            $table->foreign('versi_id')->references('id')->on('data_training_versi')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('data_training', function (Blueprint $table) {
            $table->dropForeign(['versi_id']);
            $table->dropColumn('versi_id');
        });
    }
};