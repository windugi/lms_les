<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Tambah Mata Pelajaran') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <form action="{{ route('mapel.store') }}" method="POST">
                    @csrf
                    
                    <div class="mb-4">
                        <label class="block text-gray-700">Nama Mapel</label>
                        <input type="text" name="nama" class="w-full border rounded px-3 py-2 mt-1" value="{{ old('nama') }}" required>
                        @error('nama') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700">Kode Mapel (Opsional)</label>
                        <input type="text" name="kode" class="w-full border rounded px-3 py-2 mt-1" value="{{ old('kode') }}">
                        @error('kode') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                            Simpan
                        </button>
                        <a href="{{ route('mapel.index') }}" class="text-gray-600 ml-4">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>