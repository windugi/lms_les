<x-app-layout>
    <x-slot name="header">
        Hari Libur
    </x-slot>

    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        <div class="flex justify-between items-center mb-4">
            <a href="{{ route('libur.create') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                + Tambah Libur Manual
            </a>

            <form action="{{ route('libur.index') }}" method="GET" class="flex gap-2">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari tanggal / keterangan..." class="border rounded px-3 py-2 text-sm">
                <button type="submit" class="bg-gray-700 hover:bg-gray-800 text-white px-4 py-2 rounded text-sm">Cari</button>
                @if(request('search'))
                    <a href="{{ route('libur.index') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 px-3 py-2 rounded text-sm">Reset</a>
                @endif
            </form>
        </div>

        <table class="min-w-full border">
            <thead>
                <tr class="bg-gray-100">
                    <th class="border px-4 py-2">No</th>
                    <th class="border px-4 py-2">Tanggal</th>
                    <th class="border px-4 py-2">Keterangan</th>
                    <th class="border px-4 py-2">Sumber</th>
                    <th class="border px-4 py-2">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($liburs as $index => $libur)
                <tr>
                    <td class="border px-4 py-2">{{ $liburs->firstItem() + $index }}</td>
                    <td class="border px-4 py-2">{{ \Carbon\Carbon::parse($libur->tanggal)->format('d M Y') }}</td>
                    <td class="border px-4 py-2">{{ $libur->keterangan ?? '-' }}</td>
                    <td class="border px-4 py-2">{{ ucfirst($libur->sumber) }}</td>
                    <td class="border px-4 py-2">
                        <form action="{{ route('libur.destroy', $libur->id) }}" method="POST" onsubmit="return confirm('Yakin hapus?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="border px-4 py-2 text-center">Belum ada data libur manual.</td>
                </tr>
                @endforelse
            </tbody>
        </table>

        <div class="mt-4">
            {{ $liburs->links() }}
        </div>
    </div>
</x-app-layout>