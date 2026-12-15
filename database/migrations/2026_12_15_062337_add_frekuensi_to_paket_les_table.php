<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('paket_les', function (Blueprint $table) {
            $table->tinyInteger('frekuensi_per_minggu')->default(1)->after('jumlah_sesi');
        });
    }

    public function down()
    {
        Schema::table('paket_les', function (Blueprint $table) {
            $table->dropColumn('frekuensi_per_minggu');
        });
    }
};