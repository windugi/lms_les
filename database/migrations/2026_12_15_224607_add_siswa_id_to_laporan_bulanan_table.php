<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('laporan_bulanan', function (Blueprint $table) {
            $table->unsignedBigInteger('siswa_id')->nullable()->after('tutor_id');
            $table->foreign('siswa_id')->references('id')->on('users')->onDelete('cascade');
            $table->unique(['tutor_id', 'siswa_id', 'bulan', 'tahun'], 'uniq_laporan_per_siswa');
        });
    }

    public function down()
    {
        Schema::table('laporan_bulanan', function (Blueprint $table) {
            $table->dropUnique('uniq_laporan_per_siswa');
            $table->dropForeign(['siswa_id']);
            $table->dropColumn('siswa_id');
        });
    }
};