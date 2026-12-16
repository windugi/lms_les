<?php

namespace App\Http\Controllers;

use App\Models\Materi;
use App\Models\SesiLes;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MateriController extends Controller
{
   public function store(Request $request, $sesi_id)
    {
        // Hanya Admin
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Hanya admin yang dapat menambahkan materi.');
        }

        $request->validate([
            'judul' => 'required|string|max:150',
            'deskripsi' => 'nullable|string',
            'tipe' => 'required|in:file,video,link',
            'file' => 'nullable|file|max:20480',
            'link_url' => 'nullable|url',
            'judul_tugas' => 'nullable|string|max:150',
            'deskripsi_tugas' => 'nullable|string',
        ]);

        $sesi = SesiLes::findOrFail($sesi_id);

        $data = [
            'sesi_id' => $sesi_id,
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
            'tipe' => $request->tipe,
        ];

        if ($request->tipe === 'file' && $request->hasFile('file')) {
            $data['file_path'] = $request->file('file')->store('materi', 'public');
        }

        if ($request->tipe === 'video' || $request->tipe === 'link') {
            $data['link_url'] = $request->link_url;
        }

        $materi = Materi::create($data);

        // Buat tugas otomatis jika diisi
        if ($request->filled('judul_tugas')) {
            \App\Models\Tugas::create([
                'sesi_id' => $sesi_id,
                'materi_id' => $materi->id,
                'judul' => $request->judul_tugas,
                'deskripsi' => $request->deskripsi_tugas,
                'deadline' => now(), // sementara: isi now() karena kolom deadline NOT NULL
            ]);
        }

        return back()->with('success', 'Materi berhasil ditambahkan.');
    }

    public function destroy($id)
    {
        // Hanya Admin
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Hanya admin yang dapat menghapus materi.');
        }

        $materi = Materi::findOrFail($id);

        if ($materi->file_path && Storage::disk('public')->exists($materi->file_path)) {
            Storage::disk('public')->delete($materi->file_path);
        }

        $materi->delete();
        return back()->with('success', 'Materi berhasil dihapus.');
    }

    public function show($id)
    {
        $materi = Materi::with(['sesi.grup.paket', 'sesi.tutorUtama'])->findOrFail($id);
        $user = auth()->user();

        if ($user->role === 'admin') {
            // admin: boleh semua
        } elseif ($user->role === 'tutor') {
            // tutor: hanya sesi yang dia ajar (utama/pengganti)
            $sesi = $materi->sesi;
            if ($sesi->tutor_id != $user->id && $sesi->tutor_pengganti_id != $user->id) {
                abort(403, 'Anda bukan tutor sesi ini.');
            }
        } elseif ($user->role === 'siswa') {
            // siswa: harus anggota grup + sudah hadir (nanti)
            $anggota = \App\Models\GrupSiswa::where('grup_id', $materi->sesi->grup_id)
                ->where('siswa_id', $user->id)->first();
            if (!$anggota) abort(403, 'Anda bukan anggota grup ini.');

            $hadir = \App\Models\Kehadiran::where('siswa_id', $user->id)
                ->where('sesi_id', $materi->sesi_id)->exists();
            if (!$hadir) abort(403, 'Silakan check-in / input key terlebih dahulu.');
        } else {
            abort(403);
        }

        return view('materi.show', compact('materi'));
    }

}