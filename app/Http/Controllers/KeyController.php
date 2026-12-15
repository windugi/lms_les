<?php

namespace App\Http\Controllers;

use App\Models\AksesKey;
use App\Models\SesiLes;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class KeyController extends Controller
{
    public function generate(Request $request, $sesi_id)
    {
        $sesi = SesiLes::findOrFail($sesi_id);
        $user = auth()->user();

        // 1. Proteksi status batal/libur
        if ($sesi->status === 'batal') {
            return back()->with('error', 'Sesi ini berstatus Batal/Libur. Buat sesi tambahan (status Terjadwal) untuk menggantikan sesi ini.');
        }

        // 2. Proteksi role: admin atau tutor yang mengajar sesi ini (utama/pengganti)
        $isAdmin = $user->role === 'admin';
        $isTutorSesi = $user->role === 'tutor' && (
            $sesi->tutor_id == $user->id || $sesi->tutor_pengganti_id == $user->id
        );

        if (!$isAdmin && !$isTutorSesi) {
            abort(403, 'Anda tidak berhak generate key untuk sesi ini.');
        }

        // 3. Generate / reset key
        $key = AksesKey::where('sesi_id', $sesi_id)->first();
        $kode = strtoupper(Str::random(6));
        $expired = Carbon::parse($sesi->tanggal)->endOfDay();

        if ($key) {
            $key->update([
                'kode' => $kode,
                'created_by' => $user->id,
                'expired_at' => $expired,
            ]);
            $pesan = 'Key berhasil di-reset.';
        } else {
            AksesKey::create([
                'sesi_id' => $sesi_id,
                'kode' => $kode,
                'created_by' => $user->id,
                'expired_at' => $expired,
            ]);
            $pesan = 'Key berhasil di-generate.';
        }

        return back()->with('success', $pesan . ' Kode: ' . $kode);
    }
}