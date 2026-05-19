<!DOCTYPE html>
<html lang="fr" id="html-root" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TontineApp</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-base-200">

    <div class="navbar bg-primary text-primary-content shadow-lg sticky top-0 z-50">
        <div class="navbar-start">
            <div class="dropdown">
                <label tabindex="0" class="btn btn-ghost lg:hidden">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </label>
                <ul tabindex="0" class="menu menu-sm dropdown-content mt-3 z-[1] p-2 shadow bg-primary text-primary-content rounded-box w-52">
                    <li><a href="{{ route('dashboard') }}">📊 Dashboard</a></li>
                    <li><a href="{{ route('membres.index') }}">👥 Membres</a></li>
                    <li><a href="{{ route('tontines.index') }}">💰 Tontines</a></li>
                    <li><a href="{{ route('cotisations.index') }}">📋 Cotisations</a></li>
                    <li><a href="{{ route('tours.index') }}">🔄 Tours</a></li>
                    @if(Auth::user()->isAdmin())
                        <li><a href="{{ route('admin.index') }}">🔒 Admin</a></li>
                    @endif
                </ul>
            </div>
            <a href="{{ route('dashboard') }}" class="btn btn-ghost text-xl font-bold">🏦 TontineApp</a>
        </div>

        <div class="navbar-center hidden lg:flex">
            <ul class="menu menu-horizontal px-1 gap-1">
                <li><a href="{{ route('dashboard') }}" class="font-semibold {{ request()->routeIs('dashboard') ? 'bg-primary-focus' : '' }}">📊 Dashboard</a></li>
                <li><a href="{{ route('membres.index') }}" class="font-semibold {{ request()->routeIs('membres.*') ? 'bg-primary-focus' : '' }}">👥 Membres</a></li>
                <li><a href="{{ route('tontines.index') }}" class="font-semibold {{ request()->routeIs('tontines.*') ? 'bg-primary-focus' : '' }}">💰 Tontines</a></li>
                <li><a href="{{ route('cotisations.index') }}" class="font-semibold {{ request()->routeIs('cotisations.*') ? 'bg-primary-focus' : '' }}">📋 Cotisations</a></li>
                <li><a href="{{ route('tours.index') }}" class="font-semibold {{ request()->routeIs('tours.*') ? 'bg-primary-focus' : '' }}">🔄 Tours</a></li>
                @if(Auth::user()->isAdmin())
                    <li><a href="{{ route('admin.index') }}" class="font-semibold {{ request()->routeIs('admin.*') ? 'bg-primary-focus' : '' }}">🔒 Admin</a></li>
                @endif
            </ul>
        </div>

        <div class="navbar-end gap-2">
            {{-- Bouton mode sombre --}}
            <button id="theme-toggle" class="btn btn-ghost btn-circle" onclick="toggleTheme()">
                <span id="theme-icon">🌙</span>
            </button>

            <div class="dropdown dropdown-end">
                <label tabindex="0" class="btn btn-ghost gap-2">
                    <div class="avatar placeholder">
                        <div class="bg-primary-focus text-primary-content rounded-full w-8">
                            <span>{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</span>
                        </div>
                    </div>
                    <span class="hidden md:block">{{ Auth::user()->name }}</span>
                    @if(Auth::user()->isAdmin())
                        <span class="badge badge-error badge-sm">Admin</span>
                    @endif
                    ▼
                </label>
                <ul tabindex="0" class="dropdown-content menu p-2 shadow-lg bg-base-100 text-base-content rounded-box w-52 mt-2">
                    <li class="menu-title"><span>Mon compte</span></li>
                    <li><a href="{{ route('profile.index') }}">👤 Mon profil</a></li>
                    @if(Auth::user()->isAdmin())
                        <li><a href="{{ route('admin.index') }}">🔒 Gestion users</a></li>
                    @endif
                    <div class="divider my-0"></div>
                    <li>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="text-error">🚪 Déconnexion</button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <main class="container mx-auto px-4 py-8 max-w-7xl">
        @if(session('success'))
            <div class="alert alert-success mb-6 shadow-md">
                <svg xmlns="http://www.w3.org/2000/svg" class="stroke-current shrink-0 h-6 w-6" fill="none" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-error mb-6 shadow-md">
                <svg xmlns="http://www.w3.org/2000/svg" class="stroke-current shrink-0 h-6 w-6" fill="none" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="footer footer-center p-4 bg-base-300 text-base-content mt-8">
        <div>
            <p>© {{ date('Y') }} TontineApp — Tous droits réservés</p>
        </div>
    </footer>

    {{-- Script mode sombre --}}
    <script>
        // Charger le thème sauvegardé
        const savedTheme = localStorage.getItem('theme') || 'light';
        document.getElementById('html-root').setAttribute('data-theme', savedTheme);
        document.getElementById('theme-icon').textContent = savedTheme === 'dark' ? '☀️' : '🌙';

        function toggleTheme() {
            const html = document.getElementById('html-root');
            const icon = document.getElementById('theme-icon');
            const current = html.getAttribute('data-theme');
            const next = current === 'light' ? 'dark' : 'light';
            html.setAttribute('data-theme', next);
            icon.textContent = next === 'dark' ? '☀️' : '🌙';
            localStorage.setItem('theme', next);
        }
    </script>

</body>
</html>