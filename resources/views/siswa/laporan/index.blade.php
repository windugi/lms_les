<x-app-layout>
    <x-slot name="header">Laporan Bulanan Saya</x-slot>

    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6"
         x-data="{ showDetail: false, detail: null }">

        <div class="flex justify-end mb-4">
            <form action="{{ route('siswa.laporan.index') }}" method="GET" class="flex gap-2">
                <select name="bulan" class="border rounded px-3 py-2 text-sm">
                    <option value="">Semua Bulan</option>
                    @foreach(['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'] as $i => $b)
                        <option value="{{ $i + 1 }}" {{ request('bulan') == $i + 1 ? 'selected' : '' }}>{{ $b }}</option>
                    @endforeach
                </select>
                <input type="number" name="tahun" value="{{ request('tahun') }}" placeholder="Tahun" class="border rounded px-3 py-2 text-sm w-24">
                <button type="submit" class="bg-gray-700 hover:bg-gray-800 text-white px-4 py-2 rounded text-sm">Filter</button>
                @if(request('bulan') || request('tahun'))
                    <a href="{{ route('siswa.laporan.index') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 px-3 py-2 rounded text-sm">Reset</a>
                @endif
            </form>
        </div>

        <table class="min-w-full border">
            <thead>
                <tr class="bg-gray-100">
                    <th class="border px-4 py-2">No</th>
                    <th class="border px-4 py-2">Periode</th>
                    <th class="border px-4 py-2">Judul</th>
                    <th class="border px-4 py-2">Tutor</th>
                    <th class="border px-4 py-2">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($laporans as $index => $lap)
                <tr>
                    <td class="border px-4 py-2">{{ $laporans->firstItem() + $index }}</td>
                    <td class="border px-4 py-2">{{ ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'][$lap->bulan - 1] }} {{ $lap->tahun }}</td>
                    <td class="border px-4 py-2">{{ $lap->judul }}</td>
                    <td class="border px-4 py-2">{{ $lap->tutor->name ?? '-' }}</td>
                    <td class="border px-4 py-2">
                        <button type="button"
                            @click="showDetail = true; detail = {
                                periode: '{{ ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'][$lap->bulan - 1] }} {{ $lap->tahun }}',
                                judul: '{{ addslashes($lap->judul) }}',
                                isi: `{{ $lap->isi }}`
                            }"
                            class="bg-gray-600 text-white px-3 py-1 rounded text-sm">Detail</button>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="border px-4 py-2 text-center">Belum ada laporan.</td></tr>
                @endforelse
            </tbody>
        </table>

        <div class="mt-4">{{ $laporans->links() }}</div>

        <!-- Modal Detail -->
        <div x-show="showDetail" style="display: none;" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50">
            <div @click.away="showDetail = false" class="bg-white rounded-lg shadow-xl w-full max-w-lg p-6">
                <h3 class="font-bold text-lg mb-2">Detail Laporan</h3>
                <p class="text-sm text-gray-600 mb-1"><b>Periode:</b> <span x-text="detail?.periode"></span></p>
                <p class="text-sm text-gray-600 mb-3"><b>Judul:</b> <span x-text="detail?.judul"></span></p>
                <p class="whitespace-pre-line text-sm" x-text="detail?.isi"></p>
                <div class="mt-4 text-right">
                    <button @click="showDetail = false" class="bg-gray-700 text-white px-4 py-2 rounded">Tutup</button>
                </div>
            </div>
        </div>

    </div>
</x-app-layout>