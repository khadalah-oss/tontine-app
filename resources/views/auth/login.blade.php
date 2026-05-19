<!DOCTYPE html>
<html lang="fr" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TontineApp — Connexion</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-primary flex items-center justify-center">
    <div class="card w-full max-w-md bg-base-100 shadow-2xl">
        <div class="card-body">
            <div class="text-center mb-6">
                <h1 class="text-4xl font-bold text-primary">🏦 TontineApp</h1>
                <p class="text-gray-500 mt-2">Connectez-vous à votre compte</p>
            </div>

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="form-control mb-4">
                    <label class="label"><span class="label-text font-semibold">Email</span></label>
                    <input type="email" name="email" value="{{ old('email') }}" class="input input-bordered @error('email') input-error @enderror" placeholder="exemple@email.com" required autofocus>
                    @error('email') <span class="text-error text-sm mt-1">{{ $message }}</span> @enderror
                </div>

                <div class="form-control mb-4">
                    <label class="label"><span class="label-text font-semibold">Mot de passe</span></label>
                    <input type="password" name="password" class="input input-bordered @error('password') input-error @enderror" placeholder="••••••••" required>
                    @error('password') <span class="text-error text-sm mt-1">{{ $message }}</span> @enderror
                </div>

                <div class="form-control mb-6">
                    <label class="cursor-pointer label justify-start gap-3">
                        <input type="checkbox" name="remember" class="checkbox checkbox-primary">
                        <span class="label-text">Se souvenir de moi</span>
                    </label>
                </div>

                <button type="submit" class="btn btn-primary w-full">🔐 Se connecter</button>

                <div class="divider">OU</div>

                <a href="{{ route('register') }}" class="btn btn-outline btn-primary w-full">➕ Créer un compte</a>
            </form>
        </div>
    </div>
</body>
</html>