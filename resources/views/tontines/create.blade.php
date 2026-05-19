@extends('layouts.app')

@section('content')
<div class="max-w-lg mx-auto">
    <h1 class="text-3xl font-bold mb-6">➕ Créer une Tontine</h1>

    <div class="card bg-base-100 shadow-xl">
        <div class="card-body">
            <form action="{{ route('tontines.store') }}" method="POST">
                @csrf

                <div class="form-control mb-4">
                    <label class="label"><span class="label-text font-semibold">Nom de la tontine</span></label>
                    <input type="text" name="nom" value="{{ old('nom') }}" class="input input-bordered @error('nom') input-error @enderror" required>
                    @error('nom') <span class="text-error text-sm mt-1">{{ $message }}</span> @enderror
                </div>

                <div class="form-control mb-4">
                    <label class="label"><span class="label-text font-semibold">Montant de cotisation (FCFA)</span></label>
                    <input type="number" name="montant_cotisation" value="{{ old('montant_cotisation') }}" class="input input-bordered @error('montant_cotisation') input-error @enderror" required>
                    @error('montant_cotisation') <span class="text-error text-sm mt-1">{{ $message }}</span> @enderror
                </div>

                <div class="form-control mb-4">
                    <label class="label"><span class="label-text font-semibold">Fréquence</span></label>
                    <select name="frequence" class="select select-bordered @error('frequence') select-error @enderror" required>
                        <option value="mensuel" {{ old('frequence') == 'mensuel' ? 'selected' : '' }}>Mensuel</option>
                        <option value="hebdomadaire" {{ old('frequence') == 'hebdomadaire' ? 'selected' : '' }}>Hebdomadaire</option>
                    </select>
                    @error('frequence') <span class="text-error text-sm mt-1">{{ $message }}</span> @enderror
                </div>

                <div class="form-control mb-6">
                    <label class="label"><span class="label-text font-semibold">Date de début</span></label>
                    <input type="date" name="date_debut" value="{{ old('date_debut') }}" class="input input-bordered @error('date_debut') input-error @enderror" required>
                    @error('date_debut') <span class="text-error text-sm mt-1">{{ $message }}</span> @enderror
                </div>

                <div class="flex gap-3">
                    <button type="submit" class="btn btn-primary flex-1">Créer</button>
                    <a href="{{ route('tontines.index') }}" class="btn btn-ghost flex-1">Annuler</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection