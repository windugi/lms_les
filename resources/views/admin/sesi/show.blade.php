<x-app-layout>
    <x-slot name="header">
        Detail Sesi: {{ $sesi->grup->nama ?? '-' }} — Pertemuan Ke-{{ $sesi->pertemuan_ke }}
    </x-slot>

    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                {{ session('error') }}
            </div>
        @endif

        <!-- Info Sesi -->
        <div class="mb-6 p-4 bg-gray-50 rounded-lg border">
            <p><b>Grup:</b> {{ $sesi->grup->nama ?? '-' }} ({{ $sesi->grup->paket->nama ?? '-' }})</p>
            <p><b>Tanggal:</b> {{ \Carbon\Carbon::parse($sesi->tanggal)->format('d M Y') }} | <b>Jam:</b> {{ $sesi->jam_mulai }} - {{ $sesi->jam_selesai }}</p>
            <p><b>Tutor:</b> {{ $sesi->tutorUtama->name ?? '-' }}
                @if($sesi->tutorPengganti)
                    <span class="text-orange-500">(Pengganti: {{ $sesi->tutorPengganti->name }})</span>
                @endif
            </p>
            <p><b>Status:</b> {{ ucfirst($sesi->status) }}</p>
        </div>

      <!-- Key Aktif -->
        <div class="mb-6 p-4 bg-blue-50 rounded-lg border border-blue-200">
            <h4 class="font-semibold mb-2">Key Sesi</h4>

            @if($sesi->status === 'batal')
                <div class="p-3 bg-red-50 border border-red-200 rounded text-red-700 text-sm">
                    🚫 Sesi ini berstatus <b>Batal/Libur</b>. Key tidak dapat di-generate.
                    Silakan buat <b>Sesi Tambahan</b> di menu Sesi Les (status Terjadwal) untuk menggantikan sesi ini.
                </div>
            @else
                {{-- kode key aktif / tombol generate seperti sebelumnya --}}
                @if($sesi->aksesKey)
                    <div class="flex items-center gap-3 mb-2">
                        <span class="font-mono text-2xl bg-white px-4 py-2 rounded border">{{ $sesi->aksesKey->kode }}</span>
                        <span class="text-xs text-gray-500">Expired: {{ \Carbon\Carbon::parse($sesi->aksesKey->expired_at)->format('d M Y H:i') }}</span>
                    </div>
                    <form action="{{ route('sesi.generate.key', $sesi->id) }}" method="POST" onsubmit="return confirm('Reset key? Key lama tidak berlaku.')">
                        @csrf
                        <button type="submit" class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded">Reset Key</button>
                    </form>
                @else
                    <form action="{{ route('sesi.generate.key', $sesi->id) }}" method="POST">
                        @csrf
                        <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded">Generate Key</button>
                    </form>
                @endif
            @endif
        </div>

        <!-- Daftar Siswa & Kehadiran -->
        <h4 class="font-semibold mb-2">Daftar Siswa & Kehadiran</h4>
        <table class="min-w-full border">
            <thead>
                <tr class="bg-gray-100">
                    <th class="border px-4 py-2">No</th>
                    <th class="border px-4 py-2">Nama Siswa</th>
                    <th class="border px-4 py-2">NIS</th>
                    <th class="border px-4 py-2">Status Kehadiran</th>
                    <th class="border px-4 py-2">Waktu Input</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $kehadiranMap = $sesi->kehadiran->keyBy('siswa_id');
                @endphp
                @forelse($anggota as $index => $a)
                @php $hadir = $kehadiranMap->get($a->siswa_id); @endphp
                <tr>
                    <td class="border px-4 py-2">{{ $index + 1 }}</td>
                    <td class="border px-4 py-2">{{ $a->siswa->name ?? '-' }}</td>
                    <td class="border px-4 py-2">{{ $a->siswa->nis_nip ?? '-' }}</td>
                    <td class="border px-4 py-2">
                        @if($hadir)
                            <span class="bg-green-100 text-green-700 px-2 py-1 rounded text-xs">{{ ucfirst($hadir->status) }}</span>
                        @else
                            <span class="bg-gray-100 text-gray-500 px-2 py-1 rounded text-xs">Belum</span>
                        @endif
                    </td>
                    <td class="border px-4 py-2">
                        {{ $hadir && $hadir->waktu_input ? \Carbon\Carbon::parse($hadir->waktu_input)->format('H:i') : '-' }}
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="border px-4 py-2 text-center">Belum ada anggota di grup ini.</td>
                </tr>
                @endforelse
            </tbody>
        </table>

        <!-- MATERI SESI -->
        <div class="mt-8">
            <h4 class="font-semibold mb-2">Materi Sesi</h4>

            <!-- Form Upload -->
            <form action="{{ route('materi.store', $sesi->id) }}" method="POST" enctype="multipart/form-data" class="mb-4 p-4 bg-gray-50 rounded-lg border">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-sm text-gray-700">Judul</label>
                        <input type="text" name="judul" class="w-full border rounded px-3 py-2 mt-1" required>
                    </div>
                    <div>
                        <label class="block text-sm text-gray-700">Tipe</label>
                        <select name="tipe" id="tipeMateri" class="w-full border rounded px-3 py-2 mt-1" required>
                            <option value="file">File (PDF/dll)</option>
                            <option value="video">Video (URL)</option>
                            <option value="link">Link</option>
                        </select>
                    </div>
                </div>
                <div class="mt-3">
                    <label class="block text-sm text-gray-700">Deskripsi (Opsional)</label>
                    <textarea name="deskripsi" class="w-full border rounded px-3 py-2 mt-1"></textarea>
                </div>
                <div class="mt-3">
                    <label class="block text-sm text-gray-700">File / Link</label>
                    <input type="file" name="file" class="w-full border rounded px-3 py-2 mt-1">
                    <input type="url" name="link_url" class="w-full border rounded px-3 py-2 mt-1" placeholder="https://... (untuk video/link)">
                </div>
                <button type="submit" class="mt-3 bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded">+ Tambah Materi</button>
            </form>

            <!-- Daftar Materi -->
            @if($sesi->materi->count() > 0)
                <ul class="space-y-2">
                    @foreach($sesi->materi as $m)
                    <li class="p-3 border rounded flex justify-between items-center">
                        <div>
                            <p class="font-semibold">{{ $m->judul }}</p>
                            <p class="text-xs text-gray-500">{{ ucfirst($m->tipe) }} • {{ $m->deskripsi }}</p>
                        </div>
                        <div class="flex gap-2">
                            <a href="{{ route('materi.show', $m->id) }}" class="bg-gray-600 hover:bg-gray-700 text-white px-3 py-1 rounded text-sm">Lihat</a>
                            <form action="{{ route('materi.destroy', $m->id) }}" method="POST" onsubmit="return confirm('Hapus materi?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded text-sm">Hapus</button>
                            </form>
                        </div>
                    </li>
                    @endforeach
                </ul>
            @else
                <p class="text-gray-500 text-sm">Belum ada materi untuk sesi ini.</p>
            @endif
        </div>

        <div class="mt-4">
            <a href="{{ route('sesi.index') }}" class="text-gray-600 hover:underline">← Kembali ke daftar Sesi Les</a>
        </div>
    </div>

    <script>
        const tipe = document.getElementById('tipeMateri');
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