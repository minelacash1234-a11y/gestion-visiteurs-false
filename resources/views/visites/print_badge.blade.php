<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Impression Badge - {{ $visite->code_visite }}</title>
    <style>
        /* CONFIGURATION DE LA PAGE D'IMPRESSION */
        @page {
            size: portrait;
            margin: 0;
        }

        body {
            margin: 0;
            padding: 0;
            background: #ffffff;
            font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }

        /* CONTENEUR PRINCIPAL DU BADGE (FORMAT CR80 : 54mm x 86mm) */
        .badge-card {
            width: 54mm;
            height: 86mm;
            margin: 10mm auto; /* Centrage à l'écran, sera ignoré à l'imprimante si nécessaire */
            border: 1px solid #248a3d;
            border-radius: 12px;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            background: #fff;
            position: relative;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }

        /* HEADER AVEC LOGO */
        .badge-header {
            background-color: #248a3d !important;
            height: 18mm;
            color: white;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            position: relative;
        }

        .cordon-hole {
            width: 8mm;
            height: 2.5mm;
            background: rgba(255, 255, 255, 0.4);
            border-radius: 5px;
            position: absolute;
            top: 1.5mm;
        }

        .logo-img {
            width: 25px;
            height: auto;
            margin-top: 3mm;
        }

        .brand-name {
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 1px;
            margin-top: 1mm;
        }

        /* CORPS DU BADGE */
        .badge-body {
            flex: 1;
            padding: 4mm;
            text-align: center;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .pass-title {
            color: #248a3d;
            font-size: 13px;
            font-weight: 900;
            text-transform: uppercase;
            border-bottom: 2px solid #248a3d;
            padding-bottom: 1mm;
            margin-bottom: 3mm;
            width: 80%;
        }

        .visitor-photo-box {
            width: 24mm;
            height: 24mm;
            border-radius: 8px;
            border: 2px solid #248a3d;
            overflow: hidden;
            margin-bottom: 2mm;
            background: #f8f9fa;
        }

        .visitor-photo-box img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .visitor-name {
            font-size: 13px;
            font-weight: 800;
            color: #000;
            line-height: 1.2;
            margin: 1mm 0;
        }

        .visitor-firstname {
            font-size: 10px;
            color: #555;
            margin-bottom: 3mm;
        }

        /* BOX D'INFORMATION DESTINATION */
        .info-table {
            width: 100%;
            background: #f1f8f3;
            border-radius: 6px;
            padding: 2mm;
            font-size: 9px;
            text-align: left;
            border: 1px solid #d4e5d9;
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 1mm;
        }

        .info-label {
            font-weight: 600;
            color: #666;
            text-transform: uppercase;
            font-size: 8px;
        }

        .info-value {
            font-weight: 700;
            color: #248a3d;
        }

        /* FOOTER AVEC QR CODE (DÉCOLLÉ DU BORD) */
        .badge-footer {
            height: 16mm;
            background: #f8f9fa !important;
            border-top: 1px solid #eee;
            padding: 2mm 4mm; /* Sécurité pour décollage du bord */
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .footer-details {
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .badge-id {
            font-size: 9px;
            font-weight: 800;
            color: #333;
        }

        .print-date {
            font-size: 7.5px;
            color: #888;
        }

        .qr-box {
            background: white;
            padding: 1mm;
            border-radius: 4px;
            border: 1px solid #ddd;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .qr-box img {
            width: 32px;
            height: 32px;
        }

        /* BOUTON D'IMPRESSION (MASQUÉ À L'IMPRESSION) */
        .print-btn-container {
            position: fixed;
            bottom: 20px;
            left: 50%;
            transform: translateX(-50%);
            display: block;
        }

        .btn-print {
            background: #248a3d;
            color: white;
            border: none;
            padding: 12px 25px;
            border-radius: 30px;
            cursor: pointer;
            font-weight: bold;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
        }

        @media print {
            .print-btn-container {
                display: none !important;
            }
            .badge-card {
                margin: 0;
                box-shadow: none;
                border: 1px solid #eee; /* Bordure légère pour la découpe */
            }
        }
    </style>
</head>
<body>

    <div class="badge-card">
        {{-- Header --}}
        <div class="badge-header">
            <div class="cordon-hole"></div>
            <img src="{{ asset('img/logo-fcpb.png') }}" class="logo-img" alt="Logo">
            <div class="brand-name">FCPB</div>
        </div>

        {{-- Body --}}
        <div class="badge-body">
            <div class="pass-title">Pass Visiteur</div>

            <div class="visitor-photo-box">
                @if(isset($photoBase64))
                    <img src="{{ $photoBase64 }}" alt="Visiteur">
                @else
                    <img src="{{ asset('img/default-avatar.png') }}" alt="Visiteur">
                @endif
            </div>

            <div class="visitor-name">{{ strtoupper($visite->visiteur->nom) }}</div>
            <div class="visitor-firstname">{{ $visite->visiteur->prenom }}</div>

            <div class="info-table">
                <div class="info-row">
                    <span class="info-label">Hôte:</span>
                    <span class="info-value">{{ $visite->agent->nom_complet ?? 'N/A' }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Bureau:</span>
                    <span class="info-value">{{ $visite->salle->nom ?? 'N/A' }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Étage:</span>
                    <span class="info-value">{{ isset($visite->salle) ? ($visite->salle->etage == 0 ? 'RDC' : $visite->salle->etage) : 'N/A' }}</span>
                </div>
            </div>
        </div>

        {{-- Footer --}}
        <div class="badge-footer">
            <div class="footer-details">
                <span class="badge-id">BADGE N° {{ $visite->numero_badge }}</span>
                <span class="print-date">{{ date('d/m/Y H:i') }}</span>
            </div>
            <div class="qr-box">
                @if(isset($qrCodeBase64))
                    <img src="data:image/svg+xml;base64,{{ $qrCodeBase64 }}" alt="QR">
                @endif
            </div>
        </div>
    </div>

    {{-- Interface de contrôle --}}
    <div class="print-btn-container">
        <button onclick="window.print()" class="btn-print">
            Lancer l'impression
        </button>
        <button onclick="window.history.back()" style="background:#666;" class="btn-print">
            Annuler
        </button>
    </div>

    <script>
        // Lancement automatique de l'impression après chargement
        window.onload = function() {
            // Optionnel : décommenter si vous voulez que la boîte d'impression s'ouvre seule
            // window.print();
        };
    </script>
</body>
</html>