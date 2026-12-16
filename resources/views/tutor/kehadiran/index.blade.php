<x-app-layout>
    <x-slot name="header">
        Kehadiran
    </x-slot>

    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6"
         x-data="{
            showDetail: false,
            detailGrup: null,
            modalPage: 1,
            perPage: 5,
            openDetail(grup) {
                this.modalPage = 1;
                this.detailGrup = grup;
                this.showDetail = true;
            },
            get modalTotalPages() {
                if (!this.detailGrup || !this.detailGrup.sesi) return 1;
                return Math.ceil(this.detailGrup.sesi.length / this.perPage);
            },
            get paginatedSesi() {
                if (!this.detailGrup || !this.detailGrup.sesi) return [];
                const start = (this.modalPage - 1) * this.perPage;
                return this.detailGrup.sesi.slice(start, start + this.perPage);
            }
         }">

        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">{{ session('success') }}</div>
        @endif

        <div class="flex justify-end mb-4">
            <form action="{{ route('tutor.kehadiran.index') }}" method="GET" class="flex gap-2">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari grup / paket..." class="border rounded px-3 py-2 text-sm">
                <button type="submit" class="bg-gray-700 hover:bg-gray-800 text-white px-4 py-2 rounded text-sm">Cari</button>
                @if(request('search'))
                    <a href="{{ route('tutor.kehadiran.index') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 px-3 py-2 rounded text-sm">Reset</a>
                @endif
            </form>
        </div>

        <table class="min-w-full border">
            <thead>
                <tr class="bg-gray-100">
                    <th class="border px-4 py-2">No</th>
                    <th class="border px-4 py-2">Nama Grup</th>
                    <th class="border px-4 py-2">Paket</th>
                    <th class="border px-4 py-2">Total Sesi</th>
                    <th class="border px-4 py-2">Kehadiran Siswa</th>
                    <th class="border px-4 py-2">Absen Tutor</th>
                    <th class="border px-4 py-2">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($data as $index => $row)
                <tr>
                    <td class="border px-4 py-2">{{ $data->firstItem() + $index }}</td>
                    <td class="border px-4 py-2">{{ $row['grup']->nama }}</td>
                    <td class="border px-4 py-2">{{ $row['grup']->paket->nama ?? '-' }}</td>
                    <td class="border px-4 py-2">{{ $row['total_sesi'] }} sesi</td>
                    <td class="border px-4 py-2">{{ $row['siswa_hadir'] }} / {{ $row['total_siswa'] }} hadir</td>
                    <td class="border px-4 py-2">{{ $row['tutor_hadir'] }} / {{ $row['total_sesi'] }} sesi</td>
                    <td class="border px-4 py-2">
                        <button type="button"
                            @click="openDetail({
                                nama: '{{ addslashes($row['grup']->nama) }}',
                                paket: '{{ addslashes($row['grup']->paket->nama ?? '') }}',
                                sesi: [
                                    @foreach($row['sesi'] as $s)
                                    {
                                        id: {{ $s->id }},
                                        pertemuan: {{ $s->pertemuan_ke }},
                                        tanggal: '{{ \Carbon\Carbon::parse($s->tanggal)->format('d M Y') }}',
                                        jam: '{{ $s->jam_mulai }} - {{ $s->jam_selesai }}',
                                        status: '{{ $s->status }}',
                                        hadirSiswa: {{ $s->kehadiran->where('status', 'hadir')->count() }},
                                        totalSiswa: {{ $s->kehadiran->count() }},
                                        tutorAbsen: '{{ isset($kehadiranTutor[$s->id]) ? ucfirst($kehadiranTutor[$s->id]->status) : 'Belum' }}'
                                    },
                                    @endforeach
                                ]
                            })"
                            class="bg-gray-500 hover:bg-gray-600 text-white px-3 py-1 rounded">
                            👁️ Detail
                        </button>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="border px-4 py-2 text-center">Belum ada data grup.</td>
                </tr>
                @endforelse
            </tbody>
        </table>

        <div class="mt-4">{{ $data->links() }}</div>

        <!-- MODAL DETAIL SESI PER GRUP -->
        <div x-show="showDetail" style="display: none;" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50">
            <div @click.away="showDetail = false" class="bg-white rounded-lg shadow-xl w-full max-w-4xl p-6 max-h-screen overflow-y-auto">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-bold">Detail Kehadiran: <span x-text="detailGrup?.nama"></span></h3>
                    <button @click="showDetail = false" class="text-gray-500 hover:text-gray-800 text-xl">&times;</button>
                </div>

                <div class="text-sm text-gray-600 mb-3">
                    <p>Paket: <b x-text="detailGrup?.paket"></b></p>
                </div>

                <table class="min-w-full border text-sm">
                    <thead>
                        <tr class="bg-gray-100">
                            <th class="border px-3 py-2">Pertemuan</th>
                            <th class="border px-3 py-2">Tanggal</th>
                            <th class="border px-3 py-2">Jam</th>
                            <th class="border px-3 py-2">Status Sesi</th>
                            <th class="border px-3 py-2">Siswa Hadir</th>
                            <th class="border px-3 py-2">Tutor</th>
                            <th class="border px-3 py-2">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <template x-for="(s, idx) in paginatedSesi" :key="idx">
                            <tr>
                                <td class="border px-3 py-2">Ke-<span x-text="s.pertemuan"></span></td>
                                <td class="border px-3 py-2" x-text="s.tanggal"></td>
                                <td class="border px-3 py-2" x-text="s.jam"></td>
                                <td class="border px-3 py-2" x-text="s.status"></td>
                                <td class="border px-3 py-2">
                                    <span x-text="s.hadirSiswa"></span> / <span x-text="s.totalSiswa"></span> hadir
                                </td>
                                <td class="border px-3 py-2" x-text="s.tutorAbsen"></td>
                                <td class="border px-3 py-2">
                                    <a :href="'/sesi/' + s.id" class="bg-blue-500 hover:bg-blue-600 text-white px-2 py-1 rounded text-xs">Detail</a>
                                </td>
                            </tr>
                        </template>
                    </tbody>
                </table>

                <!-- Paginasi Modal -->
                <div class="mt-4 flex justify-between items-center">
                    <button @click="modalPage = Math.max(1, modalPage - 1)"
                        :disabled="modalPage <= 1"
                        class="px-3 py-1 rounded border text-sm disabled:opacity-50"
                        :class="modalPage <= 1 ? 'bg-gray-100' : 'bg-white hover:bg-gray-100'">
                        ← Sebelumnya
                    </button>
                    <span class="text-sm text-gray-600">
                        Halaman <span x-text="modalPage"></span> dari <span x-text="modalTotalPages"></span>
                    </span>
                    <button @click="modalPage = Math.min(modalTotalPages, modalPage + 1)"
                        :disabled="modalPage >= modalTotalPages"
                        class="px-3 py-1 rounded border text-sm disabled:opacity-50"
                        :class="modalPage >= modalTotalPages ? 'bg-gray-100' : 'bg-white hover:bg-gray-100'">
                        Berikutnya →
                    </button>
                </div>

                <div class="mt-4 flex justify-end">
                    <button @click="showDetail = false" class="bg-gray-700 hover:bg-gray-800 text-white px-4 py-2 rounded">Tutup</button>
                </div>
            </div>
        </div>

    </div>
</x-app-layout>