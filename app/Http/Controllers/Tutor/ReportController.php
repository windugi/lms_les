<?php

namespace App\Http\Controllers\Tutor;

use App\Http\Controllers\Controller;
use App\Models\Grup;
use App\Models\GrupSiswa;
use App\Models\LaporanBulanan;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();

        $query = LaporanBulanan::with('siswa')
            ->where('tutor_id', $user->id)
            ->whereNotNull('siswa_id');

        if ($request->filled('bulan')) {
            $query->where('bulan', $request->bulan);
        }
        if ($request->filled('tahun')) {
            $query->where('tahun', $request->tahun);
        }

        $laporans = $query->orderByDesc('tahun')->orderByDesc('bulan')->paginate(10);
        return view('tutor.report.index', compact('laporans'));
    }

    public function create()
    {
        $user = auth()->user();
        $grupIds = Grup::where('tutor_id', $user->id)->pluck('id');
        $siswas = GrupSiswa::with(['siswa', 'grup'])->whereIn('grup_id', $grupIds)->get();

        return view('tutor.report.create', compact('siswas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'siswa_id' => 'required|exists:users,id',
            'bulan' => 'required|integer|min:1|max:12',
            'tahun' => 'required|integer|min:2020|max:2100',
            'judul' => 'required|string|max:150',
            'isi' => 'required|string',
        ]);

        $exists = LaporanBulanan::where('tutor_id', auth()->id())
            ->where('siswa_id', $request->siswa_id)
            ->where('bulan', $request->bulan)
            ->where('tahun', $request->tahun)
            ->exists();

        if ($exists) {
            return back()->with('error', 'Laporan untuk siswa ini di bulan & tahun tersebut sudah ada.');
        }

        LaporanBulanan::create([
            'tutor_id' => auth()->id(),
            'siswa_id' => $request->siswa_id,
            'bulan' => $request->bulan,
            'tahun' => $request->tahun,
            'judul' => $request->judul,
            'isi' => $request->isi,
        ]);

        return redirect()->route('tutor.report.index')->with('success', 'Laporan siswa berhasil disimpan.');
    }

    public function destroy($id)
    {
        $laporan = LaporanBulanan::where('tutor_id', auth()->id())->findOrFail($id);
        $laporan->delete();
        return redirect()->route('tutor.report.index')->with('success', 'Laporan berhasil dihapus.');
    }
}