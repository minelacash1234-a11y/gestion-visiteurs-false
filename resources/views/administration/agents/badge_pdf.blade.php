<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <style>
        /* Format CR80 strict (86mm x 54mm) pour dompdf */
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
        }

        .badge-card {
            width: 8.6cm;
            height: 5.4cm;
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
            left: 0.2cm;
            width: 0.9cm;
            height: 0.9cm;
            background: #fff;
            border-radius: 2px;
            text-align: center;
        }

        .logo-container img {
            width: 90%;
            height: 90%;
            margin-top: 5%;
            object-fit: contain;
        }

        .header-text {
            padding-left: 1.3cm;
            line-height: 1.1cm;
            color: white;
            font-size: 10px; /* Réduit légèrement pour éviter le débordement */
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        /* Photo de l'agent */
        .photo-area {
            position: absolute;
            top: 1.3cm;
            left: 0.3cm;
            width: 2.3cm;
            height: 2.9cm;
            border: 0.5pt solid #1a7d32;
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
            left: 2.8cm;
            right: 0.2cm;
        }

        .nom-agent {
            font-size: 10px;
            font-weight: bold;
            color: #1a7d32;
            margin-bottom: 1px;
            text-transform: uppercase;
            display: block;
        }

        .fonction-agent {
            font-size: 8px;
            color: #333;
            font-weight: bold;
            margin-bottom: 4px;
            border-bottom: 1pt solid #ffcc00;
            padding-bottom: 2px;
            text-transform: capitalize;
        }

        .info-row {
            font-size: 7.5px;
            margin-bottom: 2px;
            line-height: 1.2;
        }

        .label {
            font-weight: bold;
            color: #1a7d32;
            width: 1.2cm;
            display: inline-block;
        }

        .matricule-badge {
            background: #1a7d32;
            color: #ffffff;
            padding: 1px 3px;
            font-size: 7.5px;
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
            font-size: 6.5px;
            text-align: center;
            line-height: 0.5cm;
            font-weight: bold;
            text-transform: uppercase;
            border-top: 0.5pt solid #ccc;
        }

        /* Élément décoratif */
        .decoration {
            position: absolute;
            bottom: 0.5cm;
            right: -0.5cm;
            width: 2cm;
            height: 2cm;
            background: rgba(26, 125, 50, 0.05);
            border-radius: 50%;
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
                <div style="text-align: center; padding-top: 1.2cm; font-size: 7px; color: #999;">PAS DE<br>PHOTO</div>
            @endif
        </div>

        <div class="decoration"></div>

        <div class="details">
            <div class="nom-agent">{{ $agent->nom_complet }}</div>
            <div class="fonction-agent">{{ $agent->fonction }}</div>
            
            <div class="info-row" style="margin-top: 4px;">
                <span class="label">Matricule:</span>
                <span class="matricule-badge">{{ $agent->matricule }}</span>
            </div>
            
            <div class="info-row">
                <span class="label">Bureau:</span>
                <span style="font-weight: bold; color: #333;">{{ $agent->salle->nom ?? 'N/A' }}</span>
            </div>
            
            <div class="info-row">
                <span class="label">Tél:</span>
                <span style="color: #333;">{{ $agent->telephone }}</span>
            </div>

            <div class="info-row">
                <span class="label">Email:</span>
                <span style="font-size: 6.5px; color: #555;">{{ Str::limit($agent->email ?? 'N/A', 28) }}</span>
            </div>
        </div>

        <div class="footer">Faîtière des Caisses Populaires du Burkina</div>
    </div>
</body>
</html>