<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
        Schema::create('paket_les', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 100);
            $table->unsignedBigInteger('mapel_id');
            $table->integer('jumlah_sesi')->default(8);
            $table->integer('durasi_menit')->default(90);
            $table->decimal('tarif', 12, 2);
            $table->text('deskripsi')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            
            $table->foreign('mapel_id')->references('id')->on('mapel')->onDelete('cascade');
        });
    }
    public function down() { Schema::dropIfExists('paket_les'); }
};