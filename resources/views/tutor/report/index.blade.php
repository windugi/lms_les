<x-app-layout>
    <x-slot name="header">
        Report Bulanan Siswa
    </x-slot>

    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6"
         x-data="{ showDetail: false, detailLaporan: null }">

        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">{{ session('error') }}</div>
        @endif

        <div class="flex justify-between items-center mb-4">
            <a href="{{ route('tutor.report.create') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">+ Buat Laporan Siswa</a>
        </div>

        <table class="min-w-full border">
            <thead>
                <tr class="bg-gray-100">
                    <th class="border px-4 py-2">No</th>
                    <th class="border px-4 py-2">Siswa</th>
                    <th class="border px-4 py-2">Periode</th>
                    <th class="border px-4 py-2">Judul</th>
                    <th class="border px-4 py-2">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($laporans as $index => $lap)
                <tr>
                    <td class="border px-4 py-2">{{ $laporans->firstItem() + $index }}</td>
                    <td class="border px-4 py-2">{{ $lap->siswa->name ?? '-' }}</td>
                    <td class="border px-4 py-2">
                        {{ ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'][$lap->bulan - 1] ?? $lap->bulan }} {{ $lap->tahun }}
                    </td>
                    <td class="border px-4 py-2">{{ $lap->judul }}</td>
                    <td class="border px-4 py-2">
                        <div class="flex gap-2">
                            <button type="button"
                                @click="showDetail = true; detailLaporan = {
                                    siswa: '{{ addslashes($lap->siswa->name ?? '') }}',
                                    periode: '{{ ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'][$lap->bulan - 1] ?? $lap->bulan }} {{ $lap->tahun }}',
                                    judul: '{{ addslashes($lap->judul) }}',
                                    isi: `{{ $lap->isi }}`
                                }"
                                class="bg-gray-600 hover:bg-gray-700 text-white px-3 py-1 rounded text-sm">
                                Detail
                            </button>
                            <form action="{{ route('tutor.report.destroy', $lap->id) }}" method="POST" onsubmit="return confirm('Hapus laporan?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded text-sm">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="border px-4 py-2 text-center">Belum ada laporan siswa.</td>
                </tr>
                @endforelse
            </tbody>
        </table>

        <div class="mt-4">{{ $laporans->links() }}</div>

        <!-- MODAL DETAIL LAPORAN -->
        <div x-show="showDetail" style="display: none;" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50">
            <div @click.away="showDetail = false" class="bg-white rounded-lg shadow-xl w-full max-w-lg p-6">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-bold">Detail Laporan</h3>
                    <button @click="showDetail = false" class="text-gray-500 hover:text-gray-800 text-xl">&times;</button>
                </div>

                <div class="space-y-2 text-sm">
                    <p><b>Siswa:</b> <span x-text="detailLaporan?.siswa"></span></p>
                    <p><b>Periode:</b> <span x-text="detailLaporan?.periode"></span></p>
                    <p><b>Judul:</b> <span x-text="detailLaporan?.judul"></span></p>
                    <hr class="my-2">
                    <p class="text-gray-700 whitespace-pre-line" x-text="detailLaporan?.isi"></p>
                </div>

                <div class="mt-6 flex justify-end">
                    <button @click="showDetail = false" class="bg-gray-700 hover:bg-gray-800 text-white px-4 py-2 rounded">Tutup</button>
                </div>
            </div>
        </div>

    </div>
</x-app-layout>