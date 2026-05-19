<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Cotisations</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            color: #333;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 3px solid #6366f1;
            padding-bottom: 15px;
        }
        .header h1 {
            color: #6366f1;
            font-size: 24px;
            margin: 0;
        }
        .header p {
            color: #666;
            margin: 5px 0 0;
        }
        .info {
            display: flex;
            justify-content: space-between;
            margin-bottom: 20px;
            background: #f8f9fa;
            padding: 10px;
            border-radius: 5px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        thead {
            background-color: #6366f1;
            color: white;
        }
        thead th {
            padding: 10px;
            text-align: left;
        }
        tbody tr:nth-child(even) {
            background-color: #f3f4f6;
        }
        tbody td {
            padding: 8px 10px;
            border-bottom: 1px solid #e5e7eb;
        }
        .badge-paye {
            background: #22c55e;
            color: white;
            padding: 2px 8px;
            border-radius: 10px;
            font-size: 10px;
        }
        .badge-attente {
            background: #f59e0b;
            color: white;
            padding: 2px 8px;
            border-radius: 10px;
            font-size: 10px;
        }
        .footer {
            margin-top: 30px;
            border-top: 2px solid #e5e7eb;
            padding-top: 15px;
            display: flex;
            justify-content: space-between;
        }
        .total {
            text-align: right;
            margin-top: 15px;
            font-size: 14px;
        }
        .total span {
            font-weight: bold;
            color: #6366f1;
            font-size: 18px;
        }
    </style>
</head>
<body>

    <div class="header">
        <h1>🏦 TontineApp</h1>
        <p>Rapport des Cotisations — Généré le {{ $date }}</p>
        @if($statut)
            <p>Filtre : <strong>{{ $statut == 'payé' ? '✅ Payées' : '⏳ En attente' }}</strong></p>
        @endif
    </div>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Membre</th>
                <th>Tontine</th>
                <th>Montant</th>
                <th>Date paiement</th>
                <th>Statut</th>
            </tr>
        </thead>
        <tbody>
            @forelse($cotisations as $cotisation)
            <tr>
                <td>{{ $cotisation->id }}</td>
                <td>{{ $cotisation->membre->nom }} {{ $cotisation->membre->prenom }}</td>
                <td>{{ $cotisation->tontine->nom }}</td>
                <td><strong>{{ number_format($cotisation->montant, 0, ',', ' ') }} FCFA</strong></td>
                <td>{{ $cotisation->date_paiement }}</td>
                <td>
                    @if($cotisation->statut == 'payé')
                        <span class="badge-paye">Payé</span>
                    @else
                        <span class="badge-attente">En attente</span>
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" style="text-align:center; padding: 20px;">Aucune cotisation trouvée</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="total">
        Total : <span>{{ number_format($totalMontant, 0, ',', ' ') }} FCFA</span>
    </div>

    <div class="footer">
        <p>TontineApp © {{ date('Y') }}</p>
        <p>Total : {{ $cotisations->count() }} cotisation(s)</p>
    </div>

</body>
</html>
