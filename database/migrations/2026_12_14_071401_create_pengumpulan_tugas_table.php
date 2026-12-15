<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
        Schema::create('pengumpulan_tugas', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('tugas_id');
            $table->unsignedBigInteger('siswa_id');
            $table->string('file_path', 255)->nullable();
            $table->text('catatan_siswa')->nullable();
            $table->dateTime('waktu_kumpul')->nullable();
            $table->decimal('nilai', 5, 2)->nullable();
            $table->text('feedback')->nullable();
            $table->unsignedBigInteger('dinilai_oleh')->nullable();
            $table->dateTime('waktu_dinilai')->nullable();
            $table->timestamps();
            
            $table->unique(['tugas_id', 'siswa_id']);
            $table->foreign('tugas_id')->references('id')->on('tugas')->onDelete('cascade');
            $table->foreign('siswa_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('dinilai_oleh')->references('id')->on('users')->onDelete('set null');
        });
    }
    public function down() { Schema::dropIfExists('pengumpulan_tugas'); }
};