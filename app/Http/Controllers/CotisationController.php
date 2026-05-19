<?php

namespace App\Http\Controllers;

use App\Models\Cotisation;
use App\Models\Membre;
use App\Models\Tontine;
use App\Notifications\CotisationEnregistree;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class CotisationController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');
        $statut = $request->get('statut');

        $cotisations = Cotisation::with(['membre', 'tontine'])
            ->when($search, function ($query) use ($search) {
                $query->whereHas('membre', function ($q) use ($search) {
                    $q->where('nom', 'like', "%$search%")
                        ->orWhere('prenom', 'like', "%$search%");
                });
            })
            ->when($statut, function ($query) use ($statut) {
                $query->where('statut', $statut);
            })
            ->latest()
            ->paginate(10);

        return view('cotisations.index', compact('cotisations', 'search', 'statut'));
    }

    public function create()
    {
        $membres = Membre::all();
        $tontines = Tontine::all();

        return view('cotisations.create', compact('membres', 'tontines'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'membre_id' => 'required|exists:membres,id',
            'tontine_id' => 'required|exists:tontines,id',
            'montant' => 'required|numeric',
            'date_paiement' => 'required|date',
            'statut' => 'required|in:payé,en attente',
        ]);

        $cotisation = Cotisation::create($request->only([
            'membre_id', 'tontine_id', 'montant', 'date_paiement', 'statut',
        ]));

        $cotisation->load(['membre', 'tontine']);
        if ($cotisation->membre->email) {
            try {
                $cotisation->membre->notify(new CotisationEnregistree($cotisation));
            } catch (\Exception $e) {
                // Notification échouée silencieusement
            }
        }

        return redirect()->route('cotisations.index')
            ->with('success', 'Cotisation enregistrée avec succès !');
    }

    public function exportPdf(Request $request)
    {
        $statut = $request->get('statut');

        $cotisations = Cotisation::with(['membre', 'tontine'])
            ->when($statut, function ($query) use ($statut) {
                $query->where('statut', $statut);
            })
            ->latest()
            ->get();

        $totalMontant = $cotisations->sum('montant');
        $date = now()->format('d/m/Y H:i');

        $pdf = Pdf::loadView('cotisations.pdf', compact('cotisations', 'totalMontant', 'date', 'statut'));
        $pdf->setPaper('A4', 'landscape');

        return $pdf->download('cotisations-'.now()->format('Y-m-d').'.pdf');
    }

    public function destroy(Cotisation $cotisation)
    {
        $cotisation->delete();

        return redirect()->route('cotisations.index')
            ->with('success', 'Cotisation supprimée !');
    }

    public function show(Cotisation $cotisation) {}

    public function edit(Cotisation $cotisation) {}

    public function update(Request $request, Cotisation $cotisation) {}
}
