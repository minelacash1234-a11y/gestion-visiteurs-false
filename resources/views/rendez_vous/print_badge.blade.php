<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Badge Visiteur - {{ $rdv->visiteur->nom }}</title>
    {{-- Import d'une police plus moderne et des icônes --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        /* Styles pour l'impression */
        @media print { 
            .no-print { display: none !important; } 
            body { background: white !important; padding-top: 0 !important; }
            .badge-card { box-shadow: none !important; border: 1px solid #ccc !important; }
        }

        body { 
            font-family: 'Inter', system-ui, -apple-system, sans-serif; 
            background: #f4f7f6; 
            display: flex; 
            flex-direction: column;
            align-items: center; 
            padding-top: 50px; 
        }

        .badge-card { 
            width: 350px; 
            background: white; 
            border-radius: 15px; 
            box-shadow: 0 10px 30px rgba(0,0,0,0.1); 
            overflow: hidden; 
            border: 1px solid #eee; 
        }

        .header { background: #0d6efd; color: white; text-align: center; padding: 20px; }
        .header h2 { margin: 0; font-size: 18px; letter-spacing: 2px; font-weight: 800; }
        
        .content { padding: 20px; text-align: center; }
        
        .photo-container {
            width: 110px;
            height: 110px;
            margin: 0 auto 15px;
            border-radius: 50%;
            border: 3px solid #0d6efd;
            padding: 3px;
            background: white;
        }

        .photo { 
            width: 100%; 
            height: 100%; 
            border-radius: 50%; 
            object-fit: cover; 
            background: #e9ecef;
        }

        .name { font-size: 22px; font-weight: bold; color: #333; margin-bottom: 2px; text-transform: uppercase; }
        .org { color: #666; font-size: 13px; margin-bottom: 15px; font-weight: 500; }

        .qr-area { 
            background: #fff;
            padding: 10px;
            display: inline-block;
            border: 1px solid #eee;
            border-radius: 10px;
            margin-bottom: 15px;
        }

        .info-grid { 
            display: grid; 
            grid-template-columns: 1fr 1fr; 
            gap: 10px; 
            text-align: left; 
            background: #f8f9fa; 
            padding: 15px; 
            border-radius: 10px; 
        }

        .info-item label { font-size: 9px; color: #888; text-transform: uppercase; display: block; font-weight: 700; margin-bottom: 2px; }
        .info-item span { font-size: 12px; font-weight: 600; color: #333; }

        .footer { background: #212529; color: white; font-size: 10px; padding: 12px; text-align: center; line-height: 1.4; }
        
        .btn-print { 
            position: fixed; 
            top: 20px; 
            right: 20px; 
            padding: 12px 25px; 
            background: #198754; 
            color: white; 
            border: none; 
            border-radius: 30px; 
            cursor: pointer; 
            font-weight: bold;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
            transition: transform 0.2s;
        }
        .btn-print:hover { transform: scale(1.05); }
    </style>
</head>
<body>

    <button class="btn-print no-print" onclick="window.print()">
        <i class="bi bi-printer-fill"></i> Imprimer le Badge
    </button>

    <div class="badge-card">
        <div class="header">
            <h2>VISITEUR</h2>
            <div style="font-size: 10px; opacity: 0.9; font-weight: 600;">SÉCURITÉ ACCÈS</div>
        </div>
        
        <div class="content">
            <div class="photo-container">
                @if($rdv->visiteur->photo)
                    <img src="{{ asset('storage/'.$rdv->visiteur->photo) }}" class="photo">
                @else
                    <div class="photo" style="display:flex; align-items:center; justify-content:center;">
                        <i class="bi bi-person-fill" style="font-size: 60px; color: #ced4da;"></i>
                    </div>
                @endif
            </div>

            <div class="name">{{ $rdv->visiteur->nom }} {{ $rdv->visiteur->prenom }}</div>
            <div class="org">{{ $rdv->visiteur->entreprise ?? 'VISITEUR EXTERNE' }}</div>

            {{-- Affichage du QR Code généré via le chemin stocké --}}
            <div class="qr-area">
                @if($rdv->qr_code_path)
                    <img src="{{ asset('storage/'.$rdv->qr_code_path) }}" width="100" height="100">
                @else
                    {{-- Fallback si le fichier n'est pas encore généré --}}
                    {!! QrCode::size(100)->generate($rdv->id) !!}
                @endif
            </div>

            <div class="info-grid">
                <div class="info-item">
                    <label>Hôte</label>
                    <span>{{ $rdv->nom_hote }}</span>
                </div>
                <div class="info-item">
                    <label>Bureau</label>
                    <span>{{ $rdv->salle_bureau ?? 'Standard' }}</span>
                </div>
                <div class="info-item">
                    <label>Date</label>
                    <span>{{ \Carbon\Carbon::parse($rdv->date_prevue)->format('d/m/Y') }}</span>
                </div>
                <div class="info-item">
                    <label>Badge N°</label>
                    <span class="text-primary">{{ $rdv->badge_numero }}</span>
                </div>
            </div>
        </div>

        <div class="footer">
            Prière de porter ce badge de façon visible. <br>
            À rendre à la réception lors de votre sortie.
        </div>
    </div>

</body>
</html>