<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard Siswa') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-semibold mb-2">Selamat Datang, {{ Auth::user()->name }}!</h3>
                <p class="text-gray-600">Anda login sebagai <span class="font-bold text-purple-600">Siswa</span>.</p>
                <p class="text-gray-600 mt-2">Di sini Anda dapat melihat jadwal sesi hari ini, memasukkan key, membuka materi, dan mengumpulkan tugas.</p>
            </div>
        </div>
    </div>
</x-app-layout>