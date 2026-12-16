<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LaporanBulanan extends Model
{
    use HasFactory;
    protected $table = 'laporan_bulanan';
    protected $fillable = ['tutor_id', 'siswa_id', 'bulan', 'tahun', 'judul', 'isi'];

    public function tutor()
    {
        return $this->belongsTo(User::class, 'tutor_id');
    }

    public function siswa()
    {
        return $this->belongsTo(User::class, 'siswa_id');
    }
}