<x-app-layout>
    <x-slot name="header">
        Preview Materi Mapel: {{ $materi->judul }}
    </x-slot>

    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

        <div class="mb-4 p-4 bg-gray-50 rounded-lg border">
            <h3 class="text-lg font-bold">{{ $materi->judul }}</h3>
            <p class="text-sm text-gray-600 mt-1">
                Mapel: {{ $materi->mapel->nama ?? '-' }} <br>
                Tipe: {{ ucfirst($materi->tipe) }} <br>
                Uploader: {{ $materi->uploader->name ?? '-' }}
            </p>
            @if($materi->deskripsi)
                <p class="text-sm text-gray-600 mt-2">{{ $materi->deskripsi }}</p>
            @endif
        </div>

        <div class="mb-4">
            @if($materi->tipe === 'file' && $materi->file_path)
                <iframe src="{{ asset('storage/' . $materi->file_path) }}" class="w-full h-screen border rounded"></iframe>
                <div class="mt-2">
                    <a href="{{ asset('storage/' . $materi->file_path) }}" target="_blank" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded">Buka di Tab Baru / Download</a>
                </div>
            @elseif($materi->tipe === 'video' && $materi->link_url)
                <iframe src="{{ $materi->link_url }}" class="w-full h-96 border rounded" allowfullscreen></iframe>
                <a href="{{ $materi->link_url }}" target="_blank" class="mt-2 inline-block bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded">Buka Video di Tab Baru</a>
            @elseif($materi->tipe === 'link' && $materi->link_url)
                <div class="p-4 bg-gray-50 rounded-lg border">
                    <p class="text-gray-700">Link: <a href="{{ $materi->link_url }}" target="_blank" class="text-blue-600 underline">{{ $materi->link_url }}</a></p>
                </div>
            @else
                <p class="text-gray-500">Konten belum tersedia.</p>
            @endif
        </div>

        <a href="{{ route('tutor.curriculum.index') }}" class="text-gray-600 hover:underline">← Kembali ke Curriculum</a>
    </div>
</x-app-layout>