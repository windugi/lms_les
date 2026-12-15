<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
        Schema::create('materi', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('sesi_id');
            $table->string('judul', 150);
            $table->text('deskripsi')->nullable();
            $table->enum('tipe', ['file', 'video', 'link'])->default('file');
            $table->string('file_path', 255)->nullable();
            $table->string('link_url', 255)->nullable();
            $table->timestamps();
            
            $table->foreign('sesi_id')->references('id')->on('sesi_les')->onDelete('cascade');
        });
    }
    public function down() { Schema::dropIfExists('materi'); }
};