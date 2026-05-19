<?php

namespace App\Http\Controllers;

use App\Models\Membre;
use Illuminate\Http\Request;

class MembreController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');
        $membres = Membre::when($search, function($query) use ($search) {
            $query->where('nom', 'like', "%$search%")
                  ->orWhere('prenom', 'like', "%$search%")
                  ->orWhere('telephone', 'like', "%$search%");
        })->paginate(10);
        return view('membres.index', compact('membres', 'search'));
    }

    public function create()
    {
        return view('membres.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom'       => 'required|string|max:255',
            'prenom'    => 'required|string|max:255',
            'telephone' => 'required|unique:membres',
            'email'     => 'nullable|email|unique:membres',
        ]);
        Membre::create($request->only(['nom', 'prenom', 'telephone', 'email']));
        return redirect()->route('membres.index')->with('success', 'Membre ajouté avec succès !');
    }

    public function show(Membre $membre)
    {
        $membre->load('cotisations.tontine');
        return view('membres.show', compact('membre'));
    }

    public function edit(Membre $membre)
    {
        return view('membres.edit', compact('membre'));
    }

    public function update(Request $request, Membre $membre)
    {
        $request->validate([
            'nom'       => 'required|string|max:255',
            'prenom'    => 'required|string|max:255',
            'telephone' => 'required|unique:membres,telephone,' . $membre->id,
            'email'     => 'nullable|email|unique:membres,email,' . $membre->id,
        ]);
        $membre->update($request->only(['nom', 'prenom', 'telephone', 'email']));
        return redirect()->route('membres.index')->with('success', 'Membre modifié avec succès !');
    }

    public function destroy(Membre $membre)
    {
        $membre->delete();
        return redirect()->route('membres.index')->with('success', 'Membre supprimé !');
    }
}
