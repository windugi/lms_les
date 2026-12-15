<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SesiPengganti extends Model
{
    use HasFactory;
    protected $table = 'sesi_pengganti';
    protected $fillable = ['siswa_id', 'sesi_alpa_id', 'sesi_pengganti_id', 'status'];

    public function siswa()
    {
        return $this->belongsTo(User::class, 'siswa_id');
    }

    public function sesiAlpa()
    {
        return $this->belongsTo(SesiLes::class, 'sesi_alpa_id');
    }

    public function sesiPengganti()
    {
        return $this->belongsTo(SesiLes::class, 'sesi_pengganti_id');
    }
}