<x-app-layout>
    <x-slot name="header">
        Kelola User (Tutor & Siswa)
    </x-slot>

    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">{{ session('error') }}</div>
        @endif

        <div class="flex justify-between items-center mb-4 flex-wrap gap-2">
            <a href="{{ route('user.create') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                + Tambah User
            </a>

            <form action="{{ route('user.index') }}" method="GET" class="flex gap-2">
                <select name="role" class="border rounded px-3 py-2 text-sm">
                    <option value="">Semua Role</option>
                    <option value="tutor" {{ request('role') == 'tutor' ? 'selected' : '' }}>Tutor</option>
                    <option value="siswa" {{ request('role') == 'siswa' ? 'selected' : '' }}>Siswa</option>
                </select>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama/email/NIS..." class="border rounded px-3 py-2 text-sm">
                <button type="submit" class="bg-gray-700 hover:bg-gray-800 text-white px-4 py-2 rounded text-sm">Cari</button>
                @if(request('search') || request('role'))
                    <a href="{{ route('user.index') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 px-3 py-2 rounded text-sm">Reset</a>
                @endif
            </form>
        </div>

        <table class="min-w-full border">
            <thead>
                <tr class="bg-gray-100">
                    <th class="border px-4 py-2">No</th>
                    <th class="border px-4 py-2">Nama</th>
                    <th class="border px-4 py-2">Email</th>
                    <th class="border px-4 py-2">NIS/NIP</th>
                    <th class="border px-4 py-2">Role</th>
                    <th class="border px-4 py-2">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $index => $user)
                <tr>
                    <td class="border px-4 py-2">{{ $users->firstItem() + $index }}</td>
                    <td class="border px-4 py-2">{{ $user->name }}</td>
                    <td class="border px-4 py-2">{{ $user->email }}</td>
                    <td class="border px-4 py-2">{{ $user->nis_nip ?? '-' }}</td>
                    <td class="border px-4 py-2">
                        <span class="px-2 py-1 rounded text-xs {{ $user->role === 'tutor' ? 'bg-green-100 text-green-700' : 'bg-blue-100 text-blue-700' }}">
                            {{ ucfirst($user->role) }}
                        </span>
                    </td>
                    <td class="border px-4 py-2">
                        <div class="flex gap-2">
                            <a href="{{ route('user.edit', $user->id) }}" class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded">Edit</a>
                            <form action="{{ route('user.destroy', $user->id) }}" method="POST" onsubmit="return confirm('Yakin hapus user ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="border px-4 py-2 text-center">Belum ada data user.</td>
                </tr>
                @endforelse
            </tbody>
        </table>

        <div class="mt-4">{{ $users->links() }}</div>
    </div>
</x-app-layout>