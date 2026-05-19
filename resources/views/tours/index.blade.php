@extends('layouts.app')

@section('content')
<div class="flex justify-between items-center mb-6">
    <div>
        <h1 class="text-3xl font-bold">🔄 Tours</h1>
        <p class="text-gray-500 mt-1">Gestion des tours de bénéficiaires</p>
    </div>
    <a href="{{ route('tours.create') }}" class="btn btn-primary gap-2">+ Nouveau tour</a>
</div>

{{-- Prochain bénéficiaire par tontine --}}
<h2 class="text-xl font-bold mb-4">🏆 Prochain Bénéficiaire par Tontine</h2>
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 mb-8">
    @foreach(\App\Models\Tontine::all() as $tontine)
        @php
            $prochain = $tontine->tours()->where('est_passe', false)->orderBy('ordre')->with('membre')->first();
        @endphp
        <div class="card bg-base-100 shadow-md hover:shadow-xl transition-shadow">
            <div class="card-body">
                <h3 class="card-title text-lg">💰 {{ $tontine->nom }}</h3>
                @if($prochain)
                    <div class="flex items-center gap-3 mt-2">
                        <div class="avatar placeholder">
                            <div class="bg-success text-success-content rounded-full w-12">
                                <span>{{ strtoupper(substr($prochain->membre->nom, 0, 1)) }}</span>
                            </div>
                        </div>
                        <div>
                            <p class="font-bold text-primary">{{ $prochain->membre->nom }} {{ $prochain->membre->prenom }}</p>
                            <p class="text-sm text-gray-500">📅 {{ $prochain->date_prevue }}</p>
                            <p class="text-sm text-gray-500">🔢 Tour n° {{ $prochain->ordre }}</p>
                        </div>
                    </div>
                @else
                    <p class="text-gray-400 mt-2">Aucun tour planifié</p>
                @endif
            </div>
        </div>
    @endforeach
</div>

{{-- Recherche --}}
<div class="card bg-base-100 shadow mb-4">
    <div class="card-body py-3">
        <form method="GET" action="{{ route('tours.index') }}">
            <div class="flex gap-3">
                <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Rechercher par membre ou tontine..." class="input input-bordered flex-1">
                <button type="submit" class="btn btn-primary">🔍 Rechercher</button>
                @if($search)
                    <a href="{{ route('tours.index') }}" class="btn btn-ghost">✖ Effacer</a>
                @endif
            </div>
        </form>
    </div>
</div>

{{-- Liste des tours --}}
<div class="card bg-base-100 shadow-xl">
    <div class="card-body">
        <h2 class="card-title mb-4">📋 Tous les Tours</h2>
        <table class="table table-zebra">
            <thead>
                <tr>
                    <th>Ordre</th>
                    <th>Membre</th>
                    <th>Tontine</th>
                    <th>Date prévue</th>
                    <th>Statut</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($tours as $tour)
                <tr>
                    <td><span class="badge badge-primary badge-lg">{{ $tour->ordre }}</span></td>
                    <td>
                        <div class="flex items-center gap-2">
                            <div class="avatar placeholder">
                                <div class="bg-primary text-primary-content rounded-full w-8">
                                    <span class="text-xs">{{ strtoupper(substr($tour->membre->nom, 0, 1)) }}</span>
                                </div>
                            </div>
                            {{ $tour->membre->nom }} {{ $tour->membre->prenom }}
                        </div>
                    </td>
                    <td>{{ $tour->tontine->nom }}</td>
                    <td>{{ $tour->date_prevue }}</td>
                    <td>
                        @if($tour->est_passe)
                            <span class="badge badge-success">✅ Passé</span>
                        @else
                            <span class="badge badge-warning">⏳ En attente</span>
                        @endif
                    </td>
                    <td>
                        <div class="flex gap-2">
                            @if(!$tour->est_passe)
                                <form action="{{ route('tours.passe', $tour) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button class="btn btn-sm btn-success">✅ Marquer passé</button>
                                </form>
                            @endif
                            <form action="{{ route('tours.destroy', $tour) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-error" onclick="return confirm('Supprimer ?')">🗑</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-8">
                        <p class="text-gray-400 text-lg">Aucun tour trouvé</p>
                        <a href="{{ route('tours.create') }}" class="btn btn-primary btn-sm mt-4">+ Ajouter un tour</a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
        <div class="mt-4">
            {{ $tours->appends(['search' => $search])->links() }}
        </div>
    </div>
</div>
@endsection