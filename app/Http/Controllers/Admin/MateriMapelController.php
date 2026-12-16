<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Mapel;
use App\Models\MateriMapel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MateriMapelController extends Controller
{
    public function index(Request $request)
    {
        $query = MateriMapel::with(['mapel', 'uploader']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('judul', 'like', "%{$search}%")
                  ->orWhereHas('mapel', function($q2) use ($search) {
                      $q2->where('nama', 'like', "%{$search}%");
                  });
            });
        }

        if ($request->filled('mapel_id')) {
            $query->where('mapel_id', $request->mapel_id);
        }

        $materis = $query->latest()->paginate(10);
        $mapels = Mapel::all();
        return view('admin.materi_mapel.index', compact('materis', 'mapels'));
    }

    public function create()
    {
        $mapels = Mapel::all();
        return view('admin.materi_mapel.create', compact('mapels'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'mapel_id' => 'required|exists:mapel,id',
            'judul' => 'required|string|max:150',
            'deskripsi' => 'nullable|string',
            'tipe' => 'required|in:file,video,link',
            'file' => 'nullable|file|max:20480',
            'link_url' => 'nullable|url',
        ]);

        $data = [
            'mapel_id' => $request->mapel_id,
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
            'tipe' => $request->tipe,
            'uploaded_by' => auth()->id(),
        ];

        if ($request->tipe === 'file' && $request->hasFile('file')) {
            $data['file_path'] = $request->file('file')->store('materi_mapel', 'public');
        }

        if ($request->tipe === 'video' || $request->tipe === 'link') {
            $data['link_url'] = $request->link_url;
        }

        MateriMapel::create($data);
        return redirect()->route('materi-mapel.index')->with('success', 'Materi mapel berhasil ditambahkan.');
    }

    public function show($id)
    {
        $materi = MateriMapel::with(['mapel', 'uploader'])->findOrFail($id);
        return view('admin.materi_mapel.show', compact('materi'));
    }

    public function destroy($id)
    {
        $materi = MateriMapel::findOrFail($id);

        if ($materi->file_path && Storage::disk('public')->exists($materi->file_path)) {
            Storage::disk('public')->delete($materi->file_path);
        }

        $materi->delete();
        return back()->with('success', 'Materi mapel berhasil dihapus.');
    }
}