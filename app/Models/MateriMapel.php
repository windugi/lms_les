<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MateriMapel extends Model
{
    use HasFactory;
    protected $table = 'materi_mapel';
    protected $fillable = ['mapel_id', 'judul', 'deskripsi', 'tipe', 'file_path', 'link_url', 'uploaded_by'];

    public function mapel()
    {
        return $this->belongsTo(Mapel::class, 'mapel_id');
    }

    public function uploader()
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }
}