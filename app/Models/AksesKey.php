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

    public static function ensureForSesi($sesi)
    {
        if ($sesi->aksesKey) return $sesi->aksesKey;

        $waktuSesi = \Carbon\Carbon::parse($sesi->tanggal . ' ' . $sesi->jam_mulai)->subMinutes(30);
        if (now()->gte($waktuSesi)) {
            return self::create([
                'sesi_id' => $sesi->id,
                'kode' => strtoupper(\Illuminate\Support\Str::random(6)),
                'created_by' => $sesi->tutor_id,
                'expired_at' => \Carbon\Carbon::parse($sesi->tanggal)->endOfDay(),
            ]);
        }
        return null;
    }
}