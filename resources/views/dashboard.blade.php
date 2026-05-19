@extends('layouts.app')

@section('content')

{{-- En-tête --}}
<div class="flex justify-between items-center mb-8">
    <div>
        <h1 class="text-3xl font-bold">📊 Tableau de bord</h1>
        <p class="text-gray-500 mt-1">Bienvenue, <span class="font-semibold text-primary">{{ Auth::user()->name }}</span> 👋</p>
    </div>
    <div class="text-right">
        <p class="text-sm text-gray-400">{{ now()->format('d/m/Y') }}</p>
        <p class="text-sm text-gray-400">{{ now()->format('H:i') }}</p>
    </div>
</div>

{{-- Statistiques principales --}}
<div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
    <div class="card bg-primary text-primary-content shadow-xl hover:shadow-2xl transition-all hover:-translate-y-1">
        <div class="card-body p-4">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-xs opacity-75">Total Membres</p>
                    <p class="text-3xl font-bold mt-1">{{ $totalMembres }}</p>
                </div>
                <span class="text-3xl">👥</span>
            </div>
            <a href="{{ route('membres.index') }}" class="btn btn-xs btn-ghost mt-2 w-full">Voir →</a>
        </div>
    </div>

    <div class="card bg-secondary text-secondary-content shadow-xl hover:shadow-2xl transition-all hover:-translate-y-1">
        <div class="card-body p-4">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-xs opacity-75">Total Tontines</p>
                    <p class="text-3xl font-bold mt-1">{{ $totalTontines }}</p>
                </div>
                <span class="text-3xl">💰</span>
            </div>
            <a href="{{ route('tontines.index') }}" class="btn btn-xs btn-ghost mt-2 w-full">Voir →</a>
        </div>
    </div>

    <div class="card bg-success text-success-content shadow-xl hover:shadow-2xl transition-all hover:-translate-y-1">
        <div class="card-body p-4">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-xs opacity-75">Total Cotisations</p>
                    <p class="text-2xl font-bold mt-1">{{ number_format($totalCotisations, 0, ',', ' ') }}</p>
                    <p class="text-xs opacity-75">FCFA</p>
                </div>
                <span class="text-3xl">📋</span>
            </div>
            <div class="mt-2">
                <span class="badge badge-xs">✅ {{ $cotisationsPayees }} payées</span>
            </div>
        </div>
    </div>

    <div class="card bg-warning text-warning-content shadow-xl hover:shadow-2xl transition-all hover:-translate-y-1">
        <div class="card-body p-4">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-xs opacity-75">En attente</p>
                    <p class="text-3xl font-bold mt-1">{{ $cotisationsAttente }}</p>
                    <p class="text-xs opacity-75">cotisations</p>
                </div>
                <span class="text-3xl">⏳</span>
            </div>
            <a href="{{ route('cotisations.index') }}" class="btn btn-xs btn-ghost mt-2 w-full">Voir →</a>
        </div>
    </div>
</div>

{{-- Statistiques Tours --}}
<div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
    <div class="stat bg-base-100 shadow rounded-xl hover:shadow-lg transition-shadow">
        <div class="stat-figure text-primary text-3xl">🔄</div>
        <div class="stat-title">Total Tours</div>
        <div class="stat-value text-primary">{{ $totalTours }}</div>
        <div class="stat-desc">tours planifiés</div>
    </div>
    <div class="stat bg-base-100 shadow rounded-xl hover:shadow-lg transition-shadow">
        <div class="stat-figure text-success text-3xl">✅</div>
        <div class="stat-title">Tours Passés</div>
        <div class="stat-value text-success">{{ $toursPassés }}</div>
        <div class="stat-desc">complétés</div>
    </div>
    <div class="stat bg-base-100 shadow rounded-xl hover:shadow-lg transition-shadow">
        <div class="stat-figure text-warning text-3xl">⏳</div>
        <div class="stat-title">Tours en Attente</div>
        <div class="stat-value text-warning">{{ $toursEnAttente }}</div>
        <div class="stat-desc">à venir</div>
    </div>
</div>

{{-- Actions rapides --}}
<div class="card bg-base-100 shadow-xl mb-6">
    <div class="card-body py-4">
        <h2 class="card-title mb-3">⚡ Actions rapides</h2>
        <div class="flex flex-wrap gap-3">
            <a href="{{ route('membres.create') }}" class="btn btn-primary btn-sm gap-2">👥 Nouveau membre</a>
            <a href="{{ route('tontines.create') }}" class="btn btn-secondary btn-sm gap-2">💰 Nouvelle tontine</a>
            <a href="{{ route('cotisations.create') }}" class="btn btn-success btn-sm gap-2">📋 Nouvelle cotisation</a>
            <a href="{{ route('tours.create') }}" class="btn btn-warning btn-sm gap-2">🔄 Nouveau tour</a>
            <a href="{{ route('cotisations.pdf') }}" class="btn btn-error btn-sm gap-2">🖨️ Export PDF</a>
        </div>
    </div>
</div>

{{-- Graphiques --}}
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
    <div class="card bg-base-100 shadow-xl">
        <div class="card-body">
            <h2 class="card-title mb-4">📈 Cotisations par mois ({{ date('Y') }})</h2>
            <canvas id="cotisationsChart" height="200"></canvas>
        </div>
    </div>

    <div class="card bg-base-100 shadow-xl">
        <div class="card-body">
            <h2 class="card-title mb-4">🥧 Statut des cotisations</h2>
            <canvas id="statutChart" height="200"></canvas>
        </div>
    </div>
</div>

{{-- Top membres + dernières cotisations --}}
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">

    {{-- Top membres --}}
    <div class="card bg-base-100 shadow-xl">
        <div class="card-body">
            <h2 class="card-title mb-4">🏆 Top Membres</h2>
            <div class="space-y-3">
                @forelse($topMembres as $index => $membre)
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <span class="badge badge-primary">{{ $index + 1 }}</span>
                        <div class="avatar placeholder">
                            <div class="bg-primary text-primary-content rounded-full w-8">
                                <span class="text-xs">{{ strtoupper(substr($membre->nom, 0, 1)) }}</span>
                            </div>
                        </div>
                        <span class="font-semibold text-sm">{{ $membre->nom }}</span>
                    </div>
                    <span class="badge badge-success text-xs">{{ number_format($membre->cotisations_sum_montant ?? 0, 0, ',', ' ') }} FCFA</span>
                </div>
                @empty
                <p class="text-gray-400 text-sm">Aucun membre</p>
                @endforelse
            </div>
        </div>
    </div>

    {{-- Derniers membres --}}
    <div class="card bg-base-100 shadow-xl">
        <div class="card-body">
            <div class="flex justify-between items-center mb-4">
                <h2 class="card-title">👥 Derniers Membres</h2>
                <a href="{{ route('membres.index') }}" class="btn btn-xs btn-ghost">Voir tout</a>
            </div>
            <div class="space-y-2">
                @forelse($derniersMembres as $membre)
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <div class="avatar placeholder">
                            <div class="bg-secondary text-secondary-content rounded-full w-8">
                                <span class="text-xs">{{ strtoupper(substr($membre->nom, 0, 1)) }}</span>
                            </div>
                        </div>
                        <div>
                            <p class="font-semibold text-sm">{{ $membre->nom }} {{ $membre->prenom }}</p>
                            <p class="text-xs text-gray-400">{{ $membre->telephone }}</p>
                        </div>
                    </div>
                    <a href="{{ route('membres.show', $membre) }}" class="btn btn-xs btn-info">👁</a>
                </div>
                @empty
                <p class="text-gray-400 text-sm">Aucun membre</p>
                @endforelse
            </div>
        </div>
    </div>

    {{-- Dernières cotisations --}}
    <div class="card bg-base-100 shadow-xl">
        <div class="card-body">
            <div class="flex justify-between items-center mb-4">
                <h2 class="card-title">💰 Dernières Cotisations</h2>
                <a href="{{ route('cotisations.index') }}" class="btn btn-xs btn-ghost">Voir tout</a>
            </div>
            <div class="space-y-2">
                @forelse($dernieresCotisations as $cotisation)
                <div class="flex items-center justify-between">
                    <div>
                        <p class="font-semibold text-sm">{{ $cotisation->membre->nom }}</p>
                        <p class="text-xs text-gray-400">{{ $cotisation->tontine->nom }}</p>
                    </div>
                    <div class="text-right">
                        <p class="font-bold text-sm">{{ number_format($cotisation->montant, 0, ',', ' ') }} FCFA</p>
                        @if($cotisation->statut == 'payé')
                            <span class="badge badge-success badge-xs">✅</span>
                        @else
                            <span class="badge badge-warning badge-xs">⏳</span>
                        @endif
                    </div>
                </div>
                @empty
                <p class="text-gray-400 text-sm">Aucune cotisation</p>
                @endforelse
            </div>
        </div>
    </div>

</div>

{{-- Scripts Chart.js --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx1 = document.getElementById('cotisationsChart').getContext('2d');
    new Chart(ctx1, {
        type: 'bar',
        data: {
            labels: @json($moisLabels),
            datasets: [{
                label: 'Montant (FCFA)',
                data: @json($moisData),
                backgroundColor: 'rgba(99, 102, 241, 0.7)',
                borderColor: 'rgba(99, 102, 241, 1)',
                borderWidth: 2,
                borderRadius: 6,
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { display: false } },
            scales: { y: { beginAtZero: true } }
        }
    });

    const ctx2 = document.getElementById('statutChart').getContext('2d');
    new Chart(ctx2, {
        type: 'doughnut',
        data: {
            labels: ['Payées', 'En attente'],
            datasets: [{
                data: [{{ $cotisationsPayees }}, {{ $cotisationsAttente }}],
                backgroundColor: ['rgba(34, 197, 94, 0.8)', 'rgba(234, 179, 8, 0.8)'],
                borderColor: ['rgba(34, 197, 94, 1)', 'rgba(234, 179, 8, 1)'],
                borderWidth: 2,
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { position: 'bottom' } }
        }
    });
</script>
@endsection