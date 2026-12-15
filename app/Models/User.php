<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'name', 'email', 'password', 'role', 'nis_nip', 'phone', 'is_active',
    ];

    protected $hidden = [
        'password', 'remember_token',
    ];

    // Relasi: Sebagai Tutor (Grup yang diajar)
    public function grupDiajar()
    {
        return $this->hasMany(Grup::class, 'tutor_id');
    }

    // Relasi: Sebagai Siswa (Grup yang diikuti)
    public function grupDiikuti()
    {
        return $this->hasMany(GrupSiswa::class, 'siswa_id');
    }
}