<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste d'appel - {{ $salle->nom }}</title>
    <style>
        @page { margin: 1.5cm 1cm; }
        body { 
            font-family: 'Helvetica', 'Arial', sans-serif; 
            font-size: 11px; 
            color: #333;
            line-height: 1.4;
        }
        .header { 
            text-align: center; 
            margin-bottom: 25px; 
            border-bottom: 2px solid #084298; 
            padding-bottom: 10px;
        }
        .header h1 { 
            margin: 0; 
            color: #084298;
            font-size: 18px;
            text-transform: uppercase;
        }
        .header p { margin: 5px 0; color: #555; font-size: 12px; }
        
        h3 {
            color: #084298;
            border-left: 4px solid #084298;
            padding-left: 8px;
            margin-top: 20px;
            font-size: 13px;
        }

        table { 
            width: 100%; 
            border-collapse: collapse; 
            margin-bottom: 20px;
            table-layout: fixed;
        }
        th, td { 
            border: 1px solid #999; 
            padding: 8px 5px; 
            text-align: left; 
            word-wrap: break-word;
        }
        th { 
            background-color: #f0f0f0; 
            color: #111;
            font-weight: bold;
            text-transform: uppercase;
            font-size: 9px;
        }
        
        /* Largeurs des colonnes */
        .col-num { width: 30px; text-align: center; }
        .col-nom { width: 160px; }
        .col-info { width: 140px; }
        .col-heure { width: 65px; text-align: center; }
        .col-sign { width: 90px; }

        .footer { 
            position: fixed; 
            bottom: 0; 
            width: 100%;
            font-size: 9px; 
            text-align: center;
            border-top: 1px solid #ccc;
            padding-top: 5px;
            color: #666;
        }
        .empty-msg {
            text-align: center;
            padding: 20px;
            color: #777;
            font-style: italic;
        }
        .text-bold { font-weight: bold; }
        .bg-light { background-color: #fafafa; }
    </style>
</head>
<body>
    <div class="header">
        <h1>LISTE DE PRÉSENCE : {{ $salle->nom }}</h1>
        <p>
            <strong>Localisation :</strong> {{ $salle->etage }} | 
            <strong>Capacité :</strong> {{ $salle->capacite }} places | 
            <strong>Date :</strong> {{ $date }}
        </p>
    </div>

    {{-- SECTION 1 : AGENTS TITULAIRES DU BUREAU --}}
    <h3>1. Personnel fixe (Agents FCPB)</h3>
    <table>
        <thead>
            <tr>
                <th class="col-num">N°</th>
                <th class="col-nom">Nom & Prénoms</th>
                <th class="col-info">Poste / Fonction</th>
                <th class="col-sign">Émargement</th>
            </tr>
        </thead>
        <tbody>
            @forelse($salle->agents as $index => $agent)
            <tr>
                <td class="col-num text-center">{{ $index + 1 }}</td>
                <td class="col-nom text-bold">{{ $agent->nom_complet }}</td>
                <td class="col-info">{{ $agent->poste ?? 'Agent affecté' }}</td>
                <td class="col-sign"></td>
            </tr>
            @empty
            <tr>
                <td colspan="4" class="empty-msg">Aucun agent affecté à ce bureau.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    {{-- SECTION 2 : VISITEURS EXTERNES --}}
    <h3>2. Visiteurs externes en cours</h3>
    <table>
        <thead>
            <tr>
                <th class="col-num">N°</th>
                <th class="col-nom">Nom du Visiteur</th>
                <th class="col-info">Motif / Objet</th>
                <th class="col-heure">Entrée</th>
                <th class="col-sign">Signature</th>
            </tr>
        </thead>
        <tbody>
            {{-- Utilisation de $occupants conformément à votre contrôleur --}}
            @forelse($occupants as $index => $visite)
            <tr>
                <td class="col-num text-center">{{ $index + 1 }}</td>
                <td class="col-nom">
                    <span class="text-bold">{{ strtoupper($visite->visiteur->nom) }}</span> 
                    {{ ucwords(strtolower($visite->visiteur->prenom)) }}
                </td>
                <td class="col-info">
                    {{ $visite->motif ?? 'Visite de service' }}
                </td>
                <td class="col-heure">
                    {{-- Correction de la variable heure_arrivee -> heure_entree --}}
                    {{ \Carbon\Carbon::parse($visite->heure_entree)->format('H:i') }}
                </td>
                <td class="col-sign"></td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="empty-msg">
                    Aucun visiteur externe actuellement présent dans cette salle.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        FCPB — Système de Gestion des Visites — Document généré informatiquement le {{ $date }}
    </div>
</body>
</html>