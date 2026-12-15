<x-app-layout>
    <x-slot name="header">
        Hi, Welcomeback!
    </x-slot>

    <div class="space-y-6">

        <!-- BARIS 1: 4 KARTU GRADASI -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="rounded-2xl p-5 text-white shadow-md bg-gradient-to-r from-emerald-400 to-emerald-500 flex items-center justify-between">
                <div>
                    <p class="text-sm opacity-80">Total Siswa</p>
                    <p class="text-3xl font-bold">{{ $totalSiswa }}</p>
                    <p class="text-xs opacity-80 mt-1">Terdaftar</p>
                </div>
                <div class="bg-white/20 rounded-full w-12 h-12 flex items-center justify-center text-2xl">👨‍🎓</div>
            </div>
            <div class="rounded-2xl p-5 text-white shadow-md bg-gradient-to-r from-blue-400 to-blue-500 flex items-center justify-between">
                <div>
                    <p class="text-sm opacity-80">Total Tutor</p>
                    <p class="text-3xl font-bold">{{ $totalTutor }}</p>
                    <p class="text-xs opacity-80 mt-1">Pengajar</p>
                </div>
                <div class="bg-white/20 rounded-full w-12 h-12 flex items-center justify-center text-2xl">👩‍🏫</div>
            </div>
            <div class="rounded-2xl p-5 text-white shadow-md bg-gradient-to-r from-rose-400 to-rose-500 flex items-center justify-between">
                <div>
                    <p class="text-sm opacity-80">Total Grup</p>
                    <p class="text-3xl font-bold">{{ $totalGrup }}</p>
                    <p class="text-xs opacity-80 mt-1">Grup Aktif</p>
                </div>
                <div class="bg-white/20 rounded-full w-12 h-12 flex items-center justify-center text-2xl">👥</div>
            </div>
            <div class="rounded-2xl p-5 text-white shadow-md bg-gradient-to-r from-amber-400 to-orange-500 flex items-center justify-between">
                <div>
                    <p class="text-sm opacity-80">Total Pembayaran</p>
                    <p class="text-2xl font-bold">Rp {{ number_format($bayarBulanIni, 0, ',', '.') }}</p>
                    <p class="text-xs opacity-80 mt-1">
                        {{ $growthBayar >= 0 ? '↑' : '↓' }} {{ number_format(abs($growthBayar), 1) }}% bulan ini
                    </p>
                </div>
                <div class="bg-white/20 rounded-full w-12 h-12 flex items-center justify-center text-2xl">💰</div>
            </div>
        </div>

        <!-- BARIS 2: GRAFIK BESAR + KARTU MINI -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
            <!-- Grafik Area Smooth (2/3 lebar) -->
            <div class="lg:col-span-2 bg-white rounded-2xl shadow-sm p-6">
                <div class="flex justify-between items-center mb-2">
                    <h3 class="font-bold text-gray-800">Statistik Pembayaran</h3>
                    <span class="text-xs text-gray-500">7 Hari Terakhir</span>
                </div>
                <p class="text-xs text-gray-400 mb-4">Total pendapatan harian dari pembayaran les.</p>
                <canvas id="chartArea" height="120"></canvas>
            </div>

            <!-- Kartu Status Sesi (1/3) -->
            <div class="bg-white rounded-2xl shadow-sm p-6 flex flex-col">
                <h3 class="font-bold text-gray-800 mb-2">Status Sesi</h3>
                <p class="text-xs text-gray-400 mb-4">Distribusi seluruh jadwal sesi les.</p>
                <canvas id="chartStatus" height="160"></canvas>
                <div class="mt-4 grid grid-cols-2 gap-2 text-xs">
                    <div class="flex items-center gap-2"><span class="w-3 h-3 rounded-full bg-blue-500 inline-block"></span>Terjadwal ({{ $sesiByStatus['Terjadwal'] }})</div>
                    <div class="flex items-center gap-2"><span class="w-3 h-3 rounded-full bg-amber-500 inline-block"></span>Berlangsung ({{ $sesiByStatus['Berlangsung'] }})</div>
                    <div class="flex items-center gap-2"><span class="w-3 h-3 rounded-full bg-emerald-500 inline-block"></span>Selesai ({{ $sesiByStatus['Selesai'] }})</div>
                    <div class="flex items-center gap-2"><span class="w-3 h-3 rounded-full bg-rose-500 inline-block"></span>Batal ({{ $sesiByStatus['Batal'] }})</div>
                </div>
            </div>
        </div>

        <!-- BARIS 3: GRAFIK GRUP + SESI HARI INI + PEMBAYARAN TERBARU -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
            <!-- Anggota per Grup -->
            <div class="bg-white rounded-2xl shadow-sm p-6">
                <h3 class="font-bold text-gray-800 mb-2">Anggota Aktif per Grup</h3>
                <p class="text-xs text-gray-400 mb-4">5 grup dengan anggota terbanyak.</p>
                <canvas id="chartGrup" height="160"></canvas>
            </div>

            <!-- Sesi Hari Ini -->
            <div class="bg-white rounded-2xl shadow-sm p-6">
                <h3 class="font-bold text-gray-800 mb-4">Sesi Hari Ini ({{ now()->format('d M Y') }})</h3>
                @if($sesiHariIni->count() > 0)
                    <ul class="space-y-3">
                        @foreach($sesiHariIni as $s)
                        <li class="flex items-start gap-3 p-3 rounded-xl bg-gray-50">
                            <div class="w-2 h-2 mt-2 rounded-full bg-blue-500"></div>
                            <div class="flex-1">
                                <p class="text-sm font-semibold text-gray-800">{{ $s->grup->nama ?? '-' }}</p>
                                <p class="text-xs text-gray-500">Pertemuan Ke-{{ $s->pertemuan_ke }} • {{ $s->jam_mulai }} - {{ $s->jam_selesai }}</p>
                                <p class="text-xs text-gray-400">Tutor: {{ $s->tutorUtama->name ?? '-' }}</p>
                            </div>
                            <span class="text-xs px-2 py-1 rounded-full
                                @if($s->status === 'terjadwal') bg-blue-100 text-blue-700
                                @elseif($s->status === 'berlangsung') bg-amber-100 text-amber-700
                                @elseif($s->status === 'selesai') bg-emerald-100 text-emerald-700
                                @else bg-rose-100 text-rose-700 @endif">
                                {{ ucfirst($s->status) }}
                            </span>
                        </li>
                        @endforeach
                    </ul>
                @else
                    <p class="text-gray-500 text-sm">Tidak ada sesi hari ini.</p>
                @endif
            </div>

            <!-- Pembayaran Terbaru -->
            <div class="bg-white rounded-2xl shadow-sm p-6">
                <h3 class="font-bold text-gray-800 mb-4">Pembayaran Terbaru</h3>
                @if($pembayaranTerbaru->count() > 0)
                    <ul class="space-y-3">
                        @foreach($pembayaranTerbaru as $p)
                        <li class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-full bg-indigo-100 text-indigo-700 flex items-center justify-center font-bold text-sm">
                                {{ strtoupper(substr($p->grupSiswa->siswa->name ?? 'S', 0, 1)) }}
                            </div>
                            <div class="flex-1">
                                <p class="text-sm font-semibold text-gray-800">{{ $p->grupSiswa->siswa->name ?? '-' }}</p>
                                <p class="text-xs text-gray-500">{{ $p->grupSiswa->grup->nama ?? '-' }} • {{ \Carbon\Carbon::parse($p->tanggal_bayar)->format('d M Y') }}</p>
                            </div>
                            <span class="text-sm font-bold text-emerald-600">Rp {{ number_format($p->jumlah, 0, ',', '.') }}</span>
                        </li>
                        @endforeach
                    </ul>
                @else
                    <p class="text-gray-500 text-sm">Belum ada pembayaran.</p>
                @endif
            </div>
        </div>

    </div>

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // Area Chart (Smooth)
        new Chart(document.getElementById('chartArea'), {
            type: 'line',
            data: {
                labels: {!! json_encode($hariLabels) !!},
                datasets: [{
                    label: 'Pembayaran',
                    data: {!! json_encode($hariData) !!},
                    borderColor: '#3B82F6',
                    backgroundColor: 'rgba(59,130,246,0.1)',
                    fill: true,
                    tension: 0.4,
                    pointRadius: 3,
                    pointBackgroundColor: '#3B82F6',
                }]
            },
            options: {
                plugins: { legend: { display: false } },
                scales: {
                    y: { beginAtZero: true, grid: { color: '#f3f4f6' } },
                    x: { grid: { display: false } }
                }
            }
        });

        // Doughnut Status
        new Chart(document.getElementById('chartStatus'), {
            type: 'doughnut',
            data: {
                labels: {!! json_encode(array_keys($sesiByStatus)) !!},
                datasets: [{
                    data: {!! json_encode(array_values($sesiByStatus)) !!},
                    backgroundColor: ['#3B82F6', '#F59E0B', '#10B981', '#EF4444'],
                    borderWidth: 0,
                }]
            },
            options: { cutout: '65%', plugins: { legend: { display: false } } }
        });

        // Bar Horizontal Grup
        new Chart(document.getElementById('chartGrup'), {
            type: 'bar',
            data: {
                labels: {!! json_encode($grupLabels) !!},
                datasets: [{
                    label: 'Anggota Aktif',
                    data: {!! json_encode($grupCounts) !!},
                    backgroundColor: '#10B981',
                    borderRadius: 6,
                }]
            },
            options: {
                indexAxis: 'y',
                plugins: { legend: { display: false } },
                scales: {
                    x: { beginAtZero: true, grid: { color: '#f3f4f6' } },
                    y: { grid: { display: false } }
                }
            }
        });
    </script>
</x-app-layout>