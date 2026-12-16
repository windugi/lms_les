<?php

namespace App\Http\Controllers\Tutor;

use App\Http\Controllers\Controller;
use App\Models\Mapel;
use App\Models\MateriMapel;
use Illuminate\Http\Request;

class CurriculumController extends Controller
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
        return view('tutor.curriculum.index', compact('materis', 'mapels'));
    }

    public function show($id)
    {
        $materi = MateriMapel::with(['mapel', 'uploader'])->findOrFail($id);
        return view('tutor.curriculum.show', compact('materi'));
    }
}