<x-app-layout>
    <x-slot name="header">
        Siswa Saya
    </x-slot>

    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

        <div class="flex justify-end mb-4">
            <form action="{{ route('tutor.siswa.index') }}" method="GET" class="flex gap-2">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari siswa / NIS / grup..." class="border rounded px-3 py-2 text-sm">
                <button type="submit" class="bg-gray-700 hover:bg-gray-800 text-white px-4 py-2 rounded text-sm">Cari</button>
                @if(request('search'))
                    <a href="{{ route('tutor.siswa.index') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 px-3 py-2 rounded text-sm">Reset</a>
                @endif
            </form>
        </div>

        <table class="min-w-full border">
            <thead>
                <tr class="bg-gray-100">
                    <th class="border px-4 py-2">No</th>
                    <th class="border px-4 py-2">Nama Siswa</th>
                    <th class="border px-4 py-2">NIS</th>
                    <th class="border px-4 py-2">Grup</th>
                    <th class="border px-4 py-2">Sisa Sesi</th>
                    <th class="border px-4 py-2">Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($anggota as $index => $a)
                <tr>
                    <td class="border px-4 py-2">{{ $anggota->firstItem() + $index }}</td>
                    <td class="border px-4 py-2">{{ $a->siswa->name ?? '-' }}</td>
                    <td class="border px-4 py-2">{{ $a->siswa->nis_nip ?? '-' }}</td>
                    <td class="border px-4 py-2">{{ $a->grup->nama ?? '-' }}</td>
                    <td class="border px-4 py-2 font-bold">{{ $a->total_sesi - $a->sesi_terpakai }} / {{ $a->total_sesi }}</td>
                    <td class="border px-4 py-2">
                        @if($a->status === 'aktif')
                            <span class="bg-green-100 text-green-700 px-2 py-1 rounded text-xs">Aktif</span>
                        @elseif($a->status === 'selesai')
                            <span class="bg-gray-100 text-gray-700 px-2 py-1 rounded text-xs">Selesai</span>
                        @else
                            <span class="bg-red-100 text-red-700 px-2 py-1 rounded text-xs">Berhenti</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="border px-4 py-2 text-center">Belum ada siswa.</td>
                </tr>
                @endforelse
            </tbody>
        </table>

        <div class="mt-4">{{ $anggota->links() }}</div>
    </div>
</x-app-layout>