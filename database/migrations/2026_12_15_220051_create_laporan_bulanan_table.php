<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('laporan_bulanan', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('tutor_id');
            $table->tinyInteger('bulan'); // 1-12
            $table->year('tahun');
            $table->string('judul', 150);
            $table->text('isi');
            $table->timestamps();

            $table->unique(['tutor_id', 'bulan', 'tahun']);
            $table->foreign('tutor_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('laporan_bulanan');
    }
};