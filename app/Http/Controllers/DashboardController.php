<?php

namespace App\Http\Controllers;

use App\Models\Cotisation;
use App\Models\Membre;
use App\Models\Tontine;
use App\Models\Tour;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalMembres = Membre::count();
        $totalTontines = Tontine::count();
        $totalCotisations = Cotisation::sum('montant');
        $cotisationsPayees = Cotisation::where('statut', 'payé')->count();
        $cotisationsAttente = Cotisation::where('statut', 'en attente')->count();
        $totalTours = Tour::count();
        $toursPassés = Tour::where('est_passe', true)->count();
        $toursEnAttente = Tour::where('est_passe', false)->count();
        $derniersMembres = Membre::latest()->take(5)->get();
        $dernieresCotisations = Cotisation::with(['membre', 'tontine'])->latest()->take(5)->get();

        // Cotisations par mois
        $cotisationsParMois = Cotisation::select(
            DB::raw('MONTH(date_paiement) as mois'),
            DB::raw('SUM(montant) as total')
        )
            ->whereYear('date_paiement', date('Y'))
            ->groupBy('mois')
            ->orderBy('mois')
            ->get()
            ->keyBy('mois');

        $moisLabels = ['Jan', 'Fév', 'Mar', 'Avr', 'Mai', 'Jun', 'Jul', 'Aoû', 'Sep', 'Oct', 'Nov', 'Déc'];
        $moisData = [];
        for ($i = 1; $i <= 12; $i++) {
            $moisData[] = $cotisationsParMois->get($i)?->total ?? 0;
        }

        // Top membres par cotisation
        $topMembres = Membre::withSum('cotisations', 'montant')
            ->orderByDesc('cotisations_sum_montant')
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'totalMembres',
            'totalTontines',
            'totalCotisations',
            'cotisationsPayees',
            'cotisationsAttente',
            'totalTours',
            'toursPassés',
            'toursEnAttente',
            'derniersMembres',
            'dernieresCotisations',
            'moisLabels',
            'moisData',
            'topMembres'
        ));
    }
}
