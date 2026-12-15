<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Materi extends Model
{
    use HasFactory;
    protected $table = 'materi';
    protected $fillable = ['sesi_id', 'judul', 'deskripsi', 'tipe', 'file_path', 'link_url'];

    public function sesi()
    {
        return $this->belongsTo(SesiLes::class, 'sesi_id');
    }
}