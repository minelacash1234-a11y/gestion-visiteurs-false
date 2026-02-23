<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Action Terminée - FCPB</title>
    <style>
        body { 
            font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; 
            background-color: #f0f4f8; 
            display: flex; 
            justify-content: center; 
            align-items: center; 
            min-height: 100vh; 
            margin: 0; 
        }
        .container { 
            background: white; 
            padding: 40px 30px; 
            border-radius: 20px; 
            box-shadow: 0 15px 35px rgba(0,0,0,0.1); 
            text-align: center; 
            max-width: 450px; 
            width: 90%; 
            border-top: 6px solid #004a99; /* Couleur Bleu FCPB */
        }
        
        .logo-fcpb {
            max-width: 120px;
            height: auto;
            margin-bottom: 25px;
        }

        .icon-box {
            width: 70px;
            height: 70px;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 32px;
            margin: 0 auto 20px auto;
        }
        
        /* États dynamiques */
        .status-accepte { background-color: #d1fae5; color: #065f46; }
        .status-refuse { background-color: #fee2e2; color: #991b1b; }
        .status-reprogramme { background-color: #fef3c7; color: #92400e; }
        .status-alerte { background-color: #fef2f2; color: #dc2626; border: 2px solid #dc2626; }

        h2 { 
            color: #1e293b; 
            margin: 0 0 10px 0; 
            font-size: 24px;
        }
        p { 
            color: #64748b; 
            line-height: 1.6; 
            margin-bottom: 25px; 
            font-size: 16px;
        }
        
        .card-details {
            background-color: #f8fafc;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 30px;
            text-align: left;
            border: 1px solid #e2e8f0;
        }
        .detail-item {
            margin-bottom: 8px;
            font-size: 14px;
            display: flex;
            justify-content: space-between;
        }
        .detail-label { font-weight: 600; color: #475569; }
        .detail-value { color: #1e293b; text-align: right; margin-left: 10px; }

        .btn-home {
            display: inline-block;
            text-decoration: none;
            background-color: #004a99;
            color: white !important;
            padding: 14px 30px;
            border-radius: 10px;
            font-weight: 600;
            transition: all 0.3s ease;
            width: 100%;
            box-sizing: border-box;
        }
        .btn-home:hover {
            background-color: #003366;
            transform: translateY(-2px);
        }

        .footer-fcpb { 
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #f1f5f9;
            font-size: 11px;
            color: #94a3b8;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
    </style>
</head>
<body>
    <div class="container">
        @if(isset($message) && method_exists($message, 'embed'))
            <img src="{{ $message->embed(public_path('img/logo-fcpb.png')) }}" alt="Logo FCPB" class="logo-fcpb">
        @else
            <img src="{{ asset('img/logo-fcpb.png') }}" alt="Logo FCPB" class="logo-fcpb">
        @endif

        @php
            $statusClass = 'status-accepte';
            $icon = '✓';
            $msg = 'Action enregistrée';

            if(isset($statut)) {
                if($statut == 'refuse') { $statusClass = 'status-refuse'; $icon = '✕'; $msg = 'Visite Refusée'; }
                elseif($statut == 'reprogramme') { $statusClass = 'status-reprogramme'; $icon = '⏳'; $msg = 'Reprogrammation validée'; }
                else { $msg = 'Visite Acceptée'; }
            } elseif(isset($nature)) { 
                $statusClass = 'status-alerte'; $icon = '⚠️'; $msg = 'Alerte Diffusée';
            }
        @endphp

        <div class="icon-box {{ $statusClass }}">
            {{ $icon }}
        </div>

        <h2>{{ $msg }}</h2>
        
        <p>
            L'opération a été traitée avec succès par le système de gestion de la FCPB.
        </p>

        <div class="card-details">
            @if(isset($rdv))
                <div class="detail-item">
                    <span class="detail-label">Visiteur :</span>
                    <span class="detail-value">{{ $rdv->visiteur->nom_complet ?? 'N/A' }}</span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Objet :</span>
                    <span class="detail-value">{{ $rdv->objet }}</span>
                </div>
            @elseif(isset($sujet))
                <div class="detail-item">
                    <span class="detail-label">Alerte :</span>
                    <span class="detail-value">{{ $sujet }}</span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Nature :</span>
                    <span class="detail-value">{{ $nature ?? 'Générale' }}</span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Zone :</span>
                    <span class="detail-value">{{ $zone ?? 'Bâtiment' }}</span>
                </div>
            @endif
            <div class="detail-item">
                <span class="detail-label">Date :</span>
                <span class="detail-value">{{ date('d/m/Y à H:i') }}</span>
            </div>
        </div>
        
        @if(auth()->check())
            <a href="{{ route('tableau_de_bord.index') }}" class="btn-home">Retour au Tableau de Bord</a>
        @else
            <p style="font-size: 13px; color: #94a3b8;">
                Le système a généré cette notification automatique.<br>
                Vous pouvez maintenant fermer cette fenêtre.
            </p>
        @endif

        <div class="footer-fcpb">
            Faîtière des Caisses Populaires du Burkina<br>
            Direction de la Sécurité
        </div>
    </div>
</body>
</html>