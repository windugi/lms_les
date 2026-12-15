<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
        Schema::create('sesi_pengganti', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('siswa_id');
            $table->unsignedBigInteger('sesi_alpa_id');
            $table->unsignedBigInteger('sesi_pengganti_id')->nullable();
            $table->enum('status', ['pending', 'terjadwal', 'selesai'])->default('pending');
            $table->timestamps();
            
            $table->foreign('siswa_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('sesi_alpa_id')->references('id')->on('sesi_les')->onDelete('cascade');
            $table->foreign('sesi_pengganti_id')->references('id')->on('sesi_les')->onDelete('set null');
        });
    }
    public function down() { Schema::dropIfExists('sesi_pengganti'); }
};