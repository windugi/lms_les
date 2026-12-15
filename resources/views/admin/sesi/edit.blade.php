<x-app-layout>
    <x-slot name="header">
        Edit Sesi Les
    </x-slot>

    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

        @if(session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                {{ session('error') }}
            </div>
        @endif

        <form action="{{ route('sesi.update', $sesi->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label class="block text-gray-700">Grup</label>
                <select name="grup_id" class="w-full border rounded px-3 py-2 mt-1" required>
                    @foreach($grups as $grup)
                        <option value="{{ $grup->id }}" {{ old('grup_id', $sesi->grup_id) == $grup->id ? 'selected' : '' }}>
                            {{ $grup->nama }} - {{ $grup->paket->nama ?? '' }}
                        </option>
                    @endforeach
                </select>
                @error('grup_id') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div class="mb-4">
                <label class="block text-gray-700">Tutor Utama</label>
                <select name="tutor_id" class="w-full border rounded px-3 py-2 mt-1" required>
                    @foreach($tutors as $tutor)
                        <option value="{{ $tutor->id }}" {{ old('tutor_id', $sesi->tutor_id) == $tutor->id ? 'selected' : '' }}>
                            {{ $tutor->name }}
                        </option>
                    @endforeach
                </select>
                @error('tutor_id') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div class="mb-4">
                <label class="block text-gray-700">Tutor Pengganti (Opsional)</label>
                <select name="tutor_pengganti_id" class="w-full border rounded px-3 py-2 mt-1">
                    <option value="">-- Tidak ada --</option>
                    @foreach($tutors as $tutor)
                        <option value="{{ $tutor->id }}" {{ old('tutor_pengganti_id', $sesi->tutor_pengganti_id) == $tutor->id ? 'selected' : '' }}>
                            {{ $tutor->name }}
                        </option>
                    @endforeach
                </select>
                @error('tutor_pengganti_id') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div class="mb-4">
                <label class="block text-gray-700">Pertemuan Ke-</label>
                <input type="number" name="pertemuan_ke" class="w-full border rounded px-3 py-2 mt-1" value="{{ old('pertemuan_ke', $sesi->pertemuan_ke) }}" required>
                @error('pertemuan_ke') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div class="mb-4">
                <label class="block text-gray-700">Tanggal</label>
                <input type="date" name="tanggal" class="w-full border rounded px-3 py-2 mt-1" value="{{ old('tanggal', $sesi->tanggal) }}" required>
                @error('tanggal') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-gray-700">Jam Mulai</label>
                    <input type="time" name="jam_mulai" class="w-full border rounded px-3 py-2 mt-1" value="{{ old('jam_mulai', $sesi->jam_mulai) }}" required>
                </div>
                <div>
                    <label class="block text-gray-700">Jam Selesai</label>
                    <input type="time" name="jam_selesai" class="w-full border rounded px-3 py-2 mt-1" value="{{ old('jam_selesai', $sesi->jam_selesai) }}" required>
                </div>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700">Status</label>
                <select name="status" class="w-full border rounded px-3 py-2 mt-1" required>
                    @foreach(['terjadwal', 'berlangsung', 'selesai', 'batal'] as $status)
                        <option value="{{ $status }}" {{ old('status', $sesi->status) == $status ? 'selected' : '' }}>
                            {{ ucfirst($status) }}
                        </option>
                    @endforeach
                </select>
                @error('status') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div>
                <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                    Update
                </button>
                <a href="{{ route('sesi.index') }}" class="text-gray-600 ml-4">Batal</a>
            </div>
        </form>
    </div>
</x-app-layout>