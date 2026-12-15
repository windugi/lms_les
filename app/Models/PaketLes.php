<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PaketLes extends Model
{
    use HasFactory;
    protected $table = 'paket_les';
    protected $fillable = ['nama', 'mapel_id', 'jumlah_sesi', 'frekuensi_per_minggu', 'durasi_menit', 'tarif', 'deskripsi', 'is_active']; 
    public function mapel()
    {
        return $this->belongsTo(Mapel::class, 'mapel_id');
    }

    public function grup()
    {
        return $this->hasMany(Grup::class, 'paket_id');
    }
}