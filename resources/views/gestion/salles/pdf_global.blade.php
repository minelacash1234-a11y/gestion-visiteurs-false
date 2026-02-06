<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Répertoire Global des Salles - FCPB</title>
    <style>
        @page { 
            margin: 1cm 1.5cm; 
            size: a4 landscape; 
        }
        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            font-size: 11px;
            color: #333;
            line-height: 1.4;
        }
        /* En-tête */
        .header {
            width: 100%;
            border-bottom: 3px solid #084298;
            margin-bottom: 20px;
            padding-bottom: 10px;
        }
        .header table { width: 100%; border: none; border-collapse: collapse; }
        .header td { border: none; padding: 0; }
        .title {
            font-size: 20px;
            color: #084298;
            font-weight: bold;
            text-transform: uppercase;
        }
        .date-info { text-align: right; color: #666; font-size: 10px; }

        /* Statistiques de synthèse */
        .summary-box {
            width: 100%;
            margin-bottom: 20px;
            border-collapse: collapse;
            table-layout: fixed;
        }
        .summary-card {
            background: #f8f9fa;
            border: 1px solid #dee2e6;
            padding: 10px;
            text-align: center;
        }
        .summary-card strong { font-size: 14px; color: #084298; display: block; margin-top: 4px; }

        /* Tableau Principal */
        table.main-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th {
            background-color: #084298;
            color: white;
            padding: 10px;
            text-align: left;
            font-size: 10px;
            text-transform: uppercase;
            border: 1px solid #06357a;
        }
        td {
            padding: 8px;
            border: 1px solid #dee2e6;
            vertical-align: top;
        }
        .text-center { text-align: center; }
        .fw-bold { font-weight: bold; }

        /* Styles des listes d'agents */
        .agent-list {
            margin: 0;
            padding-left: 15px;
            font-size: 10px;
            color: #444;
        }
        .agent-list li { margin-bottom: 2px; }

        /* Badges de Statut */
        .badge {
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 9px;
            font-weight: bold;
            display: inline-block;
            text-transform: uppercase;
        }
        .bg-success { background-color: #d1e7dd; color: #0f5132; }
        .bg-danger { background-color: #f8d7da; color: #842029; }
        .bg-warning { background-color: #fff3cd; color: #664d03; }
        .bg-info { background-color: #cff4fc; color: #055160; }

        /* Footer & Pagination */
        .footer {
            position: fixed;
            bottom: -10px;
            left: 0;
            right: 0;
            text-align: center;
            font-size: 9px;
            color: #999;
            border-top: 1px solid #eee;
            padding-top: 5px;
        }
        .page-number:after { content: counter(page); }
    </style>
</head>
<body>

    <div class="header">
        <table>
            <tr>
                <td class="title">Répertoire Global des Salles & Bureaux</td>
                <td class="date-info">
                    <strong>FCPB - Service Logistique</strong><br>
                    Document généré le : {{ $date }}
                </td>
            </tr>
        </table>
    </div>

    {{-- 1. Tableau récapitulatif --}}
    <table class="summary-box">
        <tr>
            <td class="summary-card">Total Salles<br><strong>{{ $salles->count() }}</strong></td>
            <td class="summary-card">Capacité Totale<br><strong>{{ $salles->sum('capacite') }}</strong></td>
            <td class="summary-card">Occupants Actuels<br><strong>{{ $salles->sum('places_occupees') }}</strong></td>
            <td class="summary-card">
                Taux d'Occupation<br>
                <strong>
                    @php 
                        $totalCap = $salles->sum('capacite');
                        echo $totalCap > 0 ? round(($salles->sum('places_occupees') / $totalCap) * 100, 1) : 0;
                    @endphp%
                </strong>
            </td>
        </tr>
    </table>

    {{-- 2. Liste détaillée --}}
    <table class="main-table">
        <thead>
            <tr>
                <th style="width: 30px;" class="text-center">N°</th>
                <th style="width: 140px;">Nom de la Salle</th>
                <th style="width: 100px;">Étage / Local.</th>
                <th>Agents Affectés (Titulaires)</th>
                <th style="width: 60px;" class="text-center">Capacité</th>
                <th style="width: 60px;" class="text-center">Visiteurs</th>
                <th style="width: 90px;" class="text-center">Statut</th>
            </tr>
        </thead>
        <tbody>
            @foreach($salles as $index => $salle)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td class="fw-bold">{{ $salle->nom }}</td>
                <td>{{ $salle->etage }}</td>
                <td>
                    <ul class="agent-list">
                        @forelse($salle->agents as $agent)
                            <li>{{ $agent->nom_complet }}</li>
                        @empty
                            <li style="list-style: none; margin-left: -15px; color: #aaa;"><em>Aucun agent affecté</em></li>
                        @endforelse
                    </ul>
                </td>
                <td class="text-center">{{ $salle->capacite }}</td>
                <td class="text-center fw-bold" style="{{ $salle->places_occupees > 0 ? 'color: #084298;' : 'color: #ccc;' }}">
                    {{ $salle->places_occupees }}
                </td>
                <td class="text-center">
                    @php
                        $badgeClass = match($salle->statut) {
                            'Libre' => 'bg-success',
                            'Occupée' => 'bg-danger',
                            'Maintenance' => 'bg-warning',
                            'Partielle', 'Partiellement Occupée' => 'bg-info',
                            default => 'bg-info'
                        };
                    @endphp
                    <span class="badge {{ $badgeClass }}">
                        {{ $salle->statut }}
                    </span>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        FCPB - Système de Gestion — Page <span class="page-number"></span> — Confidentiel
    </div>

</body>
</html>