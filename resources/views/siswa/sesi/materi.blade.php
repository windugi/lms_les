<x-app-layout>
    <x-slot name="header">Materi: {{ $sesi->grup->nama ?? '-' }} — Pertemuan Ke-{{ $sesi->pertemuan_ke }}</x-slot>

    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 space-y-4">
        <a href="{{ route('siswa.sesi.index') }}" class="text-blue-500 hover:underline">← Kembali ke Sesi Saya</a>

        <h3 class="font-bold text-lg">{{ $sesi->grup->paket->nama ?? 'Materi' }}</h3>
        <p class="text-sm text-gray-600">{{ \Carbon\Carbon::parse($sesi->tanggal)->format('d M Y') }} | {{ $sesi->jam_mulai }} - {{ $sesi->jam_selesai }}</p>

        <hr>

        @if($sesi->materi->count() > 0)
            @foreach($sesi->materi as $m)
            <div class="border rounded p-4 mb-4">
                <h4 class="font-semibold">{{ $m->judul }}</h4>
                <p class="text-sm text-gray-600">{{ $m->deskripsi }}</p>

                @if($m->tipe === 'file' && $m->file_path)
                    <a href="{{ asset('storage/'.$m->file_path) }}" target="_blank" class="bg-blue-500 text-white px-4 py-2 rounded inline-block mt-2">Download/Buka File</a>
                @elseif($m->tipe === 'video' && $m->link_url)
                    <iframe src="{{ $m->link_url }}" class="w-full h-64 border rounded mt-2" allowfullscreen></iframe>
                @elseif($m->tipe === 'link' && $m->link_url)
                    <a href="{{ $m->link_url }}" target="_blank" class="text-blue-600 underline mt-2 inline-block">{{ $m->link_url }}</a>
                @endif

                {{-- TUGAS --}}
                @if($m->tugas)
                @php
                    $pengumpulan = \App\Models\PengumpulanTugas::where('tugas_id', $m->tugas->id)
                        ->where('siswa_id', auth()->id())->first();
                @endphp
                <div class="mt-4 p-4 bg-yellow-50 border border-yellow-200 rounded">
                    <p class="font-semibold text-sm">📝 Tugas: {{ $m->tugas->judul }}</p>
                    <p class="text-xs text-gray-600">{{ $m->tugas->deskripsi }}</p>

                    @if($pengumpulan)
                        <div class="mt-2 text-sm text-green-700">
                            ✅ Sudah dikumpulkan pada {{ \Carbon\Carbon::parse($pengumpulan->waktu_kumpul)->format('d M Y H:i') }}
                            @if($pengumpulan->file_path)
                                <a href="{{ asset('storage/'.$pengumpulan->file_path) }}" target="_blank" class="underline ml-2">Lihat File</a>
                            @endif
                        </div>
                        <form action="{{ route('siswa.tugas.destroy', $pengumpulan->id) }}" method="POST" class="mt-1">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-xs text-red-600 underline" onclick="return confirm('Hapus pengumpulan?')">Hapus Pengumpulan</button>
                        </form>
                    @endif

                    <form action="{{ route('siswa.tugas.kumpul', $m->tugas->id) }}" method="POST" enctype="multipart/form-data" class="mt-3 space-y-2">
                        @csrf
                        <input type="file" name="file" class="text-sm">
                        <textarea name="catatan_siswa" class="w-full border rounded px-2 py-1 text-sm" placeholder="Catatan (opsional)">{{ $pengumpulan->catatan_siswa ?? '' }}</textarea>
                        <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded text-sm">{{ $pengumpulan ? 'Update Pengumpulan' : 'Kumpulkan Tugas' }}</button>
                    </form>
                </div>
                @endif
            </div>
            @endforeach
        @else
            <p class="text-gray-500">Belum ada materi untuk sesi ini.</p>
        @endif
    </div>
</x-app-layout>