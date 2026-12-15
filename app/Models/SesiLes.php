<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SesiLes extends Model
{
    use HasFactory;
    protected $table = 'sesi_les';
    protected $fillable = ['grup_id', 'tutor_id', 'tutor_pengganti_id', 'pertemuan_ke', 'tanggal', 'jam_mulai', 'jam_selesai', 'status'];

    public function grup()
    {
        return $this->belongsTo(Grup::class, 'grup_id');
    }

    public function tutorUtama()
    {
        return $this->belongsTo(User::class, 'tutor_id');
    }

    public function tutorPengganti()
    {
        return $this->belongsTo(User::class, 'tutor_pengganti_id');
    }

    public function aksesKey()
    {
        return $this->hasOne(AksesKey::class, 'sesi_id');
    }

    public function materi()
    {
        return $this->hasMany(Materi::class, 'sesi_id');
    }

    public function kehadiran()
    {
        return $this->hasMany(Kehadiran::class, 'sesi_id');
    }
}