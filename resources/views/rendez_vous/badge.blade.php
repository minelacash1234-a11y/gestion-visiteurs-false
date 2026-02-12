<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Badge Visiteur - {{ $rdv->visiteur->nom }}</title>
    <style>
        @page { size: 85mm 55mm; margin: 0; }
        body { 
            font-family: 'Helvetica', 'Arial', sans-serif; 
            margin: 0; 
            padding: 0; 
            background: #fff; 
            -webkit-print-color-adjust: exact;
        }
        
        /* Conteneur principal format CB */
        .badge-container { 
            width: 85mm; 
            height: 55mm; 
            padding: 4mm; 
            box-sizing: border-box; 
            position: relative; 
            overflow: hidden;
            border: 1px solid #ddd;
        }
        
        /* Header */
        .header { 
            border-bottom: 2px solid #1a5c96; 
            padding-bottom: 4px; 
            height: 10mm;
            margin-bottom: 8px;
        }
        .logo { float: left; width: 8mm; height: 8mm; }
        .company-name { 
            float: left;
            font-size: 11px; 
            font-weight: bold; 
            color: #1a5c96; 
            margin-left: 5px;
            line-height: 8mm;
            text-transform: uppercase; 
        }
        .id-badge {
            float: right;
            font-size: 10px;
            background: #1a5c96;
            color: white;
            padding: 2px 6px;
            border-radius: 3px;
            margin-top: 2mm;
        }
        
        .content { clear: both; }
        
        /* Zone Photo */
        .photo-area { 
            float: left; 
            width: 22mm; 
            height: 28mm; 
            border: 1px solid #ccc; 
            background: #f0f0f0; 
            text-align: center;
        }
        .photo-area img { width: 100%; height: 100%; object-fit: cover; }
        .no-photo { 
            font-size: 7px; 
            color: #999; 
            display: block;
            margin-top: 10mm;
            line-height: 1.2;
        }
        
        /* Zone Infos */
        .info-area { margin-left: 25mm; }
        .visitor-name { 
            font-size: 14px; 
            font-weight: bold; 
            color: #000; 
            margin: 0; 
            text-transform: uppercase;
            white-space: nowrap;
            overflow: hidden;
        }
        .visitor-type { 
            font-size: 9px; 
            color: #1a5c96; 
            font-weight: bold;
            margin-bottom: 5px; 
        }
        
        .label { font-size: 7px; color: #777; margin-top: 4px; text-transform: uppercase; font-weight: bold; }
        .value { font-size: 10px; font-weight: 600; color: #333; line-height: 1.2; }
        
        /* QR Code positionné à droite */
        .qr-code {
            position: absolute;
            bottom: 8mm;
            right: 4mm;
            width: 12mm;
            height: 12mm;
        }

        /* Footer */
        .footer { 
            position: absolute; 
            bottom: 0; 
            left: 0; 
            right: 0; 
            background: #1a5c96;
            color: white;
            padding: 1mm 4mm;
            height: 4mm;
        }
        .date { float: left; font-size: 8px; }
        .security-code { float: right; font-size: 8px; font-weight: bold; }
        
        .no-print { 
            background: #444; 
            padding: 10px; 
            text-align: center; 
            position: relative;
            z-index: 100;
        }
        
        @media print {
            .no-print { display: none !important; }
            .badge-container { border: none; }
        }
    </style>
</head>
<body>

    <div class="no-print">
        <button onclick="window.print()" style="padding: 10px 25px; cursor: pointer; background: #28a745; color: white; border: none; border-radius: 5px; font-weight: bold;">🖨 IMPRIMER LE BADGE</button>
        <button onclick="window.close()" style="padding: 10px 25px; cursor: pointer; background: #dc3545; color: white; border: none; border-radius: 5px; margin-left: 10px;">FERMER</button>
    </div>

    <div class="badge-container">
        <div class="header">
            <img src="{{ public_path('img/logo.png') }}" class="logo" alt="Logo">
            <div class="company-name">FCPB SÉCURITÉ</div>
            <div class="id-badge">#{{ $rdv->id }}</div>
        </div>

        <div class="content">
            <div class="photo-area">
                @if($rdv->visiteur && $rdv->visiteur->photo)
                    {{-- Note: Utilisez public_path pour DomPDF --}}
                    <img src="{{ public_path('storage/' . $rdv->visiteur->photo) }}" alt="Photo">
                @else
                    <span class="no-photo">PHOTO<br>OBLIGATOIRE</span>
                @endif
            </div>
            
            <div class="info-area">
                <p class="visitor-name">{{ $rdv->visiteur->nom }}</p>
                <p class="visitor-name" style="font-size: 12px; font-weight: normal;">{{ $rdv->visiteur->prenom }}</p>
                <p class="visitor-type">{{ $rdv->visiteur->organisation ?? 'VISITEUR EXTERNE' }}</p>
                
                <div class="label">HÔTE</div>
                <div class="value">
                    {{ is_object($rdv->agent) ? $rdv->agent->nom_complet : ($rdv->nom_hote ?? 'DIRECTION') }}
                </div>
                
                <div class="label">MOTIF</div>
                <div class="value">{{ Str::limit($rdv->objet, 25) }}</div>
            </div>
        </div>

        {{-- QR Code pour scan à l'entrée/sortie --}}
        <div class="qr-code">
            <img src="https://api.qrserver.com/v1/create-qr-code/?size=150x150&data={{ $rdv->code_rdv ?? $rdv->id }}" style="width: 100%;">
        </div>

        <div class="footer">
            <div class="date">ÉMIS LE: {{ now()->format('d/m/Y H:i') }}</div>
            <div class="security-code">FCPB-{{ date('Y') }}</div>
        </div>
    </div>

    <script>
        window.onload = function() {
            // Optionnel : décommentez pour lancer l'impression automatique
            // setTimeout(function() { window.print(); }, 1000);
        };
    </script>
</body>
</html>