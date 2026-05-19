@extends('layouts.app')

@section('content')
<div class="flex justify-between items-center mb-6">
    <div>
        <h1 class="text-3xl font-bold">💰 Tontines</h1>
        <p class="text-gray-500 mt-1">{{ $tontines->count() }} tontine(s) créée(s)</p>
    </div>
    <a href="{{ route('tontines.create') }}" class="btn btn-primary gap-2">+ Nouvelle tontine</a>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    @forelse($tontines as $tontine)
    <div class="card bg-base-100 shadow-xl hover:shadow-2xl transition-shadow">
        <div class="card-body">
            <h2 class="card-title">💰 {{ $tontine->nom }}</h2>
            <div class="space-y-2 mt-2">
                <div class="flex justify-between">
                    <span class="text-gray-500">Montant</span>
                    <span class="font-bold text-success">{{ number_format($tontine->montant_cotisation, 0, ',', ' ') }} FCFA</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-500">Fréquence</span>
                    <span class="badge badge-info">{{ $tontine->frequence }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-500">Début</span>
                    <span>{{ $tontine->date_debut }}</span>
                </div>
                <div class="divider my-1"></div>
                <div class="flex justify-between items-center">
                    <span class="text-gray-500">Prochain bénéficiaire</span>
                    @php
                        $prochain = $tontine->tours()->where('est_passe', false)->orderBy('ordre')->with('membre')->first();
                    @endphp
                    @if($prochain)
                        <span class="badge badge-success">{{ $prochain->membre->nom }}</span>
                    @else
                        <span class="badge badge-ghost">Aucun</span>
                    @endif
                </div>
            </div>
            <div class="card-actions justify-end mt-4">
                <a href="{{ route('tontines.edit', $tontine) }}" class="btn btn-sm btn-warning">✏️ Modifier</a>
                <form action="{{ route('tontines.destroy', $tontine) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-sm btn-error" onclick="return confirm('Supprimer ?')">🗑</button>
                </form>
            </div>
        </div>
    </div>
    @empty
    <div class="col-span-3 text-center py-8">
        <p class="text-gray-400 text-lg">Aucune tontine créée</p>
        <a href="{{ route('tontines.create') }}" class="btn btn-primary btn-sm mt-4">+ Créer la première tontine</a>
    </div>
    @endforelse
</div>
@endsection