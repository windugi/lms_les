<x-app-layout>
    <x-slot name="header">
        Tambah Hari Libur
    </x-slot>

    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
        <form action="{{ route('libur.store') }}" method="POST">
            @csrf
            <div class="mb-4">
                <label class="block text-gray-700">Tanggal</label>
                <input type="date" name="tanggal" class="w-full border rounded px-3 py-2 mt-1" value="{{ old('tanggal') }}" required>
                @error('tanggal') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>
            <div class="mb-4">
                <label class="block text-gray-700">Keterangan (Opsional)</label>
                <input type="text" name="keterangan" class="w-full border rounded px-3 py-2 mt-1" value="{{ old('keterangan') }}">
            </div>
            <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">Simpan</button>
            <a href="{{ route('libur.index') }}" class="text-gray-600 ml-4">Batal</a>
        </form>
    </div>
</x-app-layout>