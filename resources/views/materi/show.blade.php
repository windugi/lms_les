<x-app-layout>
    <x-slot name="header">
        Preview Materi: {{ $materi->judul }}
    </x-slot>

    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

        <!-- Info Materi -->
        <div class="mb-4 p-4 bg-gray-50 rounded-lg border">
            <h3 class="text-lg font-bold">{{ $materi->judul }}</h3>
            <p class="text-sm text-gray-600 mt-1">
                Sesi: {{ $materi->sesi->grup->nama ?? '-' }} — Pertemuan Ke-{{ $materi->sesi->pertemuan_ke ?? '-' }} <br>
                Tanggal: {{ $materi->sesi ? \Carbon\Carbon::parse($materi->sesi->tanggal)->format('d M Y') : '-' }} <br>
                Tipe: {{ ucfirst($materi->tipe) }}
            </p>
            @if($materi->deskripsi)
                <p class="text-sm text-gray-600 mt-2">{{ $materi->deskripsi }}</p>
            @endif
        </div>

        <!-- Konten Materi -->
        <div class="mb-4">
            @if($materi->tipe === 'file' && $materi->file_path)
                <iframe src="{{ asset('storage/' . $materi->file_path) }}" class="w-full h-screen border rounded"></iframe>
                <div class="mt-2">
                    <a href="{{ asset('storage/' . $materi->file_path) }}" target="_blank" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded">Buka di Tab Baru / Download</a>
                </div>
            @elseif($materi->tipe === 'video' && $materi->link_url)
                <div class="aspect-w-16 aspect-h-9">
                    <iframe src="{{ $materi->link_url }}" class="w-full h-96 border rounded" allowfullscreen></iframe>
                </div>
                <a href="{{ $materi->link_url }}" target="_blank" class="mt-2 inline-block bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded">Buka Video di Tab Baru</a>
            @elseif($materi->tipe === 'link' && $materi->link_url)
                <div class="p-4 bg-gray-50 rounded-lg border">
                    <p class="text-gray-700">Link: <a href="{{ $materi->link_url }}" target="_blank" class="text-blue-600 underline">{{ $materi->link_url }}</a></p>
                    <a href="{{ $materi->link_url }}" target="_blank" class="mt-2 inline-block bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded">Buka Link</a>
                </div>
            @else
                <p class="text-gray-500">Konten materi belum tersedia.</p>
            @endif
        </div>

        <!-- Tombol Kembali -->
        <div>
            <a href="{{ url()->previous() }}" class="text-gray-600 hover:underline">← Kembali</a>
        </div>
    </div>
</x-app-layout>