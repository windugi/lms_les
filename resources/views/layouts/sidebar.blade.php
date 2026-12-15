<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>{{ config('app.name', 'LMS Les') }}</title>
        <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&display=swap">
        <link rel="stylesheet" href="{{ mix('css/app.css') }}">
        <script src="{{ mix('js/app.js') }}" defer></script>
    </head>
    <body class="font-sans antialiased bg-gray-100">
        <div x-data="{ sidebarOpen: true }" class="flex h-screen overflow-hidden">
            
            <!-- SIDEBAR -->
            <aside :class="sidebarOpen ? 'w-64' : 'w-20'" class="bg-gray-800 text-white transition-all duration-300 flex flex-col">
                <!-- Logo / Brand -->
                <div class="h-16 flex items-center justify-center border-b border-gray-700">
                    <a href="/" class="text-xl font-bold tracking-wider">
                        <span x-show="sidebarOpen">LMS LES</span>
                        <span x-show="!sidebarOpen">L</span>
                    </a>
                </div>

                <!-- Menu -->
                <nav class="flex-1 px-2 py-4 space-y-2 overflow-y-auto">
                    @auth
                        @if(Auth::user()->role === 'admin')
                            <a href="{{ route('admin.dashboard') }}" class="flex items-center px-3 py-2 rounded hover:bg-gray-700 {{ request()->routeIs('admin.dashboard') ? 'bg-gray-700' : '' }}">
                                <span class="text-lg">📊</span>
                                <span x-show="sidebarOpen" class="ml-3">Dashboard</span>
                            </a>
                            <a href="{{ route('mapel.index') }}" class="flex items-center px-3 py-2 rounded hover:bg-gray-700 {{ request()->routeIs('mapel.*') ? 'bg-gray-700' : '' }}">
                                <span class="text-lg">📚</span>
                                <span x-show="sidebarOpen" class="ml-3">Mapel</span>
                            </a>
                            <a href="{{ route('paket.index') }}" class="flex items-center px-3 py-2 rounded hover:bg-gray-700 {{ request()->routeIs('paket.*') ? 'bg-gray-700' : '' }}">
                                <span class="text-lg">📦</span>
                                <span x-show="sidebarOpen" class="ml-3">Paket Les</span>
                            </a>
                            <a href="{{ route('grup.index') }}" class="flex items-center px-3 py-2 rounded hover:bg-gray-700 {{ request()->routeIs('grup.*') ? 'bg-gray-700' : '' }}">
                                <span class="text-lg">👥</span>
                                <span x-show="sidebarOpen" class="ml-3">Grup</span>
                            </a>
                            {{-- Tambahkan menu Sesi, Pembayaran, dll nanti di sini --}}
                        @elseif(Auth::user()->role === 'tutor')
                            <a href="{{ route('tutor.dashboard') }}" class="flex items-center px-3 py-2 rounded hover:bg-gray-700 {{ request()->routeIs('tutor.dashboard') ? 'bg-gray-700' : '' }}">
                                <span class="text-lg">📊</span>
                                <span x-show="sidebarOpen" class="ml-3">Dashboard</span>
                            </a>
                        @else
                            <a href="{{ route('siswa.dashboard') }}" class="flex items-center px-3 py-2 rounded hover:bg-gray-700 {{ request()->routeIs('siswa.dashboard') ? 'bg-gray-700' : '' }}">
                                <span class="text-lg">📊</span>
                                <span x-show="sidebarOpen" class="ml-3">Dashboard</span>
                            </a>
                        @endif
                    @endauth
                </nav>

                <!-- Logout di Bawah -->
                <div class="border-t border-gray-700 p-2">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="flex items-center w-full px-3 py-2 rounded hover:bg-red-600 text-left">
                            <span class="text-lg">🚪</span>
                            <span x-show="sidebarOpen" class="ml-3">Logout</span>
                        </button>
                    </form>
                </div>
            </aside>

            <!-- MAIN CONTENT -->
            <div class="flex-1 flex flex-col overflow-hidden">
                <!-- TOP BAR -->
                <header class="bg-white shadow-sm h-16 flex items-center justify-between px-4">
                    <button @click="sidebarOpen = !sidebarOpen" class="text-gray-600 focus:outline-none">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                    <div class="font-semibold text-gray-700">
                        @yield('header')
                    </div>
                    <div class="flex items-center">
                        <span class="text-sm text-gray-600 mr-2">{{ Auth::user()->name ?? '' }}</span>
                        <span class="text-xs bg-gray-200 px-2 py-1 rounded">{{ ucfirst(Auth::user()->role ?? '') }}</span>
                    </div>
                </header>

                <!-- PAGE CONTENT -->
                <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-100 p-6">
                    @yield('content')
                </main>
            </div>

        </div>
    </body>
</html>