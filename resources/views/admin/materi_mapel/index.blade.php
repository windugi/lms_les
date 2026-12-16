<x-app-layout>
    <x-slot name="header">
        Materi Mapel (Curriculum)
    </x-slot>

    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">{{ session('success') }}</div>
        @endif

        <div class="flex justify-between items-center mb-4 flex-wrap gap-2">
            <a href="{{ route('materi-mapel.create') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                + Tambah Materi Mapel
            </a>

            <form action="{{ route('materi-mapel.index') }}" method="GET" class="flex gap-2">
                <select name="mapel_id" class="border rounded px-3 py-2 text-sm">
                    <option value="">Semua Mapel</option>
                    @foreach($mapels as $m)
                        <option value="{{ $m->id }}" {{ request('mapel_id') == $m->id ? 'selected' : '' }}>{{ $m->nama }}</option>
                    @endforeach
                </select>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari judul / mapel..." class="border rounded px-3 py-2 text-sm">
                <button type="submit" class="bg-gray-700 hover:bg-gray-800 text-white px-4 py-2 rounded text-sm">Cari</button>
                @if(request('search') || request('mapel_id'))
                    <a href="{{ route('materi-mapel.index') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 px-3 py-2 rounded text-sm">Reset</a>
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
                        <div class="flex gap-2">
                            <a href="{{ route('materi-mapel.show', $m->id) }}" class="bg-gray-600 hover:bg-gray-700 text-white px-3 py-1 rounded text-sm">Lihat</a>
                            <form action="{{ route('materi-mapel.destroy', $m->id) }}" method="POST" onsubmit="return confirm('Hapus materi mapel?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded text-sm">Hapus</button>
                            </form>
                        </div>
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