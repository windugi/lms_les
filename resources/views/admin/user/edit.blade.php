<x-app-layout>
    <x-slot name="header">
        Edit User
    </x-slot>

    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
        <form action="{{ route('user.update', $user->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label class="block text-gray-700">Nama</label>
                <input type="text" name="name" class="w-full border rounded px-3 py-2 mt-1" value="{{ old('name', $user->name) }}" required>
                @error('name') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div class="mb-4">
                <label class="block text-gray-700">Email</label>
                <input type="email" name="email" class="w-full border rounded px-3 py-2 mt-1" value="{{ old('email', $user->email) }}" required>
                @error('email') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div class="mb-4">
                <label class="block text-gray-700">Password (Kosongkan jika tidak diubah)</label>
                <input type="password" name="password" class="w-full border rounded px-3 py-2 mt-1">
                @error('password') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div class="mb-4">
                <label class="block text-gray-700">Role</label>
                <input type="text" class="w-full border rounded px-3 py-2 mt-1 bg-gray-100" value="{{ ucfirst($user->role) }}" disabled>
                <small class="text-gray-500">Role tidak dapat diubah.</small>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700">NIS / NIP</label>
                <input type="text" name="nis_nip" class="w-full border rounded px-3 py-2 mt-1" value="{{ old('nis_nip', $user->nis_nip) }}">
                @error('nis_nip') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div class="mb-4">
                <label class="block text-gray-700">Phone</label>
                <input type="text" name="phone" class="w-full border rounded px-3 py-2 mt-1" value="{{ old('phone', $user->phone) }}">
                @error('phone') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">Update</button>
            <a href="{{ route('user.index') }}" class="text-gray-600 ml-4">Batal</a>
        </form>
    </div>
</x-app-layout>