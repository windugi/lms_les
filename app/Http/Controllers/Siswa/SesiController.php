<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\GrupSiswa;
use App\Models\Kehadiran;
use App\Models\SesiLes;
use Illuminate\Http\Request;

class SesiController extends Controller
{
    public function index(Request $request)
    {
        $siswaId = auth()->id();

        // Ambil grup yang diikuti siswa
        $grupSiswas = \App\Models\GrupSiswa::with('grup.paket')
            ->where('siswa_id', $siswaId)
            ->get();

        $grupIds = $grupSiswas->pluck('grup_id');

        // Semua sesi di grup siswa
        $allSesi = SesiLes::with(['aksesKey', 'tutorUtama'])
            ->whereIn('grup_id', $grupIds)
            ->orderBy('pertemuan_ke')
            ->get();

        // Kehadiran siswa
        $kehadiran = Kehadiran::where('siswa_id', $siswaId)->get()->keyBy('sesi_id');

        $grouped = $allSesi->groupBy('grup_id');

        $data = $grupSiswas->map(function($gs) use ($grouped, $kehadiran) {
            $sesiGrup = $grouped->get($gs->grup_id, collect());
            $hadir = 0;
            foreach ($sesiGrup as $s) {
                if (isset($kehadiran[$s->id])) $hadir++;
            }
            return [
                'grup' => $gs->grup,
                'total_sesi' => $sesiGrup->count(),
                'hadir' => $hadir,
                'sisa_sesi' => $gs->total_sesi - $gs->sesi_terpakai,
                'total_paket' => $gs->total_sesi,
                'sesi' => $sesiGrup->values(),
            ];
        });

        // Search by nama grup / paket
        if ($request->filled('search')) {
            $s = strtolower($request->search);
            $data = $data->filter(function($row) use ($s) {
                return stripos($row['grup']->nama ?? '', $s) !== false ||
                    stripos($row['grup']->paket->nama ?? '', $s) !== false;
            })->values();
        }

        // Paginasi manual 10 grup per halaman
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

        return view('siswa.sesi.index', [
            'data' => $paged,
            'kehadiran' => $kehadiran,
        ]);
    }

    public function buka($sesi_id)
    {
        $siswaId = auth()->id();
        $sesi = SesiLes::with(['aksesKey', 'grup.paket', 'tutorUtama'])->findOrFail($sesi_id);

        $anggota = GrupSiswa::where('grup_id', $sesi->grup_id)->where('siswa_id', $siswaId)->first();
        if (!$anggota) abort(403, 'Anda bukan anggota grup sesi ini.');

        if ($sesi->status === 'batal') {
            return redirect()->route('siswa.sesi.index')->with('error', 'Sesi ini libur/batal.');
        }

        if (!$sesi->aksesKey || now()->gt($sesi->aksesKey->expired_at)) {
            return redirect()->route('siswa.sesi.index')->with('error', 'Key untuk sesi ini belum tersedia atau sudah kedaluwarsa.');
        }

        $sisa = $anggota->total_sesi - $anggota->sesi_terpakai;
        if ($sisa <= 0) {
            return redirect()->route('siswa.sesi.index')->with('error', 'Sisa sesi Anda habis. Silakan lakukan pembayaran.');
        }

        $sudahHadir = Kehadiran::where('siswa_id', $siswaId)->where('sesi_id', $sesi->id)->exists();
        if (!$sudahHadir) {
            Kehadiran::create([
                'siswa_id' => $siswaId,
                'sesi_id' => $sesi->id,
                'tipe_sesi' => 'reguler',
                'status' => 'hadir',
                'akses_key_id' => $sesi->aksesKey->id,
                'waktu_input' => now(),
            ]);
            $anggota->increment('sesi_terpakai');
        }

        return redirect()->route('siswa.sesi.materi', $sesi->id);
    }

    public function materi($sesi_id)
    {
        $siswaId = auth()->id();
        $sesi = SesiLes::with(['aksesKey', 'materi.tugas', 'grup.paket', 'tutorUtama'])->findOrFail($sesi_id);

        $hadir = Kehadiran::where('siswa_id', $siswaId)->where('sesi_id', $sesi->id)->exists();
        if (!$hadir) {
            return redirect()->route('siswa.sesi.index')->with('error', 'Silakan check-in terlebih dahulu.');
        }

        return view('siswa.sesi.materi', compact('sesi'));
    }
}