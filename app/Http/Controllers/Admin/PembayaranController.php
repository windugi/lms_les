<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GrupSiswa;
use App\Models\Pembayaran;
use Illuminate\Http\Request;

class PembayaranController extends Controller
{
    public function index(Request $request)
    {
        $query = GrupSiswa::with(['grup.paket', 'siswa', 'pembayaran']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->whereHas('siswa', function($q2) use ($search) {
                    $q2->where('name', 'like', "%{$search}%")
                       ->orWhere('nis_nip', 'like', "%{$search}%");
                })->orWhereHas('grup', function($q2) use ($search) {
                    $q2->where('nama', 'like', "%{$search}%");
                });
            });
        }

        $anggota = $query->latest()->paginate(10);
        return view('admin.pembayaran.index', compact('anggota'));
    }

    public function store(Request $request, $grup_siswa_id)
    {
        $request->validate([
            'jumlah' => 'required',
            'metode' => 'required|in:cash,transfer',
            'tanggal_bayar' => 'required|date',
            'catatan' => 'nullable|string|max:255',
        ]);

        $anggota = GrupSiswa::with('grup.paket')->findOrFail($grup_siswa_id);
        $paket = $anggota->grup->paket;

        $jumlah = str_replace('.', '', $request->jumlah);

        Pembayaran::create([
            'grup_siswa_id' => $grup_siswa_id,
            'paket_id' => $paket->id,
            'jumlah' => $jumlah,
            'metode' => $request->metode,
            'status' => 'lunas',
            'tanggal_bayar' => $request->tanggal_bayar,
            'dicatat_oleh' => auth()->id(),
            'catatan' => $request->catatan,
        ]);

        $anggota->increment('total_sesi', $paket->jumlah_sesi);

        return back()->with('success', 'Pembayaran dicatat. Sisa sesi +' . $paket->jumlah_sesi);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'jumlah' => 'required',
            'metode' => 'required|in:cash,transfer',
            'tanggal_bayar' => 'required|date',
            'catatan' => 'nullable|string|max:255',
        ]);

        $pembayaran = Pembayaran::findOrFail($id);
        $jumlah = str_replace('.', '', $request->jumlah);

        $pembayaran->update([
            'jumlah' => $jumlah,
            'metode' => $request->metode,
            'tanggal_bayar' => $request->tanggal_bayar,
            'catatan' => $request->catatan,
        ]);

        return back()->with('success', 'Pembayaran diperbarui.');
    }

    public function destroy($id)
    {
        $pembayaran = Pembayaran::findOrFail($id);
        $anggota = GrupSiswa::with('grup.paket')->findOrFail($pembayaran->grup_siswa_id);
        $paket = $anggota->grup->paket;

        if ($anggota->total_sesi >= $paket->jumlah_sesi) {
            $anggota->decrement('total_sesi', $paket->jumlah_sesi);
        }

        $pembayaran->delete();
        return back()->with('success', 'Pembayaran dihapus & sisa sesi dikurangi.');
    }
}