<x-app-layout>
    <x-slot name="header">
        Dashboard Siswa
    </x-slot>

    <div class="space-y-6">
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="rounded-2xl p-5 text-white shadow-md bg-gradient-to-r from-emerald-400 to-emerald-500">
                <p class="text-sm opacity-80">Sisa Sesi</p>
                <p class="text-3xl font-bold">{{ $totalSisaSesi }}</p>
            </div>
            <div class="rounded-2xl p-5 text-white shadow-md bg-gradient-to-r from-blue-400 to-blue-500">
                <p class="text-sm opacity-80">Total Hadir</p>
                <p class="text-3xl font-bold">{{ $totalKehadiran }}</p>
            </div>
            <div class="rounded-2xl p-5 text-white shadow-md bg-gradient-to-r from-amber-400 to-orange-500">
                <p class="text-sm opacity-80">Tugas Dikumpul</p>
                <p class="text-3xl font-bold">{{ $totalTugasDikumpul }}</p>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-sm p-6">
            <h3 class="font-bold text-lg mb-4">Sesi Hari Ini ({{ now()->format('d M Y') }})</h3>
            @if($sesiHariIni->count() > 0)
                <table class="min-w-full border text-sm">
                    <thead>
                        <tr class="bg-gray-100">
                            <th class="border px-3 py-2">Grup</th>
                            <th class="border px-3 py-2">Pertemuan</th>
                            <th class="border px-3 py-2">Jam</th>
                            <th class="border px-3 py-2">Status Key</th>
                            <th class="border px-3 py-2">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($sesiHariIni as $s)
                        <tr>
                            <td class="border px-3 py-2">{{ $s->grup->nama ?? '-' }}</td>
                            <td class="border px-3 py-2">Ke-{{ $s->pertemuan_ke }}</td>
                            <td class="border px-3 py-2">{{ $s->jam_mulai }} - {{ $s->jam_selesai }}</td>
                            <td class="border px-3 py-2">{{ $s->aksesKey ? 'Tersedia' : 'Belum' }}</td>
                            <td class="border px-3 py-2">
                                <form action="{{ route('siswa.sesi.buka', $s->id) }}" method="POST">
                                    @csrf
                                    @if($s->aksesKey)
                                        <button type="submit" class="bg-blue-500 text-white px-3 py-1 rounded">Buka</button>
                                    @else
                                        <button type="button" disabled class="bg-gray-300 text-gray-500 px-3 py-1 rounded">Terkunci</button>
                                    @endif
                                </form>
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