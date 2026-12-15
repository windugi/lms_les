<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
        Schema::create('tugas', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('sesi_id');
            $table->string('judul', 150);
            $table->text('deskripsi')->nullable();
            $table->dateTime('deadline');
            $table->timestamps();
            
            $table->foreign('sesi_id')->references('id')->on('sesi_les')->onDelete('cascade');
        });
    }
    public function down() { Schema::dropIfExists('tugas'); }
};