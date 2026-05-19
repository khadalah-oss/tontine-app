@extends('layouts.app')

@section('content')
<div class="max-w-lg mx-auto">
    <h1 class="text-3xl font-bold mb-6">👤 Détail du Membre</h1>

    <div class="card bg-base-100 shadow-xl">
        <div class="card-body">
            <p><span class="font-bold">Nom :</span> {{ $membre->nom }}</p>
            <p><span class="font-bold">Prénom :</span> {{ $membre->prenom }}</p>
            <p><span class="font-bold">Téléphone :</span> {{ $membre->telephone }}</p>
            <p><span class="font-bold">Email :</span> {{ $membre->email ?? '-' }}</p>

            <div class="divider">Cotisations</div>

            @forelse($membre->cotisations as $cotisation)
                <div class="badge badge-outline">{{ $cotisation->date_paiement }} — {{ $cotisation->montant }} FCFA — {{ $cotisation->statut }}</div>
            @empty
                <p class="text-gray-400">Aucune cotisation</p>
            @endforelse

            <div class="flex gap-3 mt-4">
                <a href="{{ route('membres.edit', $membre) }}" class="btn btn-warning flex-1">✏️ Modifier</a>
                <a href="{{ route('membres.index') }}" class="btn btn-ghost flex-1">Retour</a>
            </div>
        </div>
    </div>
</div>
@endsection
