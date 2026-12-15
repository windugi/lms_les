<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('grup_siswa', function (Blueprint $table) {
            $table->date('tanggal_batas_aktif')->nullable()->after('status');
        });
    }

    public function down()
    {
        Schema::table('grup_siswa', function (Blueprint $table) {
            $table->dropColumn('tanggal_batas_aktif');
        });
    }
};