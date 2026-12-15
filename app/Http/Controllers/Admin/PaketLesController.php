<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Mapel;
use App\Models\PaketLes;
use Illuminate\Http\Request;

class PaketLesController extends Controller
{
    public function index(Request $request)
    {
        $query = PaketLes::with('mapel');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                ->orWhereHas('mapel', function($q2) use ($search) {
                    $q2->where('nama', 'like', "%{$search}%");
                });
            });
        }

        $pakets = $query->latest()->paginate(10);
        return view('admin.paket.index', compact('pakets'));
    }

    public function create()
    {
        $mapels = Mapel::all();
        return view('admin.paket.create', compact('mapels'));
    }

    public function store(Request $request)
    {
        // Bersihkan titik ribuan dari tarif sebelum validasi & simpan
        $request->merge([
            'tarif' => str_replace('.', '', $request->tarif),
        ]);

        $request->validate([
            'nama' => 'required|string|max:100',
            'mapel_id' => 'required|exists:mapel,id',
            'jumlah_sesi' => 'required|integer|min:1',
            'durasi_menit' => 'required|integer|min:15',
            'tarif' => 'required|numeric|min:0',
            'deskripsi' => 'nullable|string',
            'frekuensi_per_minggu' => 'required|in:1,2',
        ]);

        PaketLes::create($request->all());
        return redirect()->route('paket.index')->with('success', 'Paket Les berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        // Bersihkan titik ribuan dari tarif
        $request->merge([
            'tarif' => str_replace('.', '', $request->tarif),
        ]);

        $request->validate([
            'nama' => 'required|string|max:100',
            'mapel_id' => 'required|exists:mapel,id',
            'jumlah_sesi' => 'required|integer|min:1',
            'durasi_menit' => 'required|integer|min:15',
            'tarif' => 'required|numeric|min:0',
            'deskripsi' => 'nullable|string',
            'frekuensi_per_minggu' => 'required|in:1,2',
        ]);

        $paket = PaketLes::findOrFail($id);
        $paket->update($request->all());
        return redirect()->route('paket.index')->with('success', 'Paket Les berhasil diperbarui.');
    }

    public function edit($id)
    {
        $paket = PaketLes::findOrFail($id);
        $mapels = Mapel::all();
        return view('admin.paket.edit', compact('paket', 'mapels'));
    }

     

        public function destroy($id)
    {
        $paket = PaketLes::findOrFail($id);
        $jumlahGrup = $paket->grup()->count();

        if ($jumlahGrup > 0) {
            return back()->with('error', 'Paket tidak bisa dihapus karena masih digunakan oleh ' . $jumlahGrup . ' grup.');
        }

        $paket->delete();
        return redirect()->route('paket.index')->with('success', 'Paket Les berhasil dihapus.');
    }
}