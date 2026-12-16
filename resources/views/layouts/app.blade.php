<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>{{ config('app.name', 'LMS Les') }}</title>

        <!-- Fonts -->
        <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&display=swap">

        <!-- Styles & Scripts (Laravel Mix, bukan Vite) -->
        <link rel="stylesheet" href="{{ mix('css/app.css') }}">
        <script src="{{ mix('js/app.js') }}" defer></script>
    </head>
    <body class="font-sans antialiased bg-gray-100">
        <div x-data="{ sidebarOpen: true }" class="flex h-screen overflow-hidden">

            <!-- SIDEBAR -->
            <aside :class="sidebarOpen ? 'w-64' : 'w-20'" class="bg-gray-800 text-white transition-all duration-300 flex flex-col">
                <!-- Brand / Logo -->
                <div class="h-16 flex items-center justify-center border-b border-gray-700">
                    <a href="/" class="flex items-center gap-2 font-bold tracking-wider">
                        <x-application-logo class="h-8 w-auto fill-current text-white" />
                        <span x-show="sidebarOpen" class="text-lg">LMS LES</span>
                    </a>
                </div>

                <!-- Menu Navigasi -->
                <nav class="flex-1 px-2 py-4 space-y-1 overflow-y-auto">
                    @auth
                        @if(Auth::user()->role === 'admin')
                            <a href="{{ route('admin.dashboard') }}" class="flex items-center px-3 py-2 rounded-lg hover:bg-gray-700 {{ request()->routeIs('admin.dashboard') ? 'bg-gray-700' : '' }}">
                                <span class="text-lg">📊</span>
                                <span x-show="sidebarOpen" class="ml-3 text-sm">Dashboard</span>
                            </a>
                            <a href="{{ route('user.index') }}" class="flex items-center px-3 py-2 rounded-lg hover:bg-gray-700 {{ request()->routeIs('user.*') ? 'bg-gray-700' : '' }}">
                                <span class="text-lg">👤</span>
                                <span x-show="sidebarOpen" class="ml-3 text-sm">User</span>
                            </a>
                            <a href="{{ route('materi-mapel.index') }}" class="flex items-center px-3 py-2 rounded-lg hover:bg-gray-700 {{ request()->routeIs('materi-mapel.*') ? 'bg-gray-700' : '' }}">
                                <span class="text-lg">📘</span>
                                <span x-show="sidebarOpen" class="ml-3 text-sm">Materi Mapel</span>
                            </a>
                            <a href="{{ route('mapel.index') }}" class="flex items-center px-3 py-2 rounded-lg hover:bg-gray-700 {{ request()->routeIs('mapel.*') ? 'bg-gray-700' : '' }}">
                                <span class="text-lg">📚</span>
                                <span x-show="sidebarOpen" class="ml-3 text-sm">Mapel</span>
                            </a>
                            <a href="{{ route('paket.index') }}" class="flex items-center px-3 py-2 rounded-lg hover:bg-gray-700 {{ request()->routeIs('paket.*') ? 'bg-gray-700' : '' }}">
                                <span class="text-lg">📦</span>
                                <span x-show="sidebarOpen" class="ml-3 text-sm">Paket Les</span>
                            </a>
                            <a href="{{ route('grup.index') }}" class="flex items-center px-3 py-2 rounded-lg hover:bg-gray-700 {{ request()->routeIs('grup.*') ? 'bg-gray-700' : '' }}">
                                <span class="text-lg">👥</span>
                                <span x-show="sidebarOpen" class="ml-3 text-sm">Grup</span>
                            </a>

                            <a href="{{ route('sesi.index') }}" class="flex items-center px-3 py-2 rounded-lg hover:bg-gray-700 {{ request()->routeIs('sesi.*') ? 'bg-gray-700' : '' }}">
                                <span class="text-lg">🗓️</span>
                                <span x-show="sidebarOpen" class="ml-3 text-sm">Sesi Les</span>
                            </a>

                            <a href="{{ route('pembayaran.index') }}" class="flex items-center px-3 py-2 rounded-lg hover:bg-gray-700 {{ request()->routeIs('pembayaran.*') ? 'bg-gray-700' : '' }}">
                                <span class="text-lg">💳</span>
                                <span x-show="sidebarOpen" class="ml-3 text-sm">Pembayaran</span>
                            </a>
                            <a href="{{ route('libur.index') }}" class="flex items-center px-3 py-2 rounded-lg hover:bg-gray-700 {{ request()->routeIs('libur.*') ? 'bg-gray-700' : '' }}">
                                <span class="text-lg">🎌</span>
                                <span x-show="sidebarOpen" class="ml-3 text-sm">Hari Libur</span>
                            </a>
                            {{-- Menu Grup, Sesi, Pembayaran nanti ditambah di sini --}}
                        @elseif(Auth::user()->role === 'tutor')
                            <a href="{{ route('tutor.dashboard') }}" class="flex items-center px-3 py-2 rounded-lg hover:bg-gray-700 {{ request()->routeIs('tutor.dashboard') ? 'bg-gray-700' : '' }}">
                                <span class="text-lg">📊</span>
                                <span x-show="sidebarOpen" class="ml-3 text-sm">Dashboard</span>
                            </a>
                            <a href="{{ route('tutor.schedule.index') }}" class="flex items-center px-3 py-2 rounded-lg hover:bg-gray-700 {{ request()->routeIs('tutor.schedule.*') ? 'bg-gray-700' : '' }}">
                                <span class="text-lg">🗓️</span>
                                <span x-show="sidebarOpen" class="ml-3 text-sm">Schedule</span>
                            </a>
                            <a href="{{ route('tutor.curriculum.index') }}" class="flex items-center px-3 py-2 rounded-lg hover:bg-gray-700 {{ request()->routeIs('tutor.curriculum.*') ? 'bg-gray-700' : '' }}">
                                <span class="text-lg">📘</span>
                                <span x-show="sidebarOpen" class="ml-3 text-sm">Curriculum</span>
                            </a>
                            <a href="{{ route('tutor.kelas.index') }}" class="flex items-center px-3 py-2 rounded-lg hover:bg-gray-700 {{ request()->routeIs('tutor.kelas.*') ? 'bg-gray-700' : '' }}">
                                <span class="text-lg">🏫</span>
                                <span x-show="sidebarOpen" class="ml-3 text-sm">Kelas Saya</span>
                            </a>
                            <a href="{{ route('tutor.siswa.index') }}" class="flex items-center px-3 py-2 rounded-lg hover:bg-gray-700 {{ request()->routeIs('tutor.siswa.*') ? 'bg-gray-700' : '' }}">
                                <span class="text-lg">👥</span>
                                <span x-show="sidebarOpen" class="ml-3 text-sm">Siswa Saya</span>
                            </a>
                            <a href="{{ route('tutor.kehadiran.index') }}" class="flex items-center px-3 py-2 rounded-lg hover:bg-gray-700 {{ request()->routeIs('tutor.kehadiran.*') ? 'bg-gray-700' : '' }}">
                                <span class="text-lg">📋</span>
                                <span x-show="sidebarOpen" class="ml-3 text-sm">Kehadiran</span>
                            </a>
                            <a href="{{ route('tutor.report.index') }}" class="flex items-center px-3 py-2 rounded-lg hover:bg-gray-700 {{ request()->routeIs('tutor.report.*') ? 'bg-gray-700' : '' }}">
                                <span class="text-lg">📝</span>
                                <span x-show="sidebarOpen" class="ml-3 text-sm">Report Bulanan</span>
                            </a>
                        @else
                            <a href="{{ route('siswa.dashboard') }}" class="flex items-center px-3 py-2 rounded-lg hover:bg-gray-700 {{ request()->routeIs('siswa.dashboard') ? 'bg-gray-700' : '' }}">
                                <span class="text-lg">📊</span>
                                <span x-show="sidebarOpen" class="ml-3 text-sm">Dashboard</span>
                            </a>
                            <a href="{{ route('siswa.sesi.index') }}" class="flex items-center px-3 py-2 rounded-lg hover:bg-gray-700 {{ request()->routeIs('siswa.sesi.*') ? 'bg-gray-700' : '' }}">
                                <span class="text-lg">🗓️</span>
                                <span x-show="sidebarOpen" class="ml-3 text-sm">Sesi Saya</span>
                            </a>
                            <a href="{{ route('siswa.laporan.index') }}" class="flex items-center px-3 py-2 rounded-lg hover:bg-gray-700 {{ request()->routeIs('siswa.laporan.*') ? 'bg-gray-700' : '' }}">
                                <span class="text-lg">📝</span>
                                <span x-show="sidebarOpen" class="ml-3 text-sm">Laporan Saya</span>
                            </a>
                        @endif
                    @endauth
                </nav>

                <!-- Logout -->
                <div class="border-t border-gray-700 p-2">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="flex items-center w-full px-3 py-2 rounded-lg hover:bg-red-600 text-left">
                            <span class="text-lg">🚪</span>
                            <span x-show="sidebarOpen" class="ml-3 text-sm">Logout</span>
                        </button>
                    </form>
                </div>
            </aside>

            <!-- AREA KONTEN UTAMA -->
            <div class="flex-1 flex flex-col overflow-hidden">
                <!-- TOP BAR -->
                <header class="bg-white shadow-sm h-16 flex items-center justify-between px-4">
                    <!-- Tombol Toggle Sidebar -->
                    <button @click="sidebarOpen = !sidebarOpen" class="text-gray-600 hover:text-gray-800 focus:outline-none p-2 rounded hover:bg-gray-100">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>

                    <!-- Judul Halaman (dari $header slot) -->
                    <div class="font-semibold text-gray-700">
                        {{ $header ?? '' }}
                    </div>

                    <!-- Info User -->
                  <div class="flex items-center gap-3">
                    <a href="{{ route('profile.edit') }}" class="text-sm text-gray-600 hover:text-gray-900">{{ Auth::user()->name ?? '' }}</a>
                    <span class="text-xs bg-gray-200 px-2 py-1 rounded capitalize">{{ Auth::user()->role ?? '' }}</span>
                </div>
                </header>

                <!-- KONTEN -->
                <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-100 p-6">
                    {{ $slot }}
                </main>
            </div>

        </div>
    </body>
</html>