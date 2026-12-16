<x-app-layout>
    <x-slot name="header">
        Curriculum / Materi Mapel
    </x-slot>

    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

        <div class="flex justify-end mb-4">
            <form action="{{ route('tutor.curriculum.index') }}" method="GET" class="flex gap-2 flex-wrap">
                <select name="mapel_id" class="border rounded px-3 py-2 text-sm">
                    <option value="">Semua Mapel</option>
                    @foreach($mapels as $m)
                        <option value="{{ $m->id }}" {{ request('mapel_id') == $m->id ? 'selected' : '' }}>{{ $m->nama }}</option>
                    @endforeach
                </select>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari judul / mapel..." class="border rounded px-3 py-2 text-sm">
                <button type="submit" class="bg-gray-700 hover:bg-gray-800 text-white px-4 py-2 rounded text-sm">Cari</button>
                @if(request('search') || request('mapel_id'))
                    <a href="{{ route('tutor.curriculum.index') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 px-3 py-2 rounded text-sm">Reset</a>
                @endif
            </form>
        </div>

        <table class="min-w-full border">
            <thead>
                <tr class="bg-gray-100">
                    <th class="border px-4 py-2">No</th>
                    <th class="border px-4 py-2">Judul</th>
                    <th class="border px-4 py-2">Mapel</th>
                    <th class="border px-4 py-2">Tipe</th>
                    <th class="border px-4 py-2">Uploader</th>
                    <th class="border px-4 py-2">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($materis as $index => $m)
                <tr>
                    <td class="border px-4 py-2">{{ $materis->firstItem() + $index }}</td>
                    <td class="border px-4 py-2">{{ $m->judul }}</td>
                    <td class="border px-4 py-2">{{ $m->mapel->nama ?? '-' }}</td>
                    <td class="border px-4 py-2">{{ ucfirst($m->tipe) }}</td>
                    <td class="border px-4 py-2">{{ $m->uploader->name ?? '-' }}</td>
                    <td class="border px-4 py-2">
                        <a href="{{ route('tutor.curriculum.show', $m->id) }}" class="bg-gray-600 hover:bg-gray-700 text-white px-3 py-1 rounded text-sm">Lihat</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="border px-4 py-2 text-center">Belum ada materi mapel.</td>
                </tr>
                @endforelse
            </tbody>
        </table>

        <div class="mt-4">{{ $materis->links() }}</div>
    </div>
</x-app-layout>