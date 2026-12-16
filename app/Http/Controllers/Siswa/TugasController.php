<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\PengumpulanTugas;
use App\Models\Tugas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TugasController extends Controller
{
    public function kumpul(Request $request, $tugas_id)
    {
        $request->validate([
            'catatan_siswa' => 'nullable|string',
            'file' => 'nullable|file|max:20480',
        ]);

        $tugas = Tugas::findOrFail($tugas_id);
        $siswaId = auth()->id();

        // Cek apakah sudah ada pengumpulan
        $existing = PengumpulanTugas::where('tugas_id', $tugas_id)->where('siswa_id', $siswaId)->first();

        $data = [
            'tugas_id' => $tugas_id,
            'siswa_id' => $siswaId,
            'catatan_siswa' => $request->catatan_siswa,
            'waktu_kumpul' => now(),
        ];

        if ($request->hasFile('file')) {
            // Hapus file lama kalau ada
            if ($existing && $existing->file_path && Storage::disk('public')->exists($existing->file_path)) {
                Storage::disk('public')->delete($existing->file_path);
            }
            $data['file_path'] = $request->file('file')->store('pengumpulan', 'public');
        }

        if ($existing) {
            $existing->update($data);
            return back()->with('success', 'Pengumpulan tugas berhasil diperbarui.');
        } else {
            PengumpulanTugas::create($data);
            return back()->with('success', 'Tugas berhasil dikumpulkan.');
        }
    }

    public function destroy($id)
    {
        $pengumpulan = PengumpulanTugas::where('siswa_id', auth()->id())->findOrFail($id);
        if ($pengumpulan->file_path && Storage::disk('public')->exists($pengumpulan->file_path)) {
            Storage::disk('public')->delete($pengumpulan->file_path);
        }
        $pengumpulan->delete();
        return back()->with('success', 'Pengumpulan tugas dihapus.');
    }
}