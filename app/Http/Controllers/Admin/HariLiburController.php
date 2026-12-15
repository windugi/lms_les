<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HariLibur;
use Illuminate\Http\Request;

class HariLiburController extends Controller
{
    public function index(Request $request)
    {
        $query = HariLibur::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('keterangan', 'like', "%{$search}%")
                  ->orWhere('tanggal', 'like', "%{$search}%");
            });
        }

        $liburs = $query->orderBy('tanggal', 'desc')->paginate(10);
        return view('admin.libur.index', compact('liburs'));
    }

    public function create()
    {
        return view('admin.libur.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'tanggal' => 'required|date|unique:hari_libur,tanggal',
            'keterangan' => 'nullable|string|max:150',
        ]);

        HariLibur::create([
            'tanggal' => $request->tanggal,
            'keterangan' => $request->keterangan,
            'sumber' => 'manual',
        ]);

        // SINKRON: ubah sesi terjadwal di tanggal ini jadi batal
        $sesiTerdampak = \App\Models\SesiLes::whereDate('tanggal', $request->tanggal)
            ->where('status', 'terjadwal')
            ->update(['status' => 'batal']);

        return redirect()->route('libur.index')->with('success', 'Hari libur ditambahkan. ' . $sesiTerdampak . ' sesi di tanggal tersebut diubah menjadi Batal/Libur.');
    }

    public function destroy($id)
    {
        $libur = HariLibur::findOrFail($id);
        $tanggal = $libur->tanggal;

        $libur->delete();

        // SINKRON: sesi batal di tanggal ini yang belum ada data terkait -> balik terjadwal
        $sesiBatal = \App\Models\SesiLes::whereDate('tanggal', $tanggal)
            ->where('status', 'batal')
            ->get();

        $dipulihkan = 0;
        foreach ($sesiBatal as $sesi) {
            $adaData = \App\Models\Kehadiran::where('sesi_id', $sesi->id)->exists()
                || \App\Models\AksesKey::where('sesi_id', $sesi->id)->exists()
                || \App\Models\Materi::where('sesi_id', $sesi->id)->exists()
                || \App\Models\Tugas::where('sesi_id', $sesi->id)->exists();

            if (!$adaData) {
                $sesi->update(['status' => 'terjadwal']);
                $dipulihkan++;
            }
        }

        return redirect()->route('libur.index')->with('success', 'Hari libur dihapus. ' . $dipulihkan . ' sesi di tanggal tersebut dipulihkan menjadi Terjadwal.');
    }


}