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
            border: 0.2pt solid #1a7d32; /* Légèrement accentué pour la découpe */
            box-sizing: border-box;
        }

        /* En-tête institutionnel */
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
            width: 85%;
            height: 85%;
            margin-top: 7.5%;
            object-fit: contain;
        }

        .header-text {
            padding-left: 1.3cm;
            line-height: 1.1cm;
            color: white;
            font-size: 9.5px; 
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.8px;
        }

        /* Photo de l'agent (Respect du ratio identité) */
        .photo-area {
            position: absolute;
            top: 1.3cm;
            left: 0.3cm;
            width: 2.3cm;
            height: 2.9cm;
            border: 0.8pt solid #1a7d32;
            background: #f8f9fa;
            overflow: hidden;
        }

        .photo-area img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        /* Bloc Détails */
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
            margin-bottom: 2px;
            text-transform: uppercase;
            white-space: nowrap;
        }

        .fonction-agent {
            font-size: 8px;
            color: #444;
            font-weight: bold;
            margin-bottom: 5px;
            border-bottom: 1.2pt solid #ffcc00; /* Jaune institutionnel */
            padding-bottom: 2px;
            text-transform: uppercase;
        }

        .info-row {
            font-size: 7.5px;
            margin-bottom: 2.5px;
            line-height: 1.1;
        }

        .label {
            font-weight: bold;
            color: #1a7d32;
            width: 1.3cm;
            display: inline-block;
        }

        .value {
            color: #333;
            font-weight: 500;
        }

        .matricule-badge {
            background: #1a7d32;
            color: #ffffff;
            padding: 1px 4px;
            font-size: 7px;
            font-weight: bold;
            border-radius: 2px;
            display: inline-block;
        }

        /* Pied de page institutionnel */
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
            border-top: 0.5pt solid #ddd;
        }

        /* Filigrane décoratif */
        .decoration {
            position: absolute;
            bottom: 0.4cm;
            right: -0.4cm;
            width: 2.2cm;
            height: 2.2cm;
            background: rgba(26, 125, 50, 0.04);
            border-radius: 50%;
            z-index: -1;
        }
    </style>
</head>
<body>
    <div class="badge-card">
        {{-- En-tête --}}
        <div class="header">
            <div class="logo-container">
                @if($logo)
                    <img src="{{ $logo }}" alt="Logo FCPB">
                @endif
            </div>
            <div class="header-text">Carte Professionnelle</div>
        </div>

        {{-- Photo --}}
        <div class="photo-area">
            @if($photo)
                <img src="{{ $photo }}" alt="Photo Agent">
            @else
                <div style="text-align: center; padding-top: 1.1cm; font-size: 6px; color: #bbb; line-height: 1.2;">
                    PHOTO<br>OBLIGATOIRE
                </div>
            @endif
        </div>

        <div class="decoration"></div>

        {{-- Corps --}}
        <div class="details">
            <div class="nom-agent">{{ Str::upper($agent->nom_complet) }}</div>
            <div class="fonction-agent">{{ $agent->fonction }}</div>
            
            <div class="info-row" style="margin-top: 6px;">
                <span class="label">Matricule:</span>
                <span class="matricule-badge">{{ $agent->matricule ?? '2026-PROV' }}</span>
            </div>
            
            <div class="info-row">
                <span class="label">Service:</span>
                <span class="value">{{ $agent->service->nom ?? 'Siège Social' }}</span>
            </div>

            <div class="info-row">
                <span class="label">Bureau:</span>
                <span class="value">Étage {{ $agent->service->etage ?? '0' }} - {{ $agent->salle->nom ?? 'N/A' }}</span>
            </div>
            
            <div class="info-row">
                <span class="label">Contact:</span>
                <span class="value">{{ $agent->telephone }}</span>
            </div>

            <div class="info-row">
                <span class="label">Email:</span>
                <span class="value" style="font-size: 6px;">{{ Str::lower(Str::limit($agent->email ?? 'contact@fcpb.bf', 35)) }}</span>
            </div>
        </div>

        {{-- Bas de page --}}
        <div class="footer">Faîtière des Caisses Populaires du Burkina</div>
    </div>
</body>
</html>