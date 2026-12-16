<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Grup;
use App\Models\SesiLes;
use App\Models\User;
use Illuminate\Http\Request;
use App\Models\Kehadiran;
use App\Models\AksesKey;
use App\Models\Materi;
use App\Models\Tugas;
use App\Models\SesiPengganti;
use Illuminate\Database\QueryException;

class SesiLesController extends Controller
{
    public function index(Request $request)
    {
        $query = Grup::with(['paket.mapel', 'tutor', 'sesi'])
            ->whereHas('sesi'); // hanya grup yang sudah punya sesi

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

        $grups = $query->orderBy('nama')->paginate(10);
        return view('admin.sesi.index', compact('grups'));
    }
    public function create()
    {
        $grups = Grup::with('paket')->where('is_active', 1)->get();
        $tutors = User::where('role', 'tutor')->get();
        return view('admin.sesi.create', compact('grups', 'tutors'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'grup_id' => 'required|exists:grup,id',
            'tutor_id' => 'required|exists:users,id',
            'tutor_pengganti_id' => 'nullable|exists:users,id',
            'pertemuan_ke' => 'required|integer|min:1',
            'tanggal' => 'required|date',
            'jam_mulai' => 'required',
            'jam_selesai' => 'required|after:jam_mulai',
        ]);

        $data = $request->all();
        if (empty($data['tutor_pengganti_id'])) {
            $data['tutor_pengganti_id'] = null;
        }

        try {
            SesiLes::create($data);
        } catch (QueryException $e) {
            // Cek apakah error karena duplikat (kode 23000 / 1062)
            if ($e->getCode() == 23000) {
                return back()->withInput()->with('error', 'Pertemuan ke-' . $request->pertemuan_ke . ' untuk grup ini sudah ada. Gunakan nomor pertemuan lain atau edit sesi yang sudah ada.');
            }
            throw $e; // error lain tetap dilempar
        }

        return redirect()->route('sesi.index')->with('success', 'Sesi Les berhasil ditambahkan.');
    }
    public function show($id)
    {
        $sesi = SesiLes::with([
            'grup.paket', 'tutorUtama', 'tutorPengganti',
            'aksesKey', 'kehadiran.siswa', 'materi'
        ])->findOrFail($id);

        $user = auth()->user();

        // Proteksi akses
        if ($user->role === 'tutor') {
            if ($sesi->tutor_id != $user->id && $sesi->tutor_pengganti_id != $user->id) {
                abort(403, 'Anda bukan tutor sesi ini.');
            }
        } elseif ($user->role === 'siswa') {
            // Nanti: cek anggota grup + kehadiran
            abort(403, 'Akses siswa belum diaktifkan.');
        }

        $anggota = \App\Models\GrupSiswa::with('siswa')
            ->where('grup_id', $sesi->grup_id)
            ->get();

        $kehadiranTutor = \App\Models\KehadiranTutor::where('sesi_id', $sesi->id)
            ->where('tutor_id', $user->id)
            ->first();

        return view('admin.sesi.show', compact('sesi', 'anggota', 'kehadiranTutor'));
    }
    public function update(Request $request, $id)
    {
        $request->validate([
            'grup_id' => 'required|exists:grup,id',
            'tutor_id' => 'required|exists:users,id',
            'tutor_pengganti_id' => 'nullable|exists:users,id',
            'pertemuan_ke' => 'required|integer|min:1',
            'tanggal' => 'required|date',
            'jam_mulai' => 'required',
            'jam_selesai' => 'required|after:jam_mulai',
            'status' => 'required|in:terjadwal,berlangsung,selesai,batal',
        ]);

        $sesi = SesiLes::findOrFail($id);
        $data = $request->all();
        if (empty($data['tutor_pengganti_id'])) {
            $data['tutor_pengganti_id'] = null;
        }

        try {
            $sesi->update($data);
        } catch (QueryException $e) {
            if ($e->getCode() == 23000) {
                return back()->withInput()->with('error', 'Pertemuan ke-' . $request->pertemuan_ke . ' untuk grup ini sudah ada. Gunakan nomor pertemuan lain.');
            }
            throw $e;
        }

        return redirect()->route('sesi.index')->with('success', 'Sesi Les berhasil diperbarui.');
    }
    public function edit($id)
    {
        $sesi = SesiLes::findOrFail($id);
        $grups = Grup::with('paket')->where('is_active', 1)->get();
        $tutors = User::where('role', 'tutor')->get();
        return view('admin.sesi.edit', compact('sesi', 'grups', 'tutors'));
    }


    public function destroy($id)
    {
        $sesi = SesiLes::findOrFail($id);

        // Cek relasi: kehadiran, key, materi, tugas, sesi pengganti
        $adaKehadiran = Kehadiran::where('sesi_id', $id)->exists();
        $adaKey = AksesKey::where('sesi_id', $id)->exists();
        $adaMateri = Materi::where('sesi_id', $id)->exists();
        $adaTugas = Tugas::where('sesi_id', $id)->exists();
        $adaPengganti = SesiPengganti::where('sesi_alpa_id', $id)
            ->orWhere('sesi_pengganti_id', $id)
            ->exists();

        if ($adaKehadiran || $adaKey || $adaMateri || $adaTugas || $adaPengganti) {
            return back()->with('error', 'Sesi tidak bisa dihapus karena sudah memiliki data (kehadiran/key/materi/tugas/pengganti).');
        }

        $sesi->delete();
        return back()->with('success', 'Sesi berhasil dihapus.');
    }
}