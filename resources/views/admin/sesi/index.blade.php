<x-app-layout>
    <x-slot name="header">
        Data Sesi Les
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
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                {{ session('error') }}
            </div>
        @endif

        <div class="flex justify-between items-center mb-4">
            <a href="{{ route('sesi.create') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                + Tambah Sesi Manual
            </a>

            <form action="{{ route('sesi.index') }}" method="GET" class="flex gap-2">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari grup, paket, tutor..." class="border rounded px-3 py-2 text-sm">
                <button type="submit" class="bg-gray-700 hover:bg-gray-800 text-white px-4 py-2 rounded text-sm">Cari</button>
                @if(request('search'))
                    <a href="{{ route('sesi.index') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 px-3 py-2 rounded text-sm">Reset</a>
                @endif
            </form>
        </div>

        <table class="min-w-full border">
            <thead>
                <tr class="bg-gray-100">
                    <th class="border px-4 py-2">No</th>
                    <th class="border px-4 py-2">Nama Grup</th>
                    <th class="border px-4 py-2">Paket</th>
                    <th class="border px-4 py-2">Tutor</th>
                    <th class="border px-4 py-2">Total Sesi</th>
                    <th class="border px-4 py-2">Sesi Selesai</th>
                    <th class="border px-4 py-2">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($grups as $index => $grup)
                <tr>
                    <td class="border px-4 py-2">{{ $grups->firstItem() + $index }}</td>
                    <td class="border px-4 py-2">{{ $grup->nama }}</td>
                    <td class="border px-4 py-2">
                        {{ $grup->paket->nama ?? '-' }} <br>
                        <span class="text-xs text-gray-500">{{ $grup->paket->mapel->nama ?? '-' }}</span>
                    </td>
                    <td class="border px-4 py-2">{{ $grup->tutor->name ?? '-' }}</td>
                    <td class="border px-4 py-2">{{ $grup->sesi->count() }} sesi</td>
                    <td class="border px-4 py-2">{{ $grup->sesi->where('status', 'selesai')->count() }} selesai</td>
                    <td class="border px-4 py-2">
                        <button type="button"
                            @click="openDetail({
                                id: {{ $grup->id }},
                                nama: '{{ addslashes($grup->nama) }}',
                                paket: '{{ addslashes($grup->paket->nama ?? '') }}',
                                tutor: '{{ addslashes($grup->tutor->name ?? '') }}',
                                jadwal: '{{ $grup->hari_1 ? ucfirst($grup->hari_1) : '' }}{{ $grup->hari_2 ? ' & ' . ucfirst($grup->hari_2) : '' }} - {{ $grup->jam_mulai ?? '' }} s/d {{ $grup->jam_selesai ?? '' }}',
                                sesi: [
                                    @foreach($grup->sesi->sortBy('pertemuan_ke') as $s)
                                    {
                                        id: {{ $s->id }},
                                        pertemuan: {{ $s->pertemuan_ke }},
                                        tanggal: '{{ \Carbon\Carbon::parse($s->tanggal)->format('d M Y') }}',
                                        jam: '{{ $s->jam_mulai }} - {{ $s->jam_selesai }}',
                                        status: '{{ $s->status }}',
                                        tutor: '{{ addslashes($s->tutorUtama->name ?? '') }}',
                                        pengganti: '{{ addslashes($s->tutorPengganti->name ?? '') }}',
                                        key: '{{ $s->aksesKey->kode ?? '' }}'
                                    },
                                    @endforeach
                                ]
                            })"
                            class="bg-gray-500 hover:bg-gray-600 text-white px-3 py-1 rounded">
                            👁️ Detail Sesi
                        </button>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="border px-4 py-2 text-center">Belum ada grup dengan sesi.</td>
                </tr>
                @endforelse
            </tbody>
        </table>

        <div class="mt-4">
            {{ $grups->links() }}
        </div>

        <!-- MODAL DETAIL SESI PER GRUP -->
        <div x-show="showDetail" style="display: none;" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50">
            <div @click.away="showDetail = false" class="bg-white rounded-lg shadow-xl w-full max-w-4xl p-6 max-h-screen overflow-y-auto">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-bold">Detail Sesi: <span x-text="detailGrup?.nama"></span></h3>
                    <button @click="showDetail = false" class="text-gray-500 hover:text-gray-800 text-xl">&times;</button>
                </div>

                <div class="text-sm text-gray-600 mb-4">
                    <p>Paket: <b x-text="detailGrup?.paket"></b> | Tutor: <b x-text="detailGrup?.tutor"></b></p>
                    <p>Jadwal: <b x-text="detailGrup?.jadwal"></b></p>
                </div>

                <table class="min-w-full border text-sm">
                    <thead>
                        <tr class="bg-gray-100">
                            <th class="border px-3 py-2">Pertemuan</th>
                            <th class="border px-3 py-2">Tanggal</th>
                            <th class="border px-3 py-2">Jam</th>
                            <th class="border px-3 py-2">Tutor</th>
                            <th class="border px-3 py-2">Status</th>
                            <th class="border px-3 py-2">Key</th>
                            <th class="border px-3 py-2">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <template x-for="(s, idx) in paginatedSesi" :key="idx">
                            <tr>
                                <td class="border px-3 py-2">Ke-<span x-text="s.pertemuan"></span></td>
                                <td class="border px-3 py-2" x-text="s.tanggal"></td>
                                <td class="border px-3 py-2" x-text="s.jam"></td>
                                <td class="border px-3 py-2">
                                    <span x-text="s.tutor"></span>
                                    <template x-if="s.pengganti">
                                        <span class="text-orange-500"> (Pengganti: <span x-text="s.pengganti"></span>)</span>
                                    </template>
                                </td>
                                <td class="border px-3 py-2">
                                    <span x-text="s.status"></span>
                                </td>
                                <td class="border px-3 py-2">
                                    <template x-if="s.key">
                                        <span class="font-mono bg-gray-100 px-2 py-1 rounded" x-text="s.key"></span>
                                    </template>
                                    <template x-if="!s.key">
                                        <span class="text-gray-400">-</span>
                                    </template>
                                </td>
                                <td class="border px-3 py-2">
                                    <div class="flex gap-1">
                                        <a :href="'/sesi/' + s.id" class="bg-blue-500 hover:bg-blue-600 text-white px-2 py-1 rounded text-xs">Detail</a>
                                        <a :href="'/sesi/' + s.id + '/edit'" class="bg-yellow-500 hover:bg-yellow-600 text-white px-2 py-1 rounded text-xs">Edit</a>
                                        <form :action="'/sesi/' + s.id" method="POST" onsubmit="return confirm('Hapus sesi ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-2 py-1 rounded text-xs">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        </template>
                    </tbody>
                </table>

                <!-- Paginasi Modal (5 per halaman) -->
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