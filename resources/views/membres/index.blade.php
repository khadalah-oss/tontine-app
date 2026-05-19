@extends('layouts.app')

@section('content')
<div class="flex justify-between items-center mb-6">
    <div>
        <h1 class="text-3xl font-bold">👥 Membres</h1>
        <p class="text-gray-500 mt-1">{{ $membres->total() }} membre(s) enregistré(s)</p>
    </div>
    <a href="{{ route('membres.create') }}" class="btn btn-primary gap-2">+ Nouveau membre</a>
</div>

{{-- Barre de recherche --}}
<div class="card bg-base-100 shadow mb-4">
    <div class="card-body py-3">
        <form method="GET" action="{{ route('membres.index') }}">
            <div class="flex gap-3">
                <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Rechercher un membre..." class="input input-bordered flex-1">
                <button type="submit" class="btn btn-primary">🔍 Rechercher</button>
                @if($search)
                    <a href="{{ route('membres.index') }}" class="btn btn-ghost">✖ Effacer</a>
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
                    <th>Téléphone</th>
                    <th>Email</th>
                    <th>Total cotisé</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($membres as $membre)
                <tr>
                    <td>{{ $membre->id }}</td>
                    <td>
                        <div class="flex items-center gap-3">
                            <div class="avatar placeholder">
                                <div class="bg-primary text-primary-content rounded-full w-10">
                                    <span>{{ strtoupper(substr($membre->nom, 0, 1)) }}</span>
                                </div>
                            </div>
                            <p class="font-bold">{{ $membre->nom }} {{ $membre->prenom }}</p>
                        </div>
                    </td>
                    <td>{{ $membre->telephone }}</td>
                    <td>{{ $membre->email ?? '-' }}</td>
                    <td>
                        <span class="badge badge-success">{{ number_format($membre->cotisations->sum('montant'), 0, ',', ' ') }} FCFA</span>
                    </td>
                    <td>
                        <div class="flex gap-2">
                            <a href="{{ route('membres.show', $membre) }}" class="btn btn-sm btn-info">👁</a>
                            <a href="{{ route('membres.edit', $membre) }}" class="btn btn-sm btn-warning">✏️</a>
                            <form action="{{ route('membres.destroy', $membre) }}" method="POST">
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
                        <p class="text-gray-400 text-lg">Aucun membre trouvé</p>
                        <a href="{{ route('membres.create') }}" class="btn btn-primary btn-sm mt-4">+ Ajouter un membre</a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>

        {{-- Pagination --}}
        <div class="mt-4">
            {{ $membres->appends(['search' => $search])->links() }}
        </div>
    </div>
</div>
@endsection