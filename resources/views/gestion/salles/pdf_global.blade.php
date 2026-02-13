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
            margin: 0;
            padding: 0;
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
            font-size: 18px;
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
        }
        .summary-card {
            background-color: #f8f9fa;
            border: 1px solid #dee2e6;
            padding: 10px;
            text-align: center;
            width: 25%;
        }
        .summary-card strong { font-size: 14px; color: #084298; display: block; margin-top: 4px; }

        /* Tableau Principal */
        .main-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            table-layout: fixed;
        }
        /* Répétition du header sur les nouvelles pages */
        thead { display: table-header-group; } 
        
        th {
            background-color: #084298;
            color: #ffffff;
            padding: 8px;
            text-align: left;
            font-size: 9px;
            text-transform: uppercase;
            border: 1px solid #06357a;
        }
        td {
            padding: 6px;
            border: 1px solid #dee2e6;
            vertical-align: middle;
            word-wrap: break-word;
        }
        .text-center { text-align: center; }
        .fw-bold { font-weight: bold; }

        /* Styles des listes d'agents */
        .agent-list {
            margin: 0;
            padding-left: 12px;
            font-size: 9px;
            color: #444;
        }
        .agent-list li { margin-bottom: 1px; }

        /* Badges de Statut */
        .badge {
            display: inline-block;
            padding: 3px 7px;
            border-radius: 3px;
            font-size: 8px;
            font-weight: bold;
            text-transform: uppercase;
            text-align: center;
        }
        .bg-success { background-color: #d1e7dd; color: #0f5132; border: 1px solid #badbcc; }
        .bg-danger { background-color: #f8d7da; color: #842029; border: 1px solid #f5c2c7; }
        .bg-warning { background-color: #fff3cd; color: #664d03; border: 1px solid #ffecb5; }
        .bg-info { background-color: #cff4fc; color: #055160; border: 1px solid #b6effb; }

        /* Footer */
        .footer {
            position: fixed;
            bottom: -0.5cm;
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
                Taux d'Occupation Global<br>
                <strong>
                    @php 
                        $totalCap = $salles->sum('capacite');
                        $totalOcc = $salles->sum('places_occupees');
                        echo $totalCap > 0 ? round(($totalOcc / $totalCap) * 100, 1) : 0;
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
                <th style="width: 100px;">Étage / Localisation</th>
                <th>Agents Affectés (Titulaires)</th>
                <th style="width: 60px;" class="text-center">Capacité</th>
                <th style="width: 60px;" class="text-center">Visiteurs</th>
                <th style="width: 100px;" class="text-center">Statut</th>
            </tr>
        </thead>
        <tbody>
            @foreach($salles as $index => $salle)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td class="fw-bold">{{ $salle->nom }}</td>
                <td>{{ $salle->etage }}</td>
                <td>
                    @if($salle->agents && $salle->agents->count() > 0)
                        <ul class="agent-list">
                            @foreach($salle->agents as $agent)
                                <li>{{ $agent->nom }} {{ $agent->prenom }}</li>
                            @endforeach
                        </ul>
                    @else
                        <span style="color: #aaa; font-style: italic; font-size: 9px;">Aucun agent affecté</span>
                    @endif
                </td>
                <td class="text-center">{{ $salle->capacite }}</td>
                <td class="text-center fw-bold" style="{{ $salle->places_occupees > 0 ? 'color: #084298;' : 'color: #ccc;' }}">
                    {{ $salle->places_occupees }}
                </td>
                <td class="text-center">
                    @php
                        $statut = trim($salle->statut);
                        $badgeClass = match(true) {
                            $statut === 'Libre' => 'bg-success',
                            in_array($statut, ['Occupée', 'Occupee', 'Occupé', 'Occupe']) => 'bg-danger',
                            $statut === 'Maintenance' => 'bg-warning',
                            str_contains($statut, 'Partiel') => 'bg-info',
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
        FCPB - Système de Gestion — Page <span class="page-number"></span> — Document Confidentiel — Fait à Ouagadougou
    </div>

</body>
</html>