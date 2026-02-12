<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>{{ $title }}</title>
    <style>
        /* Configuration de la page */
        @page {
            margin: 1cm;
        }
        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            font-size: 9pt;
            color: #333;
            line-height: 1.4;
        }

        /* En-tête */
        .header {
            border-bottom: 2px solid #000;
            margin-bottom: 20px;
            padding-bottom: 10px;
        }
        .header table {
            width: 100%;
            border: none;
        }
        .company-name {
            font-size: 18pt;
            font-weight: bold;
            color: #000;
        }
        .report-title {
            font-size: 14pt;
            text-transform: uppercase;
            margin-top: 5px;
        }

        /* Statistiques rapides */
        .summary {
            margin-bottom: 20px;
            font-style: italic;
        }

        /* Tableau des logs */
        table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed; /* Pour éviter que les colonnes ne dépassent */
        }
        th {
            background-color: #f2f2f2;
            color: #000;
            font-weight: bold;
            text-transform: uppercase;
            font-size: 8pt;
            border: 1px solid #ccc;
            padding: 8px;
        }
        td {
            border: 1px solid #ccc;
            padding: 6px;
            word-wrap: break-word; /* Force le texte long à aller à la ligne */
        }
        .text-center { text-align: center; }
        .fw-bold { font-weight: bold; }

        /* Couleurs des événements */
        .event-create { color: #155724; font-weight: bold; }
        .event-update { color: #856404; font-weight: bold; }
        .event-delete { color: #721c24; font-weight: bold; }

        /* Pied de page */
        .footer {
            position: fixed;
            bottom: 0;
            width: 100%;
            text-align: center;
            font-size: 8pt;
            border-top: 1px solid #ccc;
            padding-top: 5px;
        }
    </style>
</head>
<body>

    <div class="header">
        <table>
            <tr>
                <td style="border:none; width: 70%;">
                    <div class="company-name">FCPB SÉCURITÉ</div>
                    <div class="report-title">{{ $title }}</div>
                </td>
                <td style="border:none; width: 30%; text-align: right;">
                    <strong>Date :</strong> {{ $date }}<br>
                    <strong>ID Rapport :</strong> #AUD-{{ date('Ymd') }}
                </td>
            </tr>
        </table>
    </div>

    <div class="summary">
        Ce document contient la liste exhaustive des activités enregistrées sur la plateforme. 
        Nombre total d'enregistrements : <strong>{{ count($logs) }}</strong>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 15%;">Date & Heure</th>
                <th style="width: 15%;">Utilisateur</th>
                <th style="width: 12%;">Action</th>
                <th style="width: 15%;">Module</th>
                <th style="width: 10%;">ID Mod.</th>
                <th style="width: 15%;">Adresse IP</th>
                <th style="width: 18%;">Navigateur/Appareil</th>
            </tr>
        </thead>
        <tbody>
            @foreach($logs as $log)
            <tr>
                <td class="text-center">{{ $log->created_at->format('d/m/Y H:i:s') }}</td>
                <td class="fw-bold">{{ $log->user->name ?? 'Système' }}</td>
                <td class="text-center">
                    @php
                        $class = match($log->event) {
                            'CRÉATION' => 'event-create',
                            'MODIFICATION' => 'event-update',
                            'SUPPRESSION' => 'event-delete',
                            default => ''
                        };
                    @endphp
                    <span class="{{ $class }}">{{ $log->event }}</span>
                </td>
                <td>{{ class_basename($log->auditable_type) }}</td>
                <td class="text-center">#{{ $log->auditable_id }}</td>
                <td class="text-center">{{ $log->ip_address }}</td>
                <td style="font-size: 7pt;">{{ Str::limit($log->user_agent, 40) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        Document généré automatiquement par le système de gestion FCPB - Confidentiel
    </div>

</body>
</html>