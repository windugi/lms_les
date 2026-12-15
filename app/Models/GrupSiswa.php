<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GrupSiswa extends Model
{
    use HasFactory;
    protected $table = 'grup_siswa';
    protected $fillable = [
        'grup_id',
        'siswa_id',
        'total_sesi',
        'sesi_terpakai',
        'sesi_pengganti',
        'status',
        'tanggal_batas_aktif', // <-- TAMBAHKAN INI
    ];
    public function grup()
    {
        return $this->belongsTo(Grup::class, 'grup_id');
    }

    public function siswa()
    {
        return $this->belongsTo(User::class, 'siswa_id');
    }

    public function pembayaran()
    {
        return $this->hasMany(Pembayaran::class, 'grup_siswa_id');
    }
}