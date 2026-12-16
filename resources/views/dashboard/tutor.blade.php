<x-app-layout>
    <x-slot name="header">
        Dashboard Tutor
    </x-slot>

    <div class="space-y-6">

        <!-- Kartu Statistik -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="rounded-2xl p-5 text-white shadow-md bg-gradient-to-r from-emerald-400 to-emerald-500">
                <p class="text-sm opacity-80">Grup Diajar</p>
                <p class="text-3xl font-bold">{{ $totalGrup }}</p>
            </div>
            <div class="rounded-2xl p-5 text-white shadow-md bg-gradient-to-r from-blue-400 to-blue-500">
                <p class="text-sm opacity-80">Total Sesi</p>
                <p class="text-3xl font-bold">{{ $totalSesi }}</p>
            </div>
            <div class="rounded-2xl p-5 text-white shadow-md bg-gradient-to-r from-rose-400 to-rose-500">
                <p class="text-sm opacity-80">Siswa Diajar</p>
                <p class="text-3xl font-bold">{{ $totalSiswa }}</p>
            </div>
            <div class="rounded-2xl p-5 text-white shadow-md bg-gradient-to-r from-amber-400 to-orange-500">
                <p class="text-sm opacity-80">Sesi Selesai</p>
                <p class="text-3xl font-bold">{{ $sesiSelesai }}</p>
            </div>
        </div>

        <!-- Sesi Hari Ini -->
        <div class="bg-white rounded-2xl shadow-sm p-6">
            <h3 class="font-bold text-lg mb-4">Sesi Hari Ini ({{ now()->format('d M Y') }})</h3>
            @if($sesiHariIni->count() > 0)
                <table class="min-w-full border text-sm">
                    <thead>
                        <tr class="bg-gray-100">
                            <th class="border px-3 py-2">No</th>
                            <th class="border px-3 py-2">Grup</th>
                            <th class="border px-3 py-2">Pertemuan</th>
                            <th class="border px-3 py-2">Jam</th>
                            <th class="border px-3 py-2">Status</th>
                            <th class="border px-3 py-2">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($sesiHariIni as $index => $s)
                        <tr>
                            <td class="border px-3 py-2">{{ $index + 1 }}</td>
                            <td class="border px-3 py-2">{{ $s->grup->nama ?? '-' }}</td>
                            <td class="border px-3 py-2">Ke-{{ $s->pertemuan_ke }}</td>
                            <td class="border px-3 py-2">{{ $s->jam_mulai }} - {{ $s->jam_selesai }}</td>
                            <td class="border px-3 py-2">{{ ucfirst($s->status) }}</td>
                            <td class="border px-3 py-2">
                                <a href="{{ route('sesi.show', $s->id) }}" class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded text-sm">Detail</a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <p class="text-gray-500 text-sm">Tidak ada sesi hari ini.</p>
            @endif
        </div>
    </div>
</x-app-layout>