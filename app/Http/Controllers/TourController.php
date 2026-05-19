<?php

namespace App\Http\Controllers;

use App\Models\Membre;
use App\Models\Tontine;
use App\Models\Tour;
use Illuminate\Http\Request;

class TourController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');
        $tours = Tour::with(['membre', 'tontine'])
            ->when($search, function ($query) use ($search) {
                $query->whereHas('membre', function ($q) use ($search) {
                    $q->where('nom', 'like', "%$search%")
                        ->orWhere('prenom', 'like', "%$search%");
                })->orWhereHas('tontine', function ($q) use ($search) {
                    $q->where('nom', 'like', "%$search%");
                });
            })
            ->orderBy('ordre')
            ->paginate(10);

        return view('tours.index', compact('tours', 'search'));
    }

    public function create()
    {
        $membres = Membre::all();
        $tontines = Tontine::all();

        return view('tours.create', compact('membres', 'tontines'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'tontine_id' => 'required|exists:tontines,id',
            'membre_id' => 'required|exists:membres,id',
            'ordre' => 'required|integer',
            'date_prevue' => 'required|date',
        ]);

        Tour::create($request->only(['tontine_id', 'membre_id', 'ordre', 'date_prevue']));

        return redirect()->route('tours.index')
            ->with('success', 'Tour ajouté avec succès !');
    }

    public function marquerPasse(Tour $tour)
    {
        $tour->update(['est_passe' => true]);

        return redirect()->route('tours.index')
            ->with('success', 'Tour marqué comme passé !');
    }

    public function destroy(Tour $tour)
    {
        $tour->delete();

        return redirect()->route('tours.index')
            ->with('success', 'Tour supprimé !');
    }

    public function show(Tour $tour) {}

    public function edit(Tour $tour) {}

    public function update(Request $request, Tour $tour) {}
}
