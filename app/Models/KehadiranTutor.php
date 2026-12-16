<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KehadiranTutor extends Model
{
    use HasFactory;
    protected $table = 'kehadiran_tutor';
    protected $fillable = ['sesi_id', 'tutor_id', 'status', 'waktu_input', 'catatan'];

    public function sesi()
    {
        return $this->belongsTo(SesiLes::class, 'sesi_id');
    }

    public function tutor()
    {
        return $this->belongsTo(User::class, 'tutor_id');
    }
}