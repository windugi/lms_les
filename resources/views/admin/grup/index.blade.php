<x-app-layout>
    <x-slot name="header">
        Data Grup Les
    </x-slot>

    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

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
            <a href="{{ route('grup.create') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                + Tambah Grup
            </a>

            <form action="{{ route('grup.index') }}" method="GET" class="flex gap-2">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari grup, paket, tutor..." class="border rounded px-3 py-2 text-sm">
                <button type="submit" class="bg-gray-700 hover:bg-gray-800 text-white px-4 py-2 rounded text-sm">Cari</button>
                @if(request('search'))
                    <a href="{{ route('grup.index') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 px-3 py-2 rounded text-sm">Reset</a>
                @endif
            </form>
        </div>
        
        <table class="min-w-full border">
            <thead>
                <tr class="bg-gray-100">
                    <th class="border px-4 py-2">No</th>
                    <th class="border px-4 py-2">Nama Grup</th>
                    <th class="border px-4 py-2">Paket Les</th>
                    <th class="border px-4 py-2">Tutor</th>
                    <th class="border px-4 py-2">Kapasitas</th>
                    <th class="border px-4 py-2">Status</th>
                    <th class="border px-4 py-2">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($grups as $index => $grup)
                <tr>
                    <td class="border px-4 py-2">{{ $grups->firstItem() + $index }}</td>
                    <td class="border px-4 py-2">{{ $grup->nama }}</td>
                    <td class="border px-4 py-2">
                        {{ $grup->paket->nama ?? '-' }}
                        @if($grup->paket && $grup->paket->mapel)
                            <span class="text-gray-500 text-sm">({{ $grup->paket->mapel->nama }})</span>
                        @endif
                    </td>
                    <td class="border px-4 py-2">{{ $grup->tutor->name ?? '-' }}</td>
                    <td class="border px-4 py-2">{{ $grup->kapasitas }} siswa</td>
                    <td class="border px-4 py-2">
                        @if($grup->is_active)
                            <span class="bg-green-100 text-green-700 px-2 py-1 rounded text-xs">Aktif</span>
                        @else
                            <span class="bg-red-100 text-red-700 px-2 py-1 rounded text-xs">Nonaktif</span>
                        @endif
                    </td>
                <td class="border px-4 py-2">
                    <div class="flex gap-2">
                        <a href="{{ route('grup.siswa.index', $grup->id) }}" class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded">Anggota</a>
                        <a href="{{ route('grup.edit', $grup->id) }}" class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded">Edit</a>
                        <form action="{{ route('grup.destroy', $grup->id) }}" method="POST" onsubmit="return confirm('Yakin hapus?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded">Hapus</button>
                        </form>
                    </div>
                </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="border px-4 py-2 text-center">Belum ada data grup.</td>
                </tr>
                @endforelse
            </tbody>
        </table>

        <div class="mt-4">
            {{ $grups->links() }}
        </div>
    </div>
</x-app-layout>