@extends('layouts.app')

@section('content')
<div class="flex justify-between items-center mb-6">
    <div>
        <h1 class="text-3xl font-bold">📋 Cotisations</h1>
        <p class="text-gray-500 mt-1">{{ $cotisations->total() }} cotisation(s) enregistrée(s)</p>
    </div>
    <div class="flex gap-2">
        <a href="{{ route('cotisations.pdf') }}" class="btn btn-error gap-2">🖨️ Export PDF</a>
        <a href="{{ route('cotisations.create') }}" class="btn btn-primary gap-2">+ Nouvelle cotisation</a>
    </div>
</div>

{{-- Résumé --}}
<div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
    <div class="stat bg-base-100 shadow rounded-xl">
        <div class="stat-title">Total collecté</div>
        <div class="stat-value text-success text-2xl">{{ number_format($cotisations->sum('montant'), 0, ',', ' ') }} FCFA</div>
    </div>
    <div class="stat bg-base-100 shadow rounded-xl">
        <div class="stat-title">Cotisations payées</div>
        <div class="stat-value text-primary text-2xl">{{ $cotisations->where('statut', 'payé')->count() }}</div>
    </div>
    <div class="stat bg-base-100 shadow rounded-xl">
        <div class="stat-title">En attente</div>
        <div class="stat-value text-warning text-2xl">{{ $cotisations->where('statut', 'en attente')->count() }}</div>
    </div>
</div>

{{-- Recherche et filtre --}}
<div class="card bg-base-100 shadow mb-4">
    <div class="card-body py-3">
        <form method="GET" action="{{ route('cotisations.index') }}">
            <div class="flex gap-3 flex-wrap">
                <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Rechercher un membre..." class="input input-bordered flex-1">
                <select name="statut" class="select select-bordered">
                    <option value="">Tous les statuts</option>
                    <option value="payé" {{ ($statut ?? '') == 'payé' ? 'selected' : '' }}>✅ Payé</option>
                    <option value="en attente" {{ ($statut ?? '') == 'en attente' ? 'selected' : '' }}>⏳ En attente</option>
                </select>
                <button type="submit" class="btn btn-primary">🔍 Filtrer</button>
                @if($search || $statut)
                    <a href="{{ route('cotisations.index') }}" class="btn btn-ghost">✖ Effacer</a>
                @endif
            </div>
        </form>
    </div>
</div>

<div class="card bg-base-100 shadow-xl">
    <div class="card-body">
        <table class="table table-zebra">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Membre</th>
                    <th>Tontine</th>
                    <th>Montant</th>
                    <th>Date</th>
                    <th>Statut</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($cotisations as $cotisation)
                <tr>
                    <td>{{ $cotisation->id }}</td>
                    <td>
                        <div class="flex items-center gap-2">
                            <div class="avatar placeholder">
                                <div class="bg-primary text-primary-content rounded-full w-8">
                                    <span class="text-xs">{{ strtoupper(substr($cotisation->membre->nom, 0, 1)) }}</span>
                                </div>
                            </div>
                            {{ $cotisation->membre->nom }} {{ $cotisation->membre->prenom }}
                        </div>
                    </td>
                    <td>{{ $cotisation->tontine->nom }}</td>
                    <td class="font-bold">{{ number_format($cotisation->montant, 0, ',', ' ') }} FCFA</td>
                    <td>{{ $cotisation->date_paiement }}</td>
                    <td>
                        @if($cotisation->statut == 'payé')
                            <span class="badge badge-success">✅ Payé</span>
                        @else
                            <span class="badge badge-warning">⏳ En attente</span>
                        @endif
                    </td>
                    <td>
                        <form action="{{ route('cotisations.destroy', $cotisation) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-error" onclick="return confirm('Supprimer ?')">🗑</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center py-8">
                        <p class="text-gray-400 text-lg">Aucune cotisation trouvée</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>

        {{-- Pagination --}}
        <div class="mt-4">
            {{ $cotisations->appends(['search' => $search, 'statut' => $statut])->links() }}
        </div>
    </div>
</div>
@endsection