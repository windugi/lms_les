<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Grup extends Model
{
    use HasFactory;
    protected $table = 'grup';
    protected $fillable = ['paket_id', 'nama', 'tutor_id', 'kapasitas', 'hari_1', 'hari_2', 'jam_mulai', 'jam_selesai', 'is_active'];

    public function paket()
    {
        return $this->belongsTo(PaketLes::class, 'paket_id');
    }

    public function tutor()
    {
        return $this->belongsTo(User::class, 'tutor_id');
    }

    public function siswa()
    {
        return $this->hasMany(GrupSiswa::class, 'grup_id');
    }

    public function sesi()
    {
        return $this->hasMany(SesiLes::class, 'grup_id');
    }
}