<?php

namespace App\Http\Controllers\Tutor;

use App\Http\Controllers\Controller;
use App\Models\SesiLes;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ScheduleController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();

        // Ambil semua grup yang diajar tutor ini
        $grups = \App\Models\Grup::with('paket')
            ->where('tutor_id', $user->id)
            ->orderBy('nama')
            ->get();

        // Filter search
        if ($request->filled('search')) {
            $s = strtolower($request->search);
            $grups = $grups->filter(function($g) use ($s) {
                return stripos($g->nama, $s) !== false ||
                       stripos($g->paket->nama ?? '', $s) !== false;
            })->values();
        }

        // Ambil semua sesi yang diajar tutor (utama/pengganti)
        $allSesi = SesiLes::with(['aksesKey'])
            ->where(function($q) use ($user) {
                $q->where('tutor_id', $user->id)
                  ->orWhere('tutor_pengganti_id', $user->id);
            })
            ->orderBy('pertemuan_ke')
            ->get();

        $groupedSesi = $allSesi->groupBy('grup_id');
        $today = now()->toDateString();

        // Siapkan data tabel per grup (gabungan info sesi)
        $data = $grups->map(function($g) use ($groupedSesi, $today) {
            $sesiGrup = $groupedSesi->get($g->id, collect());
            $hariIni = $sesiGrup->filter(function($s) use ($today) {
                return $s->tanggal === $today;
            })->count();
            $mendatang = $sesiGrup->filter(function($s) use ($today) {
                return $s->tanggal > $today;
            })->count();
            $riwayat = $sesiGrup->filter(function($s) use ($today) {
                return $s->tanggal < $today;
            })->count();

            return [
                'grup' => $g,
                'sesi' => $sesiGrup->values(),
                'hari_ini' => $hariIni,
                'mendatang' => $mendatang,
                'riwayat' => $riwayat,
                'total' => $sesiGrup->count(),
            ];
        });

        // Paginasi manual (10 grup per halaman)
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

        return view('tutor.schedule.index', [
            'data' => $paged,
        ]);
    }
}