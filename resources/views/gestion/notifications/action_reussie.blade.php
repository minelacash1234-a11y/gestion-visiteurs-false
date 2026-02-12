<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Action Terminée - FCPB</title>
    <style>
        /* Style moderne et épuré pour mobile et desktop */
        body { 
            font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; 
            background-color: #f4f7f9; 
            display: flex; 
            justify-content: center; 
            align-items: center; 
            height: 100vh; 
            margin: 0; 
        }
        .container { 
            background: white; 
            padding: 40px 20px; 
            border-radius: 16px; 
            box-shadow: 0 10px 25px rgba(0,0,0,0.05); 
            text-align: center; 
            max-width: 400px; 
            width: 90%; 
        }
        
        /* Couleurs dynamiques selon le statut */
        .icon-box {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 40px;
            margin: 0 auto 20px auto;
        }
        
        /* États */
        .status-confirme { background-color: #e8f5e9; color: #198754; }
        .status-refuse { background-color: #fee2e2; color: #dc2626; }
        .status-reprogramme { background-color: #fef3c7; color: #d97706; }

        h2 { 
            color: #212529; 
            margin: 0 0 10px 0; 
            font-size: 22px;
        }
        p { 
            color: #6c757d; 
            line-height: 1.6; 
            margin-bottom: 25px; 
            font-size: 15px;
        }
        .info-rdv {
            background-color: #f8fafc;
            border-radius: 8px;
            padding: 12px;
            margin-bottom: 25px;
            font-size: 14px;
            color: #475569;
            border: 1px dashed #cbd5e1;
        }
        .footer-logo { 
            font-weight: bold; 
            color: #004a99; 
            letter-spacing: 2px; 
            font-size: 12px;
            text-transform: uppercase;
            border-top: 1px solid #eee;
            padding-top: 20px;
        }
        .btn-close {
            display: inline-block;
            text-decoration: none;
            background-color: #004a99;
            color: white;
            padding: 12px 25px;
            border-radius: 8px;
            font-weight: 500;
            font-size: 14px;
            margin-bottom: 20px;
            transition: background 0.2s;
        }
        .btn-close:hover {
            background-color: #003366;
        }
    </style>
</head>
<body>
    <div class="container">
        @php
            // Logique pour adapter l'affichage au statut reçu du contrôleur
            $class = 'status-confirme';
            $symbol = '✓';
            if($statut == 'refuse') { $class = 'status-refuse'; $symbol = '✕'; }
            if($statut == 'reprogramme') { $class = 'status-reprogramme'; $symbol = '⏳'; }
        @endphp

        <div class="icon-box {{ $class }}">
            {{ $symbol }}
        </div>

        <h2>Opération réussie !</h2>
        
        <p>
            Votre décision a été enregistrée avec succès. <br>
            <strong>Le visiteur a été automatiquement notifié par email.</strong>
        </p>

        @if(isset($rdv))
        <div class="info-rdv">
            <strong>Visiteur :</strong> {{ $rdv->visiteur->nom ?? 'N/A' }} <br>
            <strong>Objet :</strong> {{ $rdv->objet }}
        </div>
        @endif
        
        @if(auth()->check())
            <a href="{{ route('tableau_de_bord.index') }}" class="btn-close">Retour au tableau de bord</a>
        @else
            <p style="font-size: 12px;">Vous pouvez maintenant fermer cette fenêtre.</p>
        @endif

        <div class="footer-logo">FCPB - Système de Sécurité</div>
    </div>
</body>
</html>