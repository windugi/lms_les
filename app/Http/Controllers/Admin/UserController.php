<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::whereIn('role', ['tutor', 'siswa']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('nis_nip', 'like', "%{$search}%");
            });
        }

        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        $users = $query->latest()->paginate(10);
        return view('admin.user.index', compact('users'));
    }

    public function create()
    {
        return view('admin.user.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
            'role' => 'required|in:tutor,siswa',
            'nis_nip' => 'nullable|string|max:30|unique:users,nis_nip',
            'phone' => 'nullable|string|max:20',
        ]);

        // Auto-generate NIS/NIP jika kosong
        $nis_nip = $request->nis_nip;
        if (empty($nis_nip)) {
            $prefix = $request->role === 'siswa' ? 'NIS' : 'TTR';
            $lastNumber = User::where('nis_nip', 'like', $prefix . '%')
                ->selectRaw('MAX(CAST(SUBSTRING(nis_nip, 4) AS UNSIGNED)) as max_num')
                ->value('max_num') ?? 0;
            $nis_nip = $prefix . str_pad($lastNumber + 1, 3, '0', STR_PAD_LEFT);
        }

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'nis_nip' => $nis_nip,
            'phone' => $request->phone,
            'is_active' => true,
        ]);

        return redirect()->route('user.index')->with('success', 'User berhasil ditambahkan. NIS/NIP: ' . $nis_nip);
    }

    public function edit($id)
    {
        $user = User::findOrFail($id);
        return view('admin.user.edit', compact('user'));
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:6',
            'nis_nip' => 'nullable|string|max:30|unique:users,nis_nip,' . $user->id,
            'phone' => 'nullable|string|max:20',
        ]);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'nis_nip' => $request->nis_nip ?: $user->nis_nip,
            'phone' => $request->phone,
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return redirect()->route('user.index')->with('success', 'User berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);

        // Proteksi: cek relasi
        $adaGrupSiswa = \App\Models\GrupSiswa::where('siswa_id', $id)->exists();
        $adaGrupTutor = \App\Models\Grup::where('tutor_id', $id)->exists();
        $adaSesi = \App\Models\SesiLes::where('tutor_id', $id)->exists();
        $adaKehadiran = \App\Models\Kehadiran::where('siswa_id', $id)->exists();

        if ($adaGrupSiswa || $adaGrupTutor || $adaSesi || $adaKehadiran) {
            return back()->with('error', 'User tidak bisa dihapus karena masih memiliki data terkait (grup/sesi/kehadiran).');
        }

        $user->delete();
        return redirect()->route('user.index')->with('success', 'User berhasil dihapus.');
    }
}