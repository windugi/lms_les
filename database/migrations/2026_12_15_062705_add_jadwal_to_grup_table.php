<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // TiDB tidak mendukung AFTER ke kolom yang ditambahkan di ALTER yang sama,
        // jadi setiap kolom ditambahkan dalam statement terpisah.
        Schema::table('grup', function (Blueprint $table) {
            $table->enum('hari_1', ['senin','selasa','rabu','kamis','jumat','sabtu','minggu'])->nullable()->after('kapasitas');
        });
        Schema::table('grup', function (Blueprint $table) {
            $table->enum('hari_2', ['senin','selasa','rabu','kamis','jumat','sabtu','minggu'])->nullable()->after('hari_1');
        });
        Schema::table('grup', function (Blueprint $table) {
            $table->time('jam_mulai')->nullable()->after('hari_2');
        });
        Schema::table('grup', function (Blueprint $table) {
            $table->time('jam_selesai')->nullable()->after('jam_mulai');
        });
    }

    public function down()
    {
        Schema::table('grup', function (Blueprint $table) {
            $table->dropColumn(['hari_1', 'hari_2', 'jam_mulai', 'jam_selesai']);
        });
    }
};