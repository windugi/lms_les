<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Mapel;
use Illuminate\Http\Request;

class MapelController extends Controller
{
    public function index(Request $request)
    {
        $query = Mapel::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                ->orWhere('kode', 'like', "%{$search}%");
            });
        }

        $mapels = $query->latest()->paginate(10);
        return view('admin.mapel.index', compact('mapels'));
    }

    public function create()
    {
        return view('admin.mapel.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:100|unique:mapel,nama',
            'kode' => 'nullable|string|max:20|unique:mapel,kode',
        ]);

        Mapel::create($request->all());
        return redirect()->route('mapel.index')->with('success', 'Mapel berhasil ditambahkan.');
    }

    public function show($id)
    {
        //
    }

    public function edit($id)
    {
        $mapel = Mapel::findOrFail($id);
        return view('admin.mapel.edit', compact('mapel'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required|string|max:100|unique:mapel,nama,' . $id,
            'kode' => 'nullable|string|max:20|unique:mapel,kode,' . $id,
        ]);

        $mapel = Mapel::findOrFail($id);
        $mapel->update($request->all());
        return redirect()->route('mapel.index')->with('success', 'Mapel berhasil diperbarui.');
    }

        public function destroy($id)
    {
        $mapel = Mapel::findOrFail($id);
        $jumlahPaket = $mapel->paketLes()->count();

        if ($jumlahPaket > 0) {
            return back()->with('error', 'Mapel tidak bisa dihapus karena masih digunakan oleh ' . $jumlahPaket . ' paket les.');
        }

        $mapel->delete();
        return redirect()->route('mapel.index')->with('success', 'Mapel berhasil dihapus.');
    }
}