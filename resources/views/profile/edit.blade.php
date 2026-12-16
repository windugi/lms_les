<x-app-layout>
    <x-slot name="header">
        Edit Profil
    </x-slot>

    <div class="space-y-6">

        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                {{ session('error') }}
            </div>
        @endif

        <!-- Form Profil -->
        <div class="bg-white rounded-xl shadow-sm p-6">
            <h3 class="font-bold text-lg mb-4">Informasi Profil</h3>
            <form action="{{ route('profile.update') }}" method="POST">
                @csrf

                <div class="mb-4">
                    <label class="block text-gray-700">Nama</label>
                    <input type="text" name="name" class="w-full border rounded px-3 py-2 mt-1" value="{{ old('name', auth()->user()->name) }}" required>
                    @error('name') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700">Email</label>
                    <input type="email" name="email" class="w-full border rounded px-3 py-2 mt-1" value="{{ old('email', auth()->user()->email) }}" required>
                    @error('email') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700">Phone</label>
                    <input type="text" name="phone" class="w-full border rounded px-3 py-2 mt-1" value="{{ old('phone', auth()->user()->phone) }}">
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700">NIS / NIP</label>
                    <input type="text" name="nis_nip" class="w-full border rounded px-3 py-2 mt-1" value="{{ old('nis_nip', auth()->user()->nis_nip) }}">
                </div>

                <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">Simpan Profil</button>
            </form>
        </div>

        <!-- Form Password -->
        <div class="bg-white rounded-xl shadow-sm p-6">
            <h3 class="font-bold text-lg mb-4">Ubah Password</h3>
            <form action="{{ route('profile.password') }}" method="POST">
                @csrf

                <div class="mb-4">
                    <label class="block text-gray-700">Password Lama</label>
                    <input type="password" name="current_password" class="w-full border rounded px-3 py-2 mt-1" required>
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700">Password Baru</label>
                    <input type="password" name="password" class="w-full border rounded px-3 py-2 mt-1" required>
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700">Konfirmasi Password Baru</label>
                    <input type="password" name="password_confirmation" class="w-full border rounded px-3 py-2 mt-1" required>
                </div>

                <button type="submit" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">Ubah Password</button>
            </form>
        </div>

    </div>
</x-app-layout>