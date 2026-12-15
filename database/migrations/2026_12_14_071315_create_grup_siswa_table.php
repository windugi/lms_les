<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
        Schema::create('grup_siswa', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('grup_id');
            $table->unsignedBigInteger('siswa_id');
            $table->integer('total_sesi')->default(0);
            $table->integer('sesi_terpakai')->default(0);
            $table->integer('sesi_pengganti')->default(0);
            $table->enum('status', ['aktif', 'selesai', 'berhenti'])->default('aktif');
            $table->timestamps();
            
            $table->unique(['grup_id', 'siswa_id']);
            $table->foreign('grup_id')->references('id')->on('grup')->onDelete('cascade');
            $table->foreign('siswa_id')->references('id')->on('users')->onDelete('cascade');
        });
    }
    public function down() { Schema::dropIfExists('grup_siswa'); }
};