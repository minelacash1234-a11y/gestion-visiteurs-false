<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Fiche d'Occupation - {{ $salle->nom }}</title>
    <style>
        @page { margin: 2cm; }
        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            font-size: 12px;
            color: #333;
            line-height: 1.5;
        }
        /* En-tête */
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #084298;
            padding-bottom: 10px;
        }
        .header h1 {
            color: #084298;
            margin: 0;
            text-transform: uppercase;
            font-size: 22px;
        }
        .header p { margin: 5px 0; color: #666; }

        /* Infos Salle */
        .info-section {
            margin-bottom: 25px;
            background: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
        }
        .info-grid { width: 100%; }
        .info-label { font-weight: bold; color: #084298; width: 30%; }
        .info-value { width: 70%; }

        /* Tableaux */
        h3 {
            border-left: 4px solid #084298;
            padding-left: 10px;
            color: #333;
            margin-top: 25px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th {
            background-color: #084298;
            color: white;
            text-align: left;
            padding: 10px;
            text-transform: uppercase;
            font-size: 10px;
        }
        td {
            padding: 10px;
            border-bottom: 1px solid #ddd;
        }
        .badge {
            padding: 3px 8px;
            border-radius: 10px;
            font-size: 10px;
            font-weight: bold;
        }
        .bg-success { background-color: #d1e7dd; color: #0f5132; }

        /* Footer */
        .footer {
            position: fixed;
            bottom: 0;
            width: 100%;
            text-align: center;
            font-size: 10px;
            color: #999;
            border-top: 1px solid #eee;
            padding-top: 5px;
        }
    </style>
</head>
<body>

    <div class="header">
        <h1>Fiche d'Occupation Salle</h1>
        <p>Généré le : {{ $date }}</p>
    </div>

    <div class="info-section">
        <table class="info-grid">
            <tr>
                <td class="info-label">Bureau / Salle :</td>
                <td class="info-value"><strong>{{ $salle->nom }}</strong></td>
            </tr>
            <tr>
                <td class="info-label">Localisation :</td>
                <td class="info-value">{{ $salle->etage }}</td>
            </tr>
            <tr>
                <td class="info-label">Capacité :</td>
                <td class="info-value">{{ $salle->capacite }} places</td>
            </tr>
            <tr>
                <td class="info-label">Statut actuel :</td>
                <td class="info-value">
                    <span class="badge bg-success">{{ $salle->statut }}</span>
                </td>
            </tr>
        </table>
    </div>

    {{-- 1. Agents Fixes --}}
    <h3>Agents Affectés (Répertoire)</h3>
    <table>
        <thead>
            <tr>
                <th style="width: 50%;">Nom & Prénom(s)</th>
                <th style="width: 50%;">Poste / Fonction</th>
            </tr>
        </thead>
        <tbody>
            @forelse($salle->agents as $agent)
                <tr>
                    <td><strong>{{ $agent->nom_complet }}</strong></td>
                    <td>{{ $agent->poste ?? 'Agent titulaire' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="2" style="text-align: center; color: #999;">Aucun agent affecté à ce bureau.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{-- 2. Visiteurs en cours --}}
    <h3>Visiteurs Externes Présents</h3>
    <table>
        <thead>
            <tr>
                <th style="width: 40%;">Nom du Visiteur</th>
                <th style="width: 30%;">Heure d'Entrée</th>
                <th style="width: 30%;">Statut</th>
            </tr>
        </thead>
        <tbody>
            @forelse($occupants as $visite)
                <tr>
                    <td>{{ $visite->visiteur->nom }} {{ $visite->visiteur->prenom }}</td>
                    <td>{{ \Carbon\Carbon::parse($visite->heure_entree)->format('H:i') }}</td>
                    <td>En cours</td>
                </tr>
            @empty
                <tr>
                    <td colspan="3" style="text-align: center; color: #999;">Aucun visiteur actuellement dans la salle.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        FCPB - Système de Gestion des Visites - Document Officiel - Page 1/1
    </div>

</body>
</html>