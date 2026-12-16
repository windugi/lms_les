<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function admin()
    {
        $totalMapel = \App\Models\Mapel::count();
        $totalPaket = \App\Models\PaketLes::count();
        $totalGrup = \App\Models\Grup::count();
        $totalSiswa = \App\Models\User::where('role', 'siswa')->count();
        $totalTutor = \App\Models\User::where('role', 'tutor')->count();
        $totalSesi = \App\Models\SesiLes::count();
        $totalPembayaran = \App\Models\Pembayaran::where('status', 'lunas')->sum('jumlah');

        // Pembayaran bulan ini vs bulan lalu (untuk % growth)
        $bayarBulanIni = \App\Models\Pembayaran::where('status', 'lunas')
            ->whereMonth('tanggal_bayar', now()->month)
            ->whereYear('tanggal_bayar', now()->year)
            ->sum('jumlah');
        $bayarBulanLalu = \App\Models\Pembayaran::where('status', 'lunas')
            ->whereMonth('tanggal_bayar', now()->subMonth()->month)
            ->whereYear('tanggal_bayar', now()->subMonth()->year)
            ->sum('jumlah');
        $growthBayar = $bayarBulanLalu > 0 ? (($bayarBulanIni - $bayarBulanLalu) / $bayarBulanLalu) * 100 : 0;

        // Data Grafik: Sesi per Status
        $sesiByStatus = [
            'Terjadwal' => \App\Models\SesiLes::where('status', 'terjadwal')->count(),
            'Berlangsung' => \App\Models\SesiLes::where('status', 'berlangsung')->count(),
            'Selesai' => \App\Models\SesiLes::where('status', 'selesai')->count(),
            'Batal' => \App\Models\SesiLes::where('status', 'batal')->count(),
        ];

        // Pembayaran 7 hari terakhir
        $hariLabels = [];
        $hariData = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $hariLabels[] = $date->format('D, d M');
            $hariData[] = (int) \App\Models\Pembayaran::where('status', 'lunas')
                ->whereDate('tanggal_bayar', $date->toDateString())
                ->sum('jumlah');
        }

        // Anggota aktif per grup (top 5)
        $grups = \App\Models\Grup::withCount(['siswa' => function($q) {
            $q->where('status', 'aktif');
        }])->orderByDesc('siswa_count')->limit(5)->get();
        $grupLabels = $grups->pluck('nama')->toArray();
        $grupCounts = $grups->pluck('siswa_count')->toArray();

        // Sesi hari ini
        $sesiHariIni = \App\Models\SesiLes::with(['grup', 'tutorUtama'])
            ->whereDate('tanggal', now()->toDateString())
            ->orderBy('jam_mulai')
            ->get();

        // Recent Pembayaran (5 terakhir)
        $pembayaranTerbaru = \App\Models\Pembayaran::with(['grupSiswa.siswa', 'grupSiswa.grup'])
            ->latest()
            ->limit(5)
            ->get();

        return view('dashboard.admin', compact(
            'totalMapel', 'totalPaket', 'totalGrup', 'totalSiswa', 'totalTutor', 'totalSesi',
            'totalPembayaran', 'bayarBulanIni', 'growthBayar',
            'sesiByStatus', 'hariLabels', 'hariData', 'grupLabels', 'grupCounts',
            'sesiHariIni', 'pembayaranTerbaru'
        ));
    }

    public function tutor()
    {
        $user = auth()->user();
        $grupIds = \App\Models\Grup::where('tutor_id', $user->id)->pluck('id');

        $sesiHariIni = \App\Models\SesiLes::with(['grup.paket', 'tutorUtama'])
            ->where(function($q) use ($user) {
                $q->where('tutor_id', $user->id)
                ->orWhere('tutor_pengganti_id', $user->id);
            })
            ->whereDate('tanggal', now()->toDateString())
            ->orderBy('jam_mulai')
            ->get();

        $totalGrup = \App\Models\Grup::where('tutor_id', $user->id)->count();
        $totalSesi = \App\Models\SesiLes::where('tutor_id', $user->id)
            ->orWhere('tutor_pengganti_id', $user->id)
            ->count();
        $totalSiswa = \App\Models\GrupSiswa::whereIn('grup_id', $grupIds)->count();
        $sesiSelesai = \App\Models\SesiLes::where(function($q) use ($user) {
            $q->where('tutor_id', $user->id)->orWhere('tutor_pengganti_id', $user->id);
        })->where('status', 'selesai')->count();

        return view('dashboard.tutor', compact(
            'sesiHariIni', 'totalGrup', 'totalSesi', 'totalSiswa', 'sesiSelesai'
        ));
    }

   public function siswa()
    {
        $siswaId = auth()->id();
        $grupIds = \App\Models\GrupSiswa::where('siswa_id', $siswaId)->pluck('grup_id');

        $sesiHariIni = \App\Models\SesiLes::with(['grup.paket', 'aksesKey'])
            ->whereIn('grup_id', $grupIds)
            ->whereDate('tanggal', now()->toDateString())
            ->orderBy('jam_mulai')
            ->get();

        $totalSisaSesi = \App\Models\GrupSiswa::where('siswa_id', $siswaId)->sum(\DB::raw('total_sesi - sesi_terpakai'));
        $totalKehadiran = \App\Models\Kehadiran::where('siswa_id', $siswaId)->where('status', 'hadir')->count();
        $totalTugasDikumpul = \App\Models\PengumpulanTugas::where('siswa_id', $siswaId)->count();

        return view('dashboard.siswa', compact(
            'sesiHariIni', 'totalSisaSesi', 'totalKehadiran', 'totalTugasDikumpul'
        ));
    }
}