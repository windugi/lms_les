<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Data Paket Les') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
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
                    <a href="{{ route('paket.create') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                        + Tambah Paket Les
                    </a>

                    <form action="{{ route('paket.index') }}" method="GET" class="flex gap-2">
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama paket / mapel..." class="border rounded px-3 py-2 text-sm">
                        <button type="submit" class="bg-gray-700 hover:bg-gray-800 text-white px-4 py-2 rounded text-sm">Cari</button>
                        @if(request('search'))
                            <a href="{{ route('paket.index') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 px-3 py-2 rounded text-sm">Reset</a>
                        @endif
                    </form>
                </div>

                <table class="min-w-full border">
                    <thead>
                        <tr class="bg-gray-100">
                            <th class="border px-4 py-2">No</th>
                            <th class="border px-4 py-2">Nama Paket</th>
                            <th class="border px-4 py-2">Mapel</th>
                            <th class="border px-4 py-2">Jumlah Sesi</th>
                            <th class="border px-4 py-2">Durasi</th>
                            <th class="border px-4 py-2">Tarif</th>
                            <th class="border px-4 py-2">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pakets as $index => $paket)
                        <tr>
                            <td class="border px-4 py-2">{{ $pakets->firstItem() + $index }}</td>
                            <td class="border px-4 py-2">{{ $paket->nama }}</td>
                            <td class="border px-4 py-2">{{ $paket->mapel->nama ?? '-' }}</td>
                            <td class="border px-4 py-2">{{ $paket->jumlah_sesi }} sesi</td>
                            <td class="border px-4 py-2">{{ $paket->durasi_menit }} menit</td>
                            <td class="border px-4 py-2">Rp {{ number_format($paket->tarif, 0, ',', '.') }}</td>
                            <td class="border px-4 py-2">
                                <div class="flex gap-2">
                                    <a href="{{ route('paket.edit', $paket->id) }}" class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded">Edit</a>
                                    <form action="{{ route('paket.destroy', $paket->id) }}" method="POST" onsubmit="return confirm('Yakin hapus?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="border px-4 py-2 text-center">Belum ada data paket les.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>

                <div class="mt-4">
                    {{ $pakets->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>