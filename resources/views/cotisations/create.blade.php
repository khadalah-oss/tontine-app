@extends('layouts.app')

@section('content')
<div class="max-w-lg mx-auto">
    <h1 class="text-3xl font-bold mb-6">➕ Enregistrer une Cotisation</h1>

    <div class="card bg-base-100 shadow-xl">
        <div class="card-body">
            <form action="{{ route('cotisations.store') }}" method="POST">
                @csrf

                <div class="form-control mb-4">
                    <label class="label"><span class="label-text font-semibold">Membre</span></label>
                    <select name="membre_id" class="select select-bordered @error('membre_id') select-error @enderror" required>
                        <option value="">-- Choisir un membre --</option>
                        @foreach($membres as $membre)
                            <option value="{{ $membre->id }}" {{ old('membre_id') == $membre->id ? 'selected' : '' }}>
                                {{ $membre->nom }} {{ $membre->prenom }}
                            </option>
                        @endforeach
                    </select>
                    @error('membre_id') <span class="text-error text-sm mt-1">{{ $message }}</span> @enderror
                </div>

                <div class="form-control mb-4">
                    <label class="label"><span class="label-text font-semibold">Tontine</span></label>
                    <select name="tontine_id" class="select select-bordered @error('tontine_id') select-error @enderror" required>
                        <option value="">-- Choisir une tontine --</option>
                        @foreach($tontines as $tontine)
                            <option value="{{ $tontine->id }}" {{ old('tontine_id') == $tontine->id ? 'selected' : '' }}>
                                {{ $tontine->nom }}
                            </option>
                        @endforeach
                    </select>
                    @error('tontine_id') <span class="text-error text-sm mt-1">{{ $message }}</span> @enderror
                </div>

                <div class="form-control mb-4">
                    <label class="label"><span class="label-text font-semibold">Montant (FCFA)</span></label>
                    <input type="number" name="montant" value="{{ old('montant') }}" class="input input-bordered @error('montant') input-error @enderror" required>
                    @error('montant') <span class="text-error text-sm mt-1">{{ $message }}</span> @enderror
                </div>

                <div class="form-control mb-4">
                    <label class="label"><span class="label-text font-semibold">Date de paiement</span></label>
                    <input type="date" name="date_paiement" value="{{ old('date_paiement') }}" class="input input-bordered @error('date_paiement') input-error @enderror" required>
                    @error('date_paiement') <span class="text-error text-sm mt-1">{{ $message }}</span> @enderror
                </div>

                <div class="form-control mb-6">
                    <label class="label"><span class="label-text font-semibold">Statut</span></label>
                    <select name="statut" class="select select-bordered @error('statut') select-error @enderror" required>
                        <option value="payé" {{ old('statut') == 'payé' ? 'selected' : '' }}>Payé</option>
                        <option value="en attente" {{ old('statut') == 'en attente' ? 'selected' : '' }}>En attente</option>
                    </select>
                    @error('statut') <span class="text-error text-sm mt-1">{{ $message }}</span> @enderror
                </div>

                <div class="flex gap-3">
                    <button type="submit" class="btn btn-primary flex-1">Enregistrer</button>
                    <a href="{{ route('cotisations.index') }}" class="btn btn-ghost flex-1">Annuler</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection