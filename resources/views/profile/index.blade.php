@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto">
    <h1 class="text-3xl font-bold mb-6">👤 Mon Profil</h1>

    {{-- Infos générales --}}
    <div class="card bg-base-100 shadow-xl mb-6">
        <div class="card-body">
            <h2 class="card-title mb-4">📋 Informations personnelles</h2>
            <form method="POST" action="{{ route('profile.update') }}">
                @csrf
                @method('PUT')

                <div class="form-control mb-4">
                    <label class="label"><span class="label-text font-semibold">Nom complet</span></label>
                    <input type="text" name="name" value="{{ old('name', Auth::user()->name) }}" class="input input-bordered @error('name') input-error @enderror" required>
                    @error('name') <span class="text-error text-sm">{{ $message }}</span> @enderror
                </div>

                <div class="form-control mb-6">
                    <label class="label"><span class="label-text font-semibold">Email</span></label>
                    <input type="email" name="email" value="{{ old('email', Auth::user()->email) }}" class="input input-bordered @error('email') input-error @enderror" required>
                    @error('email') <span class="text-error text-sm">{{ $message }}</span> @enderror
                </div>

                <button type="submit" class="btn btn-primary w-full">💾 Sauvegarder</button>
            </form>
        </div>
    </div>

    {{-- Changer mot de passe --}}
    <div class="card bg-base-100 shadow-xl">
        <div class="card-body">
            <h2 class="card-title mb-4">🔐 Changer le mot de passe</h2>
            <form method="POST" action="{{ route('profile.password') }}">
                @csrf
                @method('PUT')

                <div class="form-control mb-4">
                    <label class="label"><span class="label-text font-semibold">Mot de passe actuel</span></label>
                    <input type="password" name="current_password" class="input input-bordered @error('current_password') input-error @enderror" required>
                    @error('current_password') <span class="text-error text-sm">{{ $message }}</span> @enderror
                </div>

                <div class="form-control mb-4">
                    <label class="label"><span class="label-text font-semibold">Nouveau mot de passe</span></label>
                    <input type="password" name="password" class="input input-bordered @error('password') input-error @enderror" required>
                    @error('password') <span class="text-error text-sm">{{ $message }}</span> @enderror
                </div>

                <div class="form-control mb-6">
                    <label class="label"><span class="label-text font-semibold">Confirmer le mot de passe</span></label>
                    <input type="password" name="password_confirmation" class="input input-bordered" required>
                </div>

                <button type="submit" class="btn btn-warning w-full">🔑 Changer le mot de passe</button>
            </form>
        </div>
    </div>
</div>
@endsection
