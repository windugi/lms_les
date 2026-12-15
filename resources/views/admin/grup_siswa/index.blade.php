<x-app-layout>
    <x-slot name="header">
        Anggota Grup: {{ $grup->nama }}
    </x-slot>

    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6" x-data="{ showPindah: false, siswaId: null, siswaNama: '', grupAsal: null }">

        <!-- Info Grup -->
        <div class="mb-6 p-4 bg-gray-50 rounded-lg border">
            <h3 class="font-bold text-lg">{{ $grup->nama }}</h3>
            <p class="text-gray-600 text-sm">
                Paket: {{ $grup->paket->nama ?? '-' }} ({{ $grup->paket->mapel->nama ?? '-' }}) <br>
                Tutor: {{ $grup->tutor->name ?? '-' }} <br>
                Kapasitas: {{ $anggota->count() }} / {{ $grup->kapasitas }} siswa
            </p>
            <p class="text-gray-600 text-sm mt-1">
                Jadwal: 
                @if($grup->hari_1)
                    {{ ucfirst($grup->hari_1) }}{{ $grup->hari_2 ? ' & ' . ucfirst($grup->hari_2) : '' }},
                    {{ $grup->jam_mulai }} - {{ $grup->jam_selesai }}
                @else
                    <span class="text-red-500">Belum diatur</span>
                @endif
            </p>
            <a href="{{ route('grup.index') }}" class="text-blue-500 text-sm hover:underline mt-2 inline-block">← Kembali ke daftar grup</a>
        </div>

        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                {{ session('error') }}
            </div>
        @endif

        <!-- Generate Sesi Les (muncul jika belum ada sesi) -->
        @if(\App\Models\SesiLes::where('grup_id', $grup->id)->exists())
            <div class="mb-6 p-4 bg-yellow-50 rounded-lg border border-yellow-200 flex justify-between items-center">
                <div>
                    <h4 class="font-semibold">Sesi Sudah Di-generate</h4>
                    <p class="text-sm text-gray-600">Total {{ \App\Models\SesiLes::where('grup_id', $grup->id)->count() }} sesi.</p>
                </div>
                <form action="{{ route('grup.hapus.semua.sesi', $grup->id) }}" method="POST" onsubmit="return confirm('Hapus SEMUA sesi grup ini? Hanya bisa jika belum ada data terkait.')">
                    @csrf
                    <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded text-sm">
                        Hapus Semua Sesi
                    </button>
                </form>
            </div>
            @endif

        <!-- Form Tambah Siswa -->
        <div class="mb-6">
            <form action="{{ route('grup.siswa.store', $grup->id) }}" method="POST" class="flex gap-2 items-end">
                @csrf
                <div class="flex-1">
                    <label class="block text-gray-700 text-sm">Tambah Siswa ke Grup</label>
                    <select name="siswa_id" class="w-full border rounded px-3 py-2 mt-1" required>
                        <option value="">-- Pilih Siswa --</option>
                        @foreach($siswas as $siswa)
                            <option value="{{ $siswa->id }}">{{ $siswa->name }} ({{ $siswa->nis_nip ?? '-' }})</option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                    + Tambah
                </button>
            </form>
        </div>

        <!-- Tabel Anggota -->
        <table class="min-w-full border">
            <thead>
                <tr class="bg-gray-100">
                    <th class="border px-4 py-2">No</th>
                    <th class="border px-4 py-2">Nama Siswa</th>
                    <th class="border px-4 py-2">NIS</th>
                    <th class="border px-4 py-2">Sisa Sesi</th>
                    <th class="border px-4 py-2">Status</th>
                    <th class="border px-4 py-2">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($anggota as $index => $a)
                <tr>
                    <td class="border px-4 py-2">{{ $index + 1 }}</td>
                    <td class="border px-4 py-2">{{ $a->siswa->name ?? '-' }}</td>
                    <td class="border px-4 py-2">{{ $a->siswa->nis_nip ?? '-' }}</td>
                    <td class="border px-4 py-2">
                        {{ $a->total_sesi - $a->sesi_terpakai }} / {{ $a->total_sesi }} sesi
                    </td>
                    <td class="border px-4 py-2">
                        @if($a->status === 'aktif' && $a->tanggal_batas_aktif)
                            <span class="bg-yellow-100 text-yellow-700 px-2 py-1 rounded text-xs">Cuti</span>
                            <div class="text-xs text-gray-500 mt-1">
                                s/d {{ \Carbon\Carbon::parse($a->tanggal_batas_aktif)->format('d M Y') }}
                            </div>
                        @elseif($a->status === 'aktif')
                            <span class="bg-green-100 text-green-700 px-2 py-1 rounded text-xs">Aktif</span>
                        @elseif($a->status === 'selesai')
                            <span class="bg-gray-100 text-gray-700 px-2 py-1 rounded text-xs">Selesai</span>
                        @else
                            <span class="bg-red-100 text-red-700 px-2 py-1 rounded text-xs">Berhenti</span>
                        @endif
                    </td>
                    <td class="border px-4 py-2">
                        <div class="flex gap-2">
                            @if($a->status === 'aktif' && $a->tanggal_batas_aktif)
                                <form action="{{ route('grup.siswa.aktifkan', [$grup->id, $a->id]) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="bg-green-500 hover:bg-green-600 text-white px-3 py-1 rounded">Aktifkan</button>
                                </form>
                            @elseif($a->status === 'aktif' && !$a->tanggal_batas_aktif)
                                <form action="{{ route('grup.siswa.postpone', [$grup->id, $a->id]) }}" method="POST" onsubmit="return confirm('Postpone siswa ini? Batas aktif 3 bulan.')">
                                    @csrf
                                    <button type="submit" class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded">Postpone</button>
                                </form>
                            @elseif($a->status === 'selesai')
                                <form action="{{ route('grup.siswa.aktifkan', [$grup->id, $a->id]) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="bg-green-500 hover:bg-green-600 text-white px-3 py-1 rounded">Aktifkan</button>
                                </form>
                            @endif

                            <button type="button" 
                                @click="showPindah = true; siswaId = {{ $a->id }}; siswaNama = '{{ $a->siswa->name ?? '' }}'"
                                class="bg-indigo-500 hover:bg-indigo-600 text-white px-3 py-1 rounded">
                                Pindah
                            </button>

                            <form action="{{ route('grup.siswa.destroy', [$grup->id, $a->id]) }}" method="POST" onsubmit="return confirm('Yakin hapus siswa dari grup?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="border px-4 py-2 text-center">Belum ada siswa di grup ini.</td>
                </tr>
                @endforelse
            </tbody>
        </table>

        <!-- MODAL PINDAH GRUP -->
        <div x-show="showPindah" style="display: none;" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50">
            <div @click.away="showPindah = false" class="bg-white rounded-lg shadow-xl w-full max-w-md p-6">
                <h3 class="text-lg font-bold mb-4">Pindah Grup</h3>
                <p class="text-sm text-gray-600 mb-4">Pindahkan <b x-text="siswaNama"></b> ke grup lain:</p>

                <form :action="'{{ url('grup') }}/{{ $grup->id }}/siswa/' + siswaId + '/pindah'" method="POST">
                    @csrf
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm">Pilih Grup Tujuan</label>
                        <select name="grup_tujuan_id" class="w-full border rounded px-3 py-2 mt-1" required>
                            <option value="">-- Pilih Grup --</option>
                            @foreach(\App\Models\Grup::with('paket')->where('id', '!=', $grup->id)->get() as $g)
                                <option value="{{ $g->id }}">{{ $g->nama }} ({{ $g->paket->nama ?? '-' }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="flex justify-end gap-2">
                        <button type="button" @click="showPindah = false" class="px-4 py-2 rounded border text-gray-700 hover:bg-gray-100">Batal</button>
                        <button type="submit" class="bg-indigo-500 hover:bg-indigo-600 text-white px-4 py-2 rounded">Pindahkan</button>
                    </div>
                </form>
            </div>
        </div>

    </div>
</x-app-layout>