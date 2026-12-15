<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Grup;
use App\Models\GrupSiswa;
use App\Models\User;
use Illuminate\Http\Request;
use App\Models\HariLibur;
use App\Models\SesiLes;
use Carbon\Carbon;
use App\Models\Kehadiran;
use App\Models\AksesKey;
use App\Models\Materi;
use App\Models\Tugas;
use App\Models\SesiPengganti;

class GrupSiswaController extends Controller
{
    public function index($grup_id)
    {
         \App\Models\GrupSiswa::whereNotNull('tanggal_batas_aktif')
            ->whereDate('tanggal_batas_aktif', '<', now()->toDateString())
            ->update([
                'status' => 'selesai',
                'tanggal_batas_aktif' => null,
            ]);

        $grup = Grup::with('paket.mapel', 'tutor')->findOrFail($grup_id);
        $anggota = GrupSiswa::with('siswa')->where('grup_id', $grup_id)->get();

        $siswaTerdaftar = $anggota->pluck('siswa_id')->toArray();
        $siswas = User::where('role', 'siswa')
            ->whereNotIn('id', $siswaTerdaftar)
            ->get();

        return view('admin.grup_siswa.index', compact('grup', 'anggota', 'siswas'));
    }

    public function store(Request $request, $grup_id)
    {
        $request->validate([
            'siswa_id' => 'required|exists:users,id',
        ]);

        $grup = Grup::findOrFail($grup_id);

        // Cek kapasitas
        $jumlah = GrupSiswa::where('grup_id', $grup_id)->count();
        if ($jumlah >= $grup->kapasitas) {
            return back()->with('error', 'Kapasitas grup sudah penuh.');
        }

        // Cek duplikat
        $exists = GrupSiswa::where('grup_id', $grup_id)
            ->where('siswa_id', $request->siswa_id)
            ->exists();
        if ($exists) {
            return back()->with('error', 'Siswa sudah terdaftar di grup ini.');
        }

        GrupSiswa::create([
            'grup_id' => $grup_id,
            'siswa_id' => $request->siswa_id,
            'total_sesi' => 0,
            'sesi_terpakai' => 0,
            'sesi_pengganti' => 0,
            'status' => 'aktif',
        ]);

        return back()->with('success', 'Siswa berhasil ditambahkan ke grup.');
    }

    public function destroy($grup_id, $id)
    {
        $anggota = GrupSiswa::where('grup_id', $grup_id)->findOrFail($id);
        $anggota->delete();
        return back()->with('success', 'Siswa berhasil dihapus dari grup.');
    }

    public function postpone($grup_id, $id)
    {
        $anggota = GrupSiswa::where('grup_id', $grup_id)->findOrFail($id);

        $anggota->update([
            'tanggal_batas_aktif' => now()->addMonths(3)->toDateString(),
        ]);

        return back()->with('success', 'Siswa di-postpone. Batas aktif: ' . now()->addMonths(3)->format('d M Y'));
    }

    public function aktifkan($grup_id, $id)
    {
        $anggota = GrupSiswa::where('grup_id', $grup_id)->findOrFail($id);

        $anggota->update([
            'status' => 'aktif',
            'tanggal_batas_aktif' => null,
        ]);

        return back()->with('success', 'Siswa berhasil diaktifkan kembali.');
    }

        // Pindah siswa ke grup lain
    public function pindahGrup(Request $request, $grup_id, $id)
    {
        $request->validate([
            'grup_tujuan_id' => 'required|exists:grup,id',
        ]);

        $anggota = GrupSiswa::where('grup_id', $grup_id)->findOrFail($id);

        // Cek kapasitas grup tujuan
        $grupTujuan = Grup::findOrFail($request->grup_tujuan_id);
        $jumlahTujuan = GrupSiswa::where('grup_id', $request->grup_tujuan_id)->count();
        if ($jumlahTujuan >= $grupTujuan->kapasitas) {
            return back()->with('error', 'Kapasitas grup tujuan sudah penuh.');
        }

        // Cek duplikat di grup tujuan
        $exists = GrupSiswa::where('grup_id', $request->grup_tujuan_id)
            ->where('siswa_id', $anggota->siswa_id)
            ->exists();
        if ($exists) {
            return back()->with('error', 'Siswa sudah terdaftar di grup tujuan.');
        }

        $anggota->update([
            'grup_id' => $request->grup_tujuan_id,
        ]);

        return back()->with('success', 'Siswa berhasil dipindahkan ke grup tujuan.');
    }

        public function generateSesi(Request $request, $grup_id)
    {
        $request->validate([
            'tanggal_mulai' => 'required|date',
        ]);

        $grup = Grup::with('paket')->findOrFail($grup_id);

        if (!$grup->hari_1 || !$grup->jam_mulai) {
            return back()->with('error', 'Jadwal grup (hari & jam) belum diatur. Edit grup terlebih dahulu.');
        }

        if (SesiLes::where('grup_id', $grup_id)->exists()) {
            return back()->with('error', 'Sesi untuk grup ini sudah pernah di-generate.');
        }

        $paket = $grup->paket;
        $jumlahSesi = $paket->jumlah_sesi;
        $frekuensi = $paket->frekuensi_per_minggu ?? 1;

        $tahun = \Carbon\Carbon::parse($request->tanggal_mulai)->year;
        $liburApi = $this->getLiburFromApi($tahun);
        $liburManual = \App\Models\HariLibur::pluck('tanggal')->toArray();
        $semuaLibur = array_unique(array_merge($liburApi, $liburManual));

        $tanggalIterasi = \Carbon\Carbon::parse($request->tanggal_mulai);
        $hari1 = strtolower(trim($grup->hari_1));
        $hari2 = $grup->hari_2 ? strtolower(trim($grup->hari_2)) : null;

        // Mapping nama hari dari Carbon (Inggris) ke Indonesia
        $hariMap = [
            'Monday' => 'senin',
            'Tuesday' => 'selasa',
            'Wednesday' => 'rabu',
            'Thursday' => 'kamis',
            'Friday' => 'jumat',
            'Saturday' => 'sabtu',
            'Sunday' => 'minggu',
        ];

        $sesiTerbuat = 0;
        $pertemuan = 1;
        $iterasi = 0;
        $maxIterasi = 365; // pengaman biar tidak infinite

        while ($sesiTerbuat < $jumlahSesi && $iterasi < $maxIterasi) {
            $iterasi++;
            $hariIni = $hariMap[$tanggalIterasi->format('l')] ?? '';

            $cocok = ($hariIni === $hari1) || ($frekuensi == 2 && $hari2 && $hariIni === $hari2);

            if ($cocok) {
                $tglStr = $tanggalIterasi->toDateString();
                $status = in_array($tglStr, $semuaLibur) ? 'batal' : 'terjadwal';

                SesiLes::create([
                    'grup_id' => $grup_id,
                    'tutor_id' => $grup->tutor_id,
                    'pertemuan_ke' => $pertemuan,
                    'tanggal' => $tglStr,
                    'jam_mulai' => $grup->jam_mulai,
                    'jam_selesai' => $grup->jam_selesai,
                    'status' => $status,
                ]);

                $sesiTerbuat++;
                $pertemuan++;
            }

            $tanggalIterasi->addDay();
        }

        return back()->with('success', 'Berhasil generate ' . $sesiTerbuat . ' sesi les.');
    }

    private function getLiburFromApi($tahun)
    {
        try {
            $context = stream_context_create([
                'http' => [
                    'timeout' => 5,
                    'ignore_errors' => true,
                ],
            ]);
            $response = @file_get_contents('https://indonesian-public-holidays.vercel.app/api?year=' . $tahun, false, $context);
            if (!$response) return [];
            $data = json_decode($response, true);
            $libur = [];
            if (is_array($data)) {
                foreach ($data as $item) {
                    if (isset($item['date'])) {
                        $libur[] = $item['date'];
                    }
                }
            }
            return $libur;
        } catch (\Exception $e) {
            return [];
        }
    }

    public function destroyAllSesi($grup_id)
    {
        $sesis = SesiLes::where('grup_id', $grup_id)->get();
        $sesiIds = $sesis->pluck('id')->toArray();

        $adaData = Kehadiran::whereIn('sesi_id', $sesiIds)->exists()
            || AksesKey::whereIn('sesi_id', $sesiIds)->exists()
            || Materi::whereIn('sesi_id', $sesiIds)->exists()
            || Tugas::whereIn('sesi_id', $sesiIds)->exists()
            || SesiPengganti::whereIn('sesi_alpa_id', $sesiIds)
                ->orWhereIn('sesi_pengganti_id', $sesiIds)
                ->exists();

        if ($adaData) {
            return back()->with('error', 'Tidak bisa hapus semua sesi karena sudah ada data terkait (kehadiran/key/materi/tugas/pengganti).');
        }

        SesiLes::where('grup_id', $grup_id)->delete();
        return back()->with('success', 'Semua sesi untuk grup ini berhasil dihapus. Anda bisa generate ulang.');
    }

}