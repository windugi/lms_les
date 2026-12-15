<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pembayaran extends Model
{
    use HasFactory;
    protected $table = 'pembayaran';
    protected $fillable = ['grup_siswa_id', 'paket_id', 'jumlah', 'metode', 'status', 'tanggal_bayar', 'dicatat_oleh', 'catatan'];

    public function grupSiswa()
    {
        return $this->belongsTo(GrupSiswa::class, 'grup_siswa_id');
    }

    public function paket()
    {
        return $this->belongsTo(PaketLes::class, 'paket_id');
    }
}