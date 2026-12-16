<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('kehadiran_tutor', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('sesi_id');
            $table->unsignedBigInteger('tutor_id');
            $table->enum('status', ['hadir', 'izin', 'sakit', 'alpa'])->default('hadir');
            $table->dateTime('waktu_input')->nullable();
            $table->string('catatan', 255)->nullable();
            $table->timestamps();

            $table->unique(['sesi_id', 'tutor_id']);
            $table->foreign('sesi_id')->references('id')->on('sesi_les')->onDelete('cascade');
            $table->foreign('tutor_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('kehadiran_tutor');
    }
};