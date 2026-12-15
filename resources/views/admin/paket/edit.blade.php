<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Paket Les') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <form action="{{ route('paket.update', $paket->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <label class="block text-gray-700">Nama Paket</label>
                        <input type="text" name="nama" class="w-full border rounded px-3 py-2 mt-1" value="{{ old('nama', $paket->nama) }}" required>
                        @error('nama') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700">Mata Pelajaran</label>
                        <select name="mapel_id" class="w-full border rounded px-3 py-2 mt-1" required>
                            @foreach($mapels as $mapel)
                                <option value="{{ $mapel->id }}" {{ old('mapel_id', $paket->mapel_id) == $mapel->id ? 'selected' : '' }}>{{ $mapel->nama }}</option>
                            @endforeach
                        </select>
                        @error('mapel_id') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700">Jumlah Sesi</label>
                        <input type="number" name="jumlah_sesi" class="w-full border rounded px-3 py-2 mt-1" value="{{ old('jumlah_sesi', $paket->jumlah_sesi) }}" required>
                        @error('jumlah_sesi') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700">Frekuensi Per Minggu</label>
                        <select name="frekuensi_per_minggu" class="w-full border rounded px-3 py-2 mt-1" required>
                            <option value="1" {{ old('frekuensi_per_minggu', $paket->frekuensi_per_minggu) == 1 ? 'selected' : '' }}>1x seminggu</option>
                            <option value="2" {{ old('frekuensi_per_minggu', $paket->frekuensi_per_minggu) == 2 ? 'selected' : '' }}>2x seminggu</option>
                        </select>
                        @error('frekuensi_per_minggu') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700">Durasi (Menit)</label>
                        <input type="number" name="durasi_menit" class="w-full border rounded px-3 py-2 mt-1" value="{{ old('durasi_menit', $paket->durasi_menit) }}" required>
                        @error('durasi_menit') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>

                   <div class="mb-4">
                        <label class="block text-gray-700">Tarif (Rp)</label>
                        <input type="text" name="tarif" class="w-full border rounded px-3 py-2 mt-1" 
                            value="{{ old('tarif', number_format($paket->tarif, 0, '', '')) }}" 
                            placeholder="Contoh: 800000 atau 800.000" required>
                        @error('tarif') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700">Deskripsi (Opsional)</label>
                        <textarea name="deskripsi" class="w-full border rounded px-3 py-2 mt-1">{{ old('deskripsi', $paket->deskripsi) }}</textarea>
                        @error('deskripsi') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                            Update
                        </button>
                        <a href="{{ route('paket.index') }}" class="text-gray-600 ml-4">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
   <script>
        const tarifInput = document.querySelector('input[name="tarif"]');
        
        // Format nilai awal saat halaman dibuka (pastikan hanya angka dulu)
        if (tarifInput.value) {
            let cleanValue = tarifInput.value.replace(/[^0-9]/g, '');
            tarifInput.value = parseInt(cleanValue, 10).toLocaleString('id-ID');
        }

        tarifInput.addEventListener('input', function(e) {
            let value = this.value.replace(/[^0-9]/g, '');
            if (value) {
                this.value = parseInt(value, 10).toLocaleString('id-ID');
            }
        });
    </script>
</x-app-layout>