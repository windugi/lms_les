<x-app-layout>
    <x-slot name="header">
        Tambah Materi Mapel
    </x-slot>

    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
        <form action="{{ route('materi-mapel.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-4">
                <label class="block text-gray-700">Mapel</label>
                <select name="mapel_id" class="w-full border rounded px-3 py-2 mt-1" required>
                    <option value="">-- Pilih Mapel --</option>
                    @foreach($mapels as $m)
                        <option value="{{ $m->id }}" {{ old('mapel_id') == $m->id ? 'selected' : '' }}>{{ $m->nama }}</option>
                    @endforeach
                </select>
                @error('mapel_id') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div class="mb-4">
                <label class="block text-gray-700">Judul</label>
                <input type="text" name="judul" class="w-full border rounded px-3 py-2 mt-1" value="{{ old('judul') }}" required>
                @error('judul') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div class="mb-4">
                <label class="block text-gray-700">Deskripsi (Opsional)</label>
                <textarea name="deskripsi" class="w-full border rounded px-3 py-2 mt-1">{{ old('deskripsi') }}</textarea>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700">Tipe</label>
                <select name="tipe" id="tipeMapel" class="w-full border rounded px-3 py-2 mt-1" required>
                    <option value="file" {{ old('tipe') == 'file' ? 'selected' : '' }}>File (PDF/dll)</option>
                    <option value="video" {{ old('tipe') == 'video' ? 'selected' : '' }}>Video (URL)</option>
                    <option value="link" {{ old('tipe') == 'link' ? 'selected' : '' }}>Link</option>
                </select>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700">File / Link</label>
                <input type="file" name="file" class="w-full border rounded px-3 py-2 mt-1">
                <input type="url" name="link_url" class="w-full border rounded px-3 py-2 mt-1" placeholder="https://..." value="{{ old('link_url') }}">
            </div>

            <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">Simpan</button>
            <a href="{{ route('materi-mapel.index') }}" class="text-gray-600 ml-4">Batal</a>
        </form>
    </div>

    <script>
        const tipe = document.getElementById('tipeMapel');
        const fileInput = document.querySelector('input[name="file"]');
        const linkInput = document.querySelector('input[name="link_url"]');
        function toggle() {
            if (tipe.value === 'file') {
                fileInput.style.display = 'block';
                linkInput.style.display = 'none';
            } else {
                fileInput.style.display = 'none';
                linkInput.style.display = 'block';
            }
        }
        tipe.addEventListener('change', toggle);
        toggle();
    </script>
</x-app-layout>