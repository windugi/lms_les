<?php

namespace App\Http\Controllers\Tutor;

use App\Http\Controllers\Controller;
use App\Models\Grup;
use App\Models\KehadiranTutor;
use App\Models\SesiLes;
use Illuminate\Http\Request;

class KehadiranController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();

        // Ambil grup yang diajar tutor
        $grups = Grup::with(['paket'])
            ->where('tutor_id', $user->id)
            ->orderBy('nama')
            ->get();

        // Search
        if ($request->filled('search')) {
            $s = strtolower($request->search);
            $grups = $grups->filter(function($g) use ($s) {
                return stripos($g->nama, $s) !== false ||
                       stripos($g->paket->nama ?? '', $s) !== false;
            })->values();
        }

        // Ambil semua sesi yang diajar tutor (utama/pengganti)
        $allSesi = SesiLes::with(['kehadiran', 'aksesKey'])
            ->where(function($q) use ($user) {
                $q->where('tutor_id', $user->id)
                  ->orWhere('tutor_pengganti_id', $user->id);
            })
            ->orderBy('pertemuan_ke')
            ->get();

        // Kehadiran tutor (absen mengajar)
        $kehadiranTutor = KehadiranTutor::where('tutor_id', $user->id)
            ->get()
            ->keyBy('sesi_id');

        $groupedSesi = $allSesi->groupBy('grup_id');

        $data = $grups->map(function($g) use ($groupedSesi, $kehadiranTutor) {
            $sesiGrup = $groupedSesi->get($g->id, collect());
            $totalSiswaHadir = 0;
            $totalSiswa = 0;
            $tutorHadir = 0;

            foreach ($sesiGrup as $s) {
                $totalSiswaHadir += $s->kehadiran->where('status', 'hadir')->count();
                $totalSiswa += $s->kehadiran->count();
                if (isset($kehadiranTutor[$s->id])) {
                    $tutorHadir++;
                }
            }

            return [
                'grup' => $g,
                'total_sesi' => $sesiGrup->count(),
                'siswa_hadir' => $totalSiswaHadir,
                'total_siswa' => $totalSiswa,
                'tutor_hadir' => $tutorHadir,
                'sesi' => $sesiGrup->values(),
            ];
        });

        // Paginasi manual 10 per halaman
        $perPage = 10;
        $page = $request->get('page', 1);
        $total = $data->count();
        $offset = ($page - 1) * $perPage;
        $paged = new \Illuminate\Pagination\LengthAwarePaginator(
            $data->slice($offset, $perPage)->values(),
            $total,
            $perPage,
            $page,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        return view('tutor.kehadiran.index', [
            'data' => $paged,
            'kehadiranTutor' => $kehadiranTutor,
        ]);
    }

    public function absen($sesi_id)
    {
        $user = auth()->user();
        $sesi = SesiLes::findOrFail($sesi_id);

        if ($sesi->tutor_id != $user->id && $sesi->tutor_pengganti_id != $user->id) {
            abort(403, 'Anda bukan tutor sesi ini.');
        }

        $exists = KehadiranTutor::where('sesi_id', $sesi_id)->where('tutor_id', $user->id)->exists();
        if ($exists) {
            return back()->with('success', 'Anda sudah absen di sesi ini.');
        }

        KehadiranTutor::create([
            'sesi_id' => $sesi_id,
            'tutor_id' => $user->id,
            'status' => 'hadir',
            'waktu_input' => now(),
        ]);

        return back()->with('success', 'Absen mengajar berhasil dicatat.');
    }
}