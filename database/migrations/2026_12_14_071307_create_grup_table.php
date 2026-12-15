<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
        Schema::create('grup', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('paket_id');
            $table->string('nama', 50);
            $table->unsignedBigInteger('tutor_id');
            $table->integer('kapasitas')->default(10);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            
            $table->foreign('paket_id')->references('id')->on('paket_les')->onDelete('cascade');
            $table->foreign('tutor_id')->references('id')->on('users')->onDelete('cascade');
        });
    }
    public function down() { Schema::dropIfExists('grup'); }
};