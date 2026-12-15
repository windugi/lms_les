<x-app-layout>
    <x-slot name="header">
        Pembayaran Les
    </x-slot>

    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6"
         x-data="{
            showBayar: false,
            bayarData: null,
            showRiwayat: false,
            riwayatData: null
         }">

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

        <div class="flex justify-between items-center mb-4">
            <h3 class="font-bold text-lg">Daftar Siswa & Pembayaran</h3>

            <form action="{{ route('pembayaran.index') }}" method="GET" class="flex gap-2">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari siswa / NIS / grup..." class="border rounded px-3 py-2 text-sm">
                <button type="submit" class="bg-gray-700 hover:bg-gray-800 text-white px-4 py-2 rounded text-sm">Cari</button>
                @if(request('search'))
                    <a href="{{ route('pembayaran.index') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 px-3 py-2 rounded text-sm">Reset</a>
                @endif
            </form>
        </div>

        <table class="min-w-full border">
            <thead>
                <tr class="bg-gray-100">
                    <th class="border px-4 py-2">No</th>
                    <th class="border px-4 py-2">Siswa</th>
                    <th class="border px-4 py-2">NIS</th>
                    <th class="border px-4 py-2">Grup</th>
                    <th class="border px-4 py-2">Paket</th>
                    <th class="border px-4 py-2">Sisa Sesi</th>
                    <th class="border px-4 py-2">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($anggota as $index => $a)
                <tr>
                    <td class="border px-4 py-2">{{ $anggota->firstItem() + $index }}</td>
                    <td class="border px-4 py-2">{{ $a->siswa->name ?? '-' }}</td>
                    <td class="border px-4 py-2">{{ $a->siswa->nis_nip ?? '-' }}</td>
                    <td class="border px-4 py-2">{{ $a->grup->nama ?? '-' }}</td>
                    <td class="border px-4 py-2">{{ $a->grup->paket->nama ?? '-' }}</td>
                    <td class="border px-4 py-2 font-bold">
                        {{ $a->total_sesi - $a->sesi_terpakai }} / {{ $a->total_sesi }}
                    </td>
                    <td class="border px-4 py-2">
                        <div class="flex gap-2 flex-wrap">
                            <button type="button"
                                @click="showBayar = true; bayarData = {
                                    id: {{ $a->id }},
                                    siswa: '{{ addslashes($a->siswa->name ?? '') }}',
                                    nis: '{{ $a->siswa->nis_nip ?? '' }}',
                                    grup: '{{ addslashes($a->grup->nama ?? '') }}',
                                    paket: '{{ addslashes($a->grup->paket->nama ?? '') }}',
                                    jumlahSesi: {{ $a->grup->paket->jumlah_sesi ?? 0 }},
                                    tarif: '{{ number_format($a->grup->paket->tarif ?? 0, 0, ',', '.') }}',
                                    sisa: {{ $a->total_sesi - $a->sesi_terpakai }}
                                }"
                                class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded">
                                Catat Bayar
                            </button>

                            @if($a->pembayaran->count() > 0)
                                <button type="button"
                                    @click="showRiwayat = true; riwayatData = {
                                        siswa: '{{ addslashes($a->siswa->name ?? '') }}',
                                        pembayaran: [
                                            @foreach($a->pembayaran as $p)
                                            {
                                                id: {{ $p->id }},
                                                jumlah: '{{ number_format($p->jumlah, 0, ',', '.') }}',
                                                metode: '{{ $p->metode }}',
                                                tanggal: '{{ \Carbon\Carbon::parse($p->tanggal_bayar)->format('d M Y') }}',
                                                tanggalIso: '{{ \Carbon\Carbon::parse($p->tanggal_bayar)->format('Y-m-d') }}',
                                                catatan: '{{ addslashes($p->catatan ?? '') }}'
                                            },
                                            @endforeach
                                        ]
                                    }"
                                    class="bg-gray-600 hover:bg-gray-700 text-white px-3 py-1 rounded">
                                    Riwayat ({{ $a->pembayaran->count() }})
                                </button>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="border px-4 py-2 text-center">Belum ada data.</td>
                </tr>
                @endforelse
            </tbody>
        </table>

        <div class="mt-4">
            {{ $anggota->links() }}
        </div>

        <!-- MODAL CATAT PEMBAYARAN -->
        <div x-show="showBayar" style="display: none;" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50">
            <div @click.away="showBayar = false" class="bg-white rounded-lg shadow-xl w-full max-w-md p-6">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-bold">Catat Pembayaran</h3>
                    <button @click="showBayar = false" class="text-gray-500 text-xl">&times;</button>
                </div>

                <div class="text-sm text-gray-600 mb-3">
                    <p>Siswa: <b x-text="bayarData?.siswa"></b> (<span x-text="bayarData?.nis"></span>)</p>
                    <p>Grup: <b x-text="bayarData?.grup"></b></p>
                    <p>Paket: <b x-text="bayarData?.paket"></b> (<span x-text="bayarData?.jumlahSesi"></span> sesi)</p>
                    <p>Sisa Sesi Saat Ini: <b x-text="bayarData?.sisa"></b></p>
                </div>

                <form :action="'/pembayaran/' + bayarData?.id" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="block text-gray-700 text-sm">Jumlah Bayar (Rp)</label>
                        <input type="text" name="jumlah" class="w-full border rounded px-3 py-2 mt-1"
                               :value="bayarData?.tarif" required>
                    </div>
                    <div class="mb-3">
                        <label class="block text-gray-700 text-sm">Metode</label>
                        <select name="metode" class="w-full border rounded px-3 py-2 mt-1" required>
                            <option value="cash">Cash</option>
                            <option value="transfer">Transfer</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="block text-gray-700 text-sm">Tanggal Bayar</label>
                        <input type="date" name="tanggal_bayar" class="w-full border rounded px-3 py-2 mt-1" value="{{ date('Y-m-d') }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="block text-gray-700 text-sm">Catatan (Opsional)</label>
                        <input type="text" name="catatan" class="w-full border rounded px-3 py-2 mt-1">
                    </div>
                    <div class="flex justify-end gap-2 mt-4">
                        <button type="button" @click="showBayar = false" class="px-4 py-2 rounded border text-gray-700 hover:bg-gray-100">Batal</button>
                        <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded">Simpan</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- MODAL RIWAYAT + EDIT/DELETE -->
        <div x-show="showRiwayat" style="display: none;" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50">
            <div @click.away="showRiwayat = false" class="bg-white rounded-lg shadow-xl w-full max-w-2xl p-6">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-bold">Riwayat Pembayaran: <span x-text="riwayatData?.siswa"></span></h3>
                    <button @click="showRiwayat = false" class="text-gray-500 text-xl">&times;</button>
                </div>

                <table class="min-w-full border text-sm">
                    <thead>
                        <tr class="bg-gray-100">
                            <th class="border px-2 py-1">Tanggal</th>
                            <th class="border px-2 py-1">Jumlah</th>
                            <th class="border px-2 py-1">Metode</th>
                            <th class="border px-2 py-1">Catatan</th>
                            <th class="border px-2 py-1">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <template x-for="(p, idx) in riwayatData?.pembayaran" :key="idx">
                            <tr>
                                <td class="border px-2 py-1" x-text="p.tanggal"></td>
                                <td class="border px-2 py-1">Rp <span x-text="p.jumlah"></span></td>
                                <td class="border px-2 py-1" x-text="p.metode"></td>
                                <td class="border px-2 py-1" x-text="p.catatan || '-'"></td>
                                <td class="border px-2 py-1">
                                    <div class="flex gap-1">
                                        <button type="button"
                                            @click="showRiwayat = false; showBayar = true; bayarData = {
                                                id: null,
                                                siswa: riwayatData.siswa,
                                                nis: '',
                                                grup: '',
                                                paket: '',
                                                jumlahSesi: 0,
                                                tarif: p.jumlah,
                                                sisa: 0,
                                                editId: p.id
                                            }"
                                            class="bg-yellow-500 hover:bg-yellow-600 text-white px-2 py-1 rounded text-xs">
                                            Edit
                                        </button>
                                        <form :action="'/pembayaran/' + p.id" method="POST" onsubmit="return confirm('Hapus pembayaran ini? Sisa sesi akan dikurangi.')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-2 py-1 rounded text-xs">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        </template>
                    </tbody>
                </table>

                <div class="mt-4 flex justify-end">
                    <button @click="showRiwayat = false" class="bg-gray-700 hover:bg-gray-800 text-white px-4 py-2 rounded">Tutup</button>
                </div>
            </div>
        </div>

    </div>
</x-app-layout>