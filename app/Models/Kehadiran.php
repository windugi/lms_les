<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kehadiran extends Model
{
    use HasFactory;
    protected $table = 'kehadiran';
    protected $fillable = ['siswa_id', 'sesi_id', 'tipe_sesi', 'status', 'akses_key_id', 'waktu_input', 'dikoreksi_oleh', 'catatan'];

    public function siswa()
    {
        return $this->belongsTo(User::class, 'siswa_id');
    }

    public function sesi()
    {
        return $this->belongsTo(SesiLes::class, 'sesi_id');
    }
}