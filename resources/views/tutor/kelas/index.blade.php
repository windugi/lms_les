<x-app-layout>
    <x-slot name="header">
        Kelas Saya
    </x-slot>

    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

        <div class="flex justify-end mb-4">
            <form action="{{ route('tutor.kelas.index') }}" method="GET" class="flex gap-2">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari grup / paket..." class="border rounded px-3 py-2 text-sm">
                <button type="submit" class="bg-gray-700 hover:bg-gray-800 text-white px-4 py-2 rounded text-sm">Cari</button>
                @if(request('search'))
                    <a href="{{ route('tutor.kelas.index') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 px-3 py-2 rounded text-sm">Reset</a>
                @endif
            </form>
        </div>

        <table class="min-w-full border">
            <thead>
                <tr class="bg-gray-100">
                    <th class="border px-4 py-2">No</th>
                    <th class="border px-4 py-2">Nama Grup</th>
                    <th class="border px-4 py-2">Paket</th>
                    <th class="border px-4 py-2">Kapasitas</th>
                    <th class="border px-4 py-2">Total Sesi</th>
                    <th class="border px-4 py-2">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($grups as $index => $grup)
                <tr>
                    <td class="border px-4 py-2">{{ $grups->firstItem() + $index }}</td>
                    <td class="border px-4 py-2">{{ $grup->nama }}</td>
                    <td class="border px-4 py-2">
                        {{ $grup->paket->nama ?? '-' }} <br>
                        <span class="text-xs text-gray-500">{{ $grup->paket->mapel->nama ?? '-' }}</span>
                    </td>
                    <td class="border px-4 py-2">{{ $grup->kapasitas }} siswa</td>
                    <td class="border px-4 py-2">{{ $grup->sesi->count() }} sesi</td>
                    <td class="border px-4 py-2">
                        <a href="{{ route('tutor.schedule.index') }}" class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded text-sm">Lihat Schedule</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="border px-4 py-2 text-center">Belum ada kelas yang diajar.</td>
                </tr>
                @endforelse
            </tbody>
        </table>

        <div class="mt-4">{{ $grups->links() }}</div>
    </div>
</x-app-layout>