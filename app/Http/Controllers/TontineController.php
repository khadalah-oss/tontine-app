<?php

namespace App\Http\Controllers;

use App\Models\Tontine;
use Illuminate\Http\Request;

class TontineController extends Controller
{
    public function index()
    {
        $tontines = Tontine::all();

        return view('tontines.index', compact('tontines'));
    }

    public function create()
    {
        return view('tontines.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'montant_cotisation' => 'required|numeric',
            'frequence' => 'required|in:hebdomadaire,mensuel',
            'date_debut' => 'required|date',
        ]);

        Tontine::create($request->only(['nom', 'montant_cotisation', 'frequence', 'date_debut']));

        return redirect()->route('tontines.index')
            ->with('success', 'Tontine créée avec succès !');
    }

    public function edit(Tontine $tontine)
    {
        return view('tontines.edit', compact('tontine'));
    }

    public function update(Request $request, Tontine $tontine)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'montant_cotisation' => 'required|numeric',
            'frequence' => 'required|in:hebdomadaire,mensuel',
            'date_debut' => 'required|date',
        ]);

        $tontine->update($request->only(['nom', 'montant_cotisation', 'frequence', 'date_debut']));

        return redirect()->route('tontines.index')
            ->with('success', 'Tontine modifiée avec succès !');
    }

    public function destroy(Tontine $tontine)
    {
        $tontine->delete();

        return redirect()->route('tontines.index')
            ->with('success', 'Tontine supprimée !');
    }

    public function show(Tontine $tontine) {}
}
