<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AksesKey extends Model
{
    use HasFactory;
    protected $table = 'akses_key';
    protected $fillable = ['sesi_id', 'kode', 'created_by', 'expired_at'];

    public function sesi()
    {
        return $this->belongsTo(SesiLes::class, 'sesi_id');
    }
}