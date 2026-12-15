<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
        Schema::create('akses_key', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('sesi_id');
            $table->string('kode', 10);
            $table->unsignedBigInteger('created_by');
            $table->dateTime('expired_at');
            $table->timestamps();
            
            $table->unique('sesi_id');
            $table->foreign('sesi_id')->references('id')->on('sesi_les')->onDelete('cascade');
            $table->foreign('created_by')->references('id')->on('users')->onDelete('cascade');
        });
    }
    public function down() { Schema::dropIfExists('akses_key'); }
};