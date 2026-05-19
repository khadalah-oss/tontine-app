
@extends('layouts.app')

@section('content')
<div class="max-w-lg mx-auto">
    <h1 class="text-3xl font-bold mb-6">✏️ Modifier un Membre</h1>

    <div class="card bg-base-100 shadow-xl">
        <div class="card-body">
            <form action="{{ route('membres.update', $membre) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="form-control mb-4">
                    <label class="label"><span class="label-text font-semibold">Nom</span></label>
                    <input type="text" name="nom" value="{{ old('nom', $membre->nom) }}" class="input input-bordered @error('nom') input-error @enderror" required>
                    @error('nom') <span class="text-error text-sm mt-1">{{ $message }}</span> @enderror
                </div>

                <div class="form-control mb-4">
                    <label class="label"><span class="label-text font-semibold">Prénom</span></label>
                    <input type="text" name="prenom" value="{{ old('prenom', $membre->prenom) }}" class="input input-bordered @error('prenom') input-error @enderror" required>
                    @error('prenom') <span class="text-error text-sm mt-1">{{ $message }}</span> @enderror
                </div>

                <div class="form-control mb-4">
                    <label class="label"><span class="label-text font-semibold">Téléphone</span></label>
                    <input type="text" name="telephone" value="{{ old('telephone', $membre->telephone) }}" class="input input-bordered @error('telephone') input-error @enderror" required>
                    @error('telephone') <span class="text-error text-sm mt-1">{{ $message }}</span> @enderror
                </div>

                <div class="form-control mb-6">
                    <label class="label"><span class="label-text font-semibold">Email (optionnel)</span></label>
                    <input type="email" name="email" value="{{ old('email', $membre->email) }}" class="input input-bordered @error('email') input-error @enderror">
                    @error('email') <span class="text-error text-sm mt-1">{{ $message }}</span> @enderror
                </div>

                <div class="flex gap-3">
                    <button type="submit" class="btn btn-warning flex-1">Mettre à jour</button>
                    <a href="{{ route('membres.index') }}" class="btn btn-ghost flex-1">Annuler</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
