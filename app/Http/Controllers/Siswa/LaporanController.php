<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\LaporanBulanan;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $siswaId = auth()->id();
        $query = LaporanBulanan::with('tutor')->where('siswa_id', $siswaId);

        if ($request->filled('bulan')) {
            $query->where('bulan', $request->bulan);
        }
        if ($request->filled('tahun')) {
            $query->where('tahun', $request->tahun);
        }

        $laporans = $query->orderByDesc('tahun')->orderByDesc('bulan')->paginate(10);
        return view('siswa.laporan.index', compact('laporans'));
    }
}