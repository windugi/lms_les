<x-app-layout>
    <x-slot name="header">
        Buat Laporan Siswa
    </x-slot>

    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
        @if(session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">{{ session('error') }}</div>
        @endif

        <form action="{{ route('tutor.report.store') }}" method="POST">
            @csrf

            <div class="mb-4">
                <label class="block text-gray-700">Pilih Siswa</label>
                <select name="siswa_id" class="w-full border rounded px-3 py-2 mt-1" required>
                    <option value="">-- Pilih Siswa --</option>
                    @foreach($siswas as $s)
                        <option value="{{ $s->siswa_id }}" {{ old('siswa_id') == $s->siswa_id ? 'selected' : '' }}>
                            {{ $s->siswa->name ?? '-' }} ({{ $s->siswa->nis_nip ?? '-' }}) — {{ $s->grup->nama ?? '' }}
                        </option>
                    @endforeach
                </select>
                @error('siswa_id') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-gray-700">Bulan</label>
                    <select name="bulan" class="w-full border rounded px-3 py-2 mt-1" required>
                        @foreach(['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'] as $i => $b)
                            <option value="{{ $i + 1 }}" {{ old('bulan', now()->month) == $i + 1 ? 'selected' : '' }}>{{ $b }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-gray-700">Tahun</label>
                    <input type="number" name="tahun" class="w-full border rounded px-3 py-2 mt-1" value="{{ old('tahun', now()->year) }}" required>
                </div>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700">Judul</label>
                <input type="text" name="judul" class="w-full border rounded px-3 py-2 mt-1" value="{{ old('judul') }}" required>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700">Isi Laporan</label>
                <textarea name="isi" rows="6" class="w-full border rounded px-3 py-2 mt-1" required>{{ old('isi') }}</textarea>
            </div>

            <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">Simpan</button>
            <a href="{{ route('tutor.report.index') }}" class="text-gray-600 ml-4">Batal</a>
        </form>
    </div>
</x-app-layout>