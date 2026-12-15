<x-app-layout>
    <x-slot name="header">
        Edit Grup Les
    </x-slot>

    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
        <form action="{{ route('grup.update', $grup->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label class="block text-gray-700">Nama Grup</label>
                <input type="text" name="nama" class="w-full border rounded px-3 py-2 mt-1" value="{{ old('nama', $grup->nama) }}" required>
                @error('nama') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div class="mb-4">
                <label class="block text-gray-700">Paket Les</label>
                <select name="paket_id" class="w-full border rounded px-3 py-2 mt-1" required>
                    @foreach($pakets as $paket)
                        <option value="{{ $paket->id }}" {{ old('paket_id', $grup->paket_id) == $paket->id ? 'selected' : '' }}>
                            {{ $paket->nama }} - {{ $paket->mapel->nama ?? '' }}
                        </option>
                    @endforeach
                </select>
                @error('paket_id') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div class="mb-4">
                <label class="block text-gray-700">Tutor</label>
                <select name="tutor_id" class="w-full border rounded px-3 py-2 mt-1" required>
                    @foreach($tutors as $tutor)
                        <option value="{{ $tutor->id }}" {{ old('tutor_id', $grup->tutor_id) == $tutor->id ? 'selected' : '' }}>
                            {{ $tutor->name }}
                        </option>
                    @endforeach
                </select>
                @error('tutor_id') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div class="mb-4">
                <label class="block text-gray-700">Kapasitas Siswa</label>
                <input type="number" name="kapasitas" class="w-full border rounded px-3 py-2 mt-1" value="{{ old('kapasitas', $grup->kapasitas) }}" required>
                @error('kapasitas') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>
            
            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-gray-700">Hari Les (1)</label>
                    <select name="hari_1" class="w-full border rounded px-3 py-2 mt-1" required>
                        <option value="">-- Pilih Hari --</option>
                        @foreach(['senin','selasa','rabu','kamis','jumat','sabtu','minggu'] as $hari)
                            <option value="{{ $hari }}" {{ old('hari_1', $grup->hari_1) == $hari ? 'selected' : '' }}>{{ ucfirst($hari) }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-gray-700">Hari Les (2 - Opsional)</label>
                    <select name="hari_2" class="w-full border rounded px-3 py-2 mt-1">
                        <option value="">-- Tidak ada --</option>
                        @foreach(['senin','selasa','rabu','kamis','jumat','sabtu','minggu'] as $hari)
                            <option value="{{ $hari }}" {{ old('hari_2', $grup->hari_2) == $hari ? 'selected' : '' }}>{{ ucfirst($hari) }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-gray-700">Jam Mulai</label>
                    <input type="time" name="jam_mulai" class="w-full border rounded px-3 py-2 mt-1" value="{{ old('jam_mulai', $grup->jam_mulai) }}" required>
                </div>
                <div>
                    <label class="block text-gray-700">Jam Selesai</label>
                    <input type="time" name="jam_selesai" class="w-full border rounded px-3 py-2 mt-1" value="{{ old('jam_selesai', $grup->jam_selesai) }}" required>
                </div>
            </div>
            <div class="mb-4">
                <label class="inline-flex items-center">
                    <input type="checkbox" name="is_active" value="1" class="rounded border-gray-300" {{ old('is_active', $grup->is_active) ? 'checked' : '' }}>
                    <span class="ml-2 text-gray-700">Grup Aktif</span>
                </label>
            </div>

            <div>
                <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                    Update
                </button>
                <a href="{{ route('grup.index') }}" class="text-gray-600 ml-4">Batal</a>
            </div>
        </form>
    </div>
</x-app-layout> 