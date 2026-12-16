<?php

namespace App\Http\Controllers\Tutor;

use App\Http\Controllers\Controller;
use App\Models\Grup;
use App\Models\GrupSiswa;
use Illuminate\Http\Request;

class SiswaController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
        $grupIds = Grup::where('tutor_id', $user->id)->pluck('id');

        $query = GrupSiswa::with(['siswa', 'grup'])
            ->whereIn('grup_id', $grupIds);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->whereHas('siswa', function($q2) use ($search) {
                    $q2->where('name', 'like', "%{$search}%")
                       ->orWhere('nis_nip', 'like', "%{$search}%");
                })->orWhereHas('grup', function($q2) use ($search) {
                    $q2->where('nama', 'like', "%{$search}%");
                });
            });
        }

        $anggota = $query->latest()->paginate(10);
        return view('tutor.siswa.index', compact('anggota'));
    }
}