<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Grup;
use App\Models\PaketLes;
use App\Models\User;
use Illuminate\Http\Request;

class GrupController extends Controller
{
    public function index(Request $request)
    {
        $query = Grup::with(['paket.mapel', 'tutor']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                ->orWhereHas('paket', function($q2) use ($search) {
                    $q2->where('nama', 'like', "%{$search}%");
                })
                ->orWhereHas('tutor', function($q2) use ($search) {
                    $q2->where('name', 'like', "%{$search}%");
                });
            });
        }

        $grups = $query->latest()->paginate(10);
        return view('admin.grup.index', compact('grups'));
    }

    public function create()
    {
        $pakets = PaketLes::with('mapel')->get();
        $tutors = User::where('role', 'tutor')->get();
        return view('admin.grup.create', compact('pakets', 'tutors'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:50',
            'paket_id' => 'required|exists:paket_les,id',
            'tutor_id' => 'required|exists:users,id',
            'kapasitas' => 'required|integer|min:1',
            'is_active' => 'nullable|boolean',
            'hari_1' => 'required|in:senin,selasa,rabu,kamis,jumat,sabtu,minggu',
            'hari_2' => 'nullable|in:senin,selasa,rabu,kamis,jumat,sabtu,minggu',
            'jam_mulai' => 'required',
            'jam_selesai' => 'required|after:jam_mulai',
        ]);

        $data = $request->all();
        $data['is_active'] = $request->has('is_active') ? 1 : 0;

        Grup::create($data);
        return redirect()->route('grup.index')->with('success', 'Grup berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $grup = Grup::findOrFail($id);
        $pakets = PaketLes::with('mapel')->get();
        $tutors = User::where('role', 'tutor')->get();
        return view('admin.grup.edit', compact('grup', 'pakets', 'tutors'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required|string|max:50',
            'paket_id' => 'required|exists:paket_les,id',
            'tutor_id' => 'required|exists:users,id',
            'kapasitas' => 'required|integer|min:1',
            'is_active' => 'nullable|boolean',
            'hari_1' => 'required|in:senin,selasa,rabu,kamis,jumat,sabtu,minggu',
            'hari_2' => 'nullable|in:senin,selasa,rabu,kamis,jumat,sabtu,minggu',
            'jam_mulai' => 'required',
            'jam_selesai' => 'required|after:jam_mulai',
        ]);

        $grup = Grup::findOrFail($id);
        $data = $request->all();
        $data['is_active'] = $request->has('is_active') ? 1 : 0;

        $grup->update($data);
        return redirect()->route('grup.index')->with('success', 'Grup berhasil diperbarui.');
    }

       public function destroy($id)
    {
        $grup = Grup::findOrFail($id);
        $jumlahSiswa = $grup->siswa()->count();

        if ($jumlahSiswa > 0) {
            return back()->with('error', 'Grup tidak bisa dihapus karena masih ada ' . $jumlahSiswa . ' siswa terdaftar.');
        }

        $grup->delete();
        return redirect()->route('grup.index')->with('success', 'Grup berhasil dihapus.');
    }
}