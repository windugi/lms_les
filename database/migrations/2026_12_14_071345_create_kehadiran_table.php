<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
        Schema::create('kehadiran', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('siswa_id');
            $table->unsignedBigInteger('sesi_id');
            $table->enum('tipe_sesi', ['reguler', 'pengganti'])->default('reguler');
            $table->enum('status', ['hadir', 'izin', 'sakit', 'alpa'])->default('hadir');
            $table->unsignedBigInteger('akses_key_id')->nullable();
            $table->dateTime('waktu_input')->nullable();
            $table->unsignedBigInteger('dikoreksi_oleh')->nullable();
            $table->string('catatan', 255)->nullable();
            $table->timestamps();
            
            $table->unique(['siswa_id', 'sesi_id']);
            $table->foreign('siswa_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('sesi_id')->references('id')->on('sesi_les')->onDelete('cascade');
            $table->foreign('akses_key_id')->references('id')->on('akses_key')->onDelete('set null');
            $table->foreign('dikoreksi_oleh')->references('id')->on('users')->onDelete('set null');
        });
    }
    public function down() { Schema::dropIfExists('kehadiran'); }
};