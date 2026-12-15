<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
        Schema::create('pembayaran', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('grup_siswa_id');
            $table->unsignedBigInteger('paket_id');
            $table->decimal('jumlah', 12, 2);
            $table->enum('metode', ['cash', 'transfer'])->default('cash');
            $table->enum('status', ['lunas', 'pending'])->default('lunas');
            $table->date('tanggal_bayar');
            $table->unsignedBigInteger('dicatat_oleh');
            $table->string('catatan', 255)->nullable();
            $table->timestamps();
            
            $table->foreign('grup_siswa_id')->references('id')->on('grup_siswa')->onDelete('cascade');
            $table->foreign('paket_id')->references('id')->on('paket_les')->onDelete('cascade');
            $table->foreign('dicatat_oleh')->references('id')->on('users')->onDelete('cascade');
        });
    }
    public function down() { Schema::dropIfExists('pembayaran'); }
};