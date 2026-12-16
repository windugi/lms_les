<?php

namespace App\Http\Controllers;

use App\Models\PengumpulanTugas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PengumpulanController extends Controller
{
    public function destroy($id)
    {
        $pengumpulan = PengumpulanTugas::findOrFail($id);

        if ($pengumpulan->file_path && Storage::disk('public')->exists($pengumpulan->file_path)) {
            Storage::disk('public')->delete($pengumpulan->file_path);
        }

        $pengumpulan->delete();
        return back()->with('success', 'Pengumpulan berhasil dihapus. Siswa dapat mengupload ulang.');
    }
}