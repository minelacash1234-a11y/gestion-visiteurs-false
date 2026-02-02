<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Badge Visiteur - {{ $rdv->visiteur->nom }}</title>
    <style>
        @page { size: 85mm 55mm; margin: 0; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; margin: 0; padding: 0; background: #fff; }
        
        /* Conteneur principal */
        .badge-container { width: 85mm; height: 55mm; padding: 3mm; box-sizing: border-box; border: 1px solid #eee; position: relative; overflow: hidden; }
        
        /* Header avec Flexbox corrigé pour DomPDF */
        .header { border-bottom: 2px solid #1a5c96; padding-bottom: 5px; margin-bottom: 5px; height: 12mm; }
        .logo { float: left; width: 10mm; height: 10mm; margin-right: 3mm; }
        .company-name { font-size: 13px; font-weight: bold; color: #1a5c96; text-transform: uppercase; line-height: 10mm; }
        
        .content { margin-top: 5px; clear: both; }
        
        /* Zone Photo */
        .photo-area { float: left; width: 22mm; height: 28mm; border: 1px solid #ccc; background: #f9f9f9; text-align: center; overflow: hidden; }
        .photo-area img { width: 100%; height: 100%; object-fit: cover; }
        .no-photo { font-size: 8px; color: #ccc; padding-top: 10mm; display: block; }
        
        /* Zone Infos */
        .info-area { margin-left: 26mm; }
        .visitor-name { font-size: 15px; font-weight: bold; color: #000; margin: 0; text-transform: uppercase; }
        .visitor-type { font-size: 10px; color: #666; font-style: italic; margin-bottom: 3px; }
        
        .label { font-size: 8px; color: #888; margin-top: 2px; text-transform: uppercase; }
        .value { font-size: 11px; font-weight: 600; color: #333; margin-bottom: 2px; }
        
        /* Footer */
        .footer { position: absolute; bottom: 2mm; left: 3mm; right: 3mm; border-top: 1px solid #eee; padding-top: 2px; }
        .date { float: left; font-size: 9px; color: #555; }
        .status { float: right; font-size: 10px; font-weight: bold; color: #1a5c96; }
        
        @media print {
            .no-print { display: none !important; }
            body { -webkit-print-color-adjust: exact; }
        }
    </style>
</head>
<body>

    <div class="no-print" style="background: #333; padding: 10px; text-align: center;">
        <button onclick="window.print()" style="padding: 8px 20px; cursor: pointer; background: #28a745; color: white; border: none; border-radius: 4px; font-weight: bold;">🖨 IMPRIMER MAINTENANT</button>
        <button onclick="window.close()" style="padding: 8px 20px; cursor: pointer; background: #6c757d; color: white; border: none; border-radius: 4px; margin-left: 10px;">Fermer</button>
    </div>

    <div class="badge-container">
        <div class="header">
            <img src="{{ asset('img/logo.png') }}" class="logo" alt="Logo">
            <div class="company-name">FCPB - GESTION VISITEURS</div>
        </div>

        <div class="content">
            <div class="photo-area">
                @if($rdv->visiteur && $rdv->visiteur->photo)
                    <img src="{{ asset('storage/' . $rdv->visiteur->photo) }}" alt="Photo">
                @else
                    <span class="no-photo">PAS DE<br>PHOTO</span>
                @endif
            </div>
            
            <div class="info-area">
                <p class="visitor-name">{{ $rdv->visiteur->nom }} {{ $rdv->visiteur->prenom }}</p>
                <p class="visitor-type">{{ $rdv->visiteur->organisation ?? 'VISITEUR INDIVIDUEL' }}</p>
                
                <div class="label">HÔTE À RENCONTRER</div>
                {{-- CORRECTION : On vérifie si hote est un objet ou du texte --}}
                <div class="value">
                    {{ is_object($rdv->hote) ? $rdv->hote->name : ($rdv->hote ?? 'Direction') }}
                </div>
                
                <div class="label">OBJET DE LA VISITE</div>
                <div class="value">{{ Str::limit($rdv->objet, 30) }}</div>
            </div>
        </div>

        <div class="footer">
            <div class="date">Arrivée: {{ now()->format('d/m/Y H:i') }}</div>
            <div class="status">N° RDV: {{ $rdv->id }}</div>
        </div>
    </div>

    <script>
        // Lance l'impression après un court délai pour laisser le temps aux images de charger
        window.onload = function() {
            setTimeout(function() {
                window.print();
            }, 500);
        };
    </script>
</body>
</html>