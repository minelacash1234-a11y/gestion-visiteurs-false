<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <style>
        /* Format CR80 strict (86mm x 54mm) */
        @page { 
            size: 8.6cm 5.4cm; 
            margin: 0; 
        }
        
        html, body { 
            margin: 0; 
            padding: 0; 
            width: 8.6cm;
            height: 5.4cm;
            overflow: hidden; 
            background: #fff;
            font-family: 'Helvetica', 'Arial', sans-serif;
            -webkit-print-color-adjust: exact;
        }

        .badge-card {
            width: 8.6cm;
            height: 5.3cm; /* Un peu moins que 5.4 pour éviter la page blanche */
            position: relative;
            overflow: hidden;
            border: 0.1pt solid #1a7d32;
            box-sizing: border-box;
        }

        /* En-tête */
        .header {
            background: #1a7d32;
            height: 1.1cm;
            width: 100%;
            position: relative;
        }

        .logo-container {
            position: absolute;
            top: 0.1cm;
            left: 0.3cm;
            width: 0.9cm;
            height: 0.9cm;
            background: #fff;
            border-radius: 2px;
            text-align: center;
        }

        .logo-container img {
            width: 85%;
            height: 85%;
            margin-top: 7.5%;
            object-fit: contain;
        }

        .header-text {
            padding-left: 1.4cm;
            line-height: 1.1cm;
            color: white;
            font-size: 11px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.8px;
        }

        /* Photo de l'agent */
        .photo-area {
            position: absolute;
            top: 1.3cm;
            left: 0.4cm;
            width: 2.3cm;
            height: 2.9cm;
            border: 1pt solid #1a7d32;
            background: #f0f0f0;
            overflow: hidden;
        }

        .photo-area img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        /* Détails de l'agent */
        .details {
            position: absolute;
            top: 1.25cm;
            left: 3.0cm;
            right: 0.3cm;
        }

        .nom-agent {
            font-size: 10.5px;
            font-weight: bold;
            color: #1a7d32;
            margin-bottom: 1px;
            text-transform: uppercase;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .fonction-agent {
            font-size: 8.5px;
            color: #333;
            font-weight: bold;
            margin-bottom: 5px;
            border-bottom: 1.5pt solid #ffcc00;
            padding-bottom: 2px;
            text-transform: capitalize;
        }

        .info-row {
            font-size: 8px;
            margin-bottom: 3px;
            line-height: 1.1;
        }

        .label {
            font-weight: bold;
            color: #1a7d32;
            width: 1.3cm;
            display: inline-block;
        }

        .matricule-badge {
            background: #1a7d32;
            color: #ffffff;
            padding: 1px 4px;
            font-size: 8px;
            font-weight: bold;
            border-radius: 2px;
        }

        /* Bas de page */
        .footer {
            position: absolute;
            bottom: 0;
            width: 100%;
            height: 0.5cm;
            background: #f4f4f4;
            color: #1a7d32;
            font-size: 7px;
            text-align: center;
            line-height: 0.5cm;
            font-weight: bold;
            text-transform: uppercase;
            border-top: 0.5pt solid #ccc;
        }
    </style>
</head>
<body>
    <div class="badge-card">
        <div class="header">
            <div class="logo-container">
                @if($logo)
                    <img src="{{ $logo }}" alt="Logo">
                @endif
            </div>
            <div class="header-text">Carte Professionnelle</div>
        </div>

        <div class="photo-area">
            @if($photo)
                <img src="{{ $photo }}" alt="Agent">
            @else
                <div style="text-align: center; margin-top: 45%; font-size: 6px; color: #999;">PHOTO</div>
            @endif
        </div>

        <div class="details">
            <div class="nom-agent">{{ $agent->nom_complet }}</div>
            <div class="fonction-agent">{{ $agent->fonction }}</div>
            
            <div class="info-row" style="margin-top: 5px;">
                <span class="label">Matricule:</span>
                <span class="matricule-badge">{{ $agent->matricule }}</span>
            </div>
            
            <div class="info-row">
                <span class="label">Bureau:</span>
                <span style="font-weight: bold; color: #333;">{{ $agent->salle->nom ?? 'N/A' }}</span>
            </div>
            
            <div class="info-row">
                <span class="label">Tél:</span>
                <span>{{ $agent->telephone }}</span>
            </div>

            <div class="info-row">
                <span class="label">Email:</span>
                <span style="font-size: 7px; color: #555;">{{ Str::limit($agent->email ?? 'N/A', 25) }}</span>
            </div>
        </div>

        <div class="footer">Faîtière des Caisses Populaires du Burkina</div>
    </div>
</body>
</html>