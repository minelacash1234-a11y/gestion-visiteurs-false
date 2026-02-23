<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notification FCPB</title>
    <style>
        body { font-family: 'Segoe UI', Helvetica, Arial, sans-serif; background-color: #f4f7f9; color: #333333; margin: 0; padding: 0; }
        .wrapper { width: 100%; table-layout: fixed; background-color: #f4f7f9; padding-bottom: 40px; }
        .main { background-color: #ffffff; max-width: 600px; margin: 20px auto; border-spacing: 0; border-radius: 12px; border: 1px solid #e1e8ed; overflow: hidden; }
        
        .header { background-color: #2d8a42; padding: 25px; text-align: center; color: #ffffff; }
        .header-alert { background-color: #dc3545 !important; }
        .logo-fcpb { max-width: 130px; height: auto; margin-bottom: 10px; }
        .header h2 { margin: 0; font-size: 18px; font-weight: bold; letter-spacing: 1px; text-transform: uppercase; }
        
        .content { padding: 30px; }
        .title { font-size: 18px; font-weight: 600; margin-bottom: 15px; color: #1a1a1a; }
        
        .details-table { width: 100%; margin-bottom: 25px; border-spacing: 0; background-color: #f8fafc; border-radius: 8px; }
        .details-table td { padding: 12px 15px; border-bottom: 1px solid #edf2f7; vertical-align: top; }
        .label { font-weight: bold; color: #6c757d; font-size: 11px; text-transform: uppercase; width: 35%; }
        .value { color: #212529; font-size: 14px; }
        
        /* ALIGNEMENT DES BOUTONS : HAUT EN BAS */
        .actions { text-align: center; padding: 10px 0; }
        .btn { 
            display: block; 
            width: 250px; 
            margin: 12px auto; 
            padding: 14px 20px; 
            text-decoration: none !important; 
            border-radius: 8px; 
            font-weight: bold; 
            font-size: 14px; 
            color: #ffffff !important; 
            text-align: center; 
        }
        .btn-confirm { background-color: #198754; }
        .btn-reschedule { background-color: #f39c12; }
        .btn-reject { background-color: #dc3545; }
        
        .footer { text-align: center; padding: 20px; font-size: 11px; color: #adb5bd; }
        .warning-box { background-color: #fff8eb; border-left: 4px solid #f39c12; padding: 15px; font-size: 12px; color: #664d03; margin-top: 20px; text-align: left; }
    </style>
</head>
<body>
    <div class="wrapper">
        <table class="main" width="100%" cellpadding="0" cellspacing="0" align="center">
            <tr>
                <td class="header {{ isset($nature) ? 'header-alert' : '' }}">
                    <img src="{{ $message->embed(public_path('img/logo-fcpb.png')) }}" alt="Logo FCPB" class="logo-fcpb">
                    <h2>FCPB | {{ isset($nature) ? 'ALERTE DE SÉCURITÉ' : 'GESTION DES VISITEURS' }}</h2>
                </td>
            </tr>

            <tr>
                <td class="content">
                    <div class="title">Bonjour {{ $agent->nom_complet ?? 'Cher Agent' }},</div>
                    
                    <p style="font-size: 14px; color: #495057;">
                        @if(isset($nature))
                            Une alerte de vigilance a été publiée pour votre zone.
                        @else
                            Vous avez reçu une nouvelle demande de visite. **Veuillez choisir une action ci-dessous :**
                        @endif
                    </p>
                    
                    <table class="details-table">
                        @if(isset($nature))
                            <tr><td class="label">Objet</td><td class="value"><strong>{{ $sujet ?? 'Incident' }}</strong></td></tr>
                            <tr><td class="label">Type</td><td class="value">{{ $nature }}</td></tr>
                        @else
                            <tr>
                                <td class="label">Visiteur</td>
                                <td class="value"><strong>{{ strtoupper($rdv->visiteur->nom ?? 'Inconnu') }} {{ $rdv->visiteur->prenom ?? '' }}</strong></td>
                            </tr>
                            <tr>
                                <td class="label">Date & Heure</td>
                                <td class="value">
                                    Le {{ \Carbon\Carbon::parse($rdv->date_rendez_vous)->format('d/m/Y') }} à 
                                    {{ \Carbon\Carbon::parse($rdv->heure_debut)->format('H:i') }}
                                </td>
                            </tr>
                            <tr>
                                <td class="label">Motif</td>
                                <td class="value"><em>{{ $rdv->objet }}</em></td>
                            </tr>
                        @endif
                    </table>

                    @if(!isset($nature))
                        <div class="actions">
                            <a href="{{ URL::temporarySignedRoute('rendez_vous.updateStatut', now()->addDays(2), ['id' => $rdv->id, 'statut' => 'confirme']) }}" class="btn btn-confirm">
                                ACCEPTER LE RENDEZ-VOUS
                            </a>

                            <a href="{{ URL::temporarySignedRoute('rendez_vous.formulaireReprogrammation', now()->addDays(2), ['id' => $rdv->id]) }}" class="btn btn-reschedule">
                                REPROGRAMMER LA VISITE
                            </a>

                            <a href="{{ URL::temporarySignedRoute('rendez_vous.formulaireRefus', now()->addDays(2), ['id' => $rdv->id]) }}" class="btn btn-reject">
                                REFUSER LE RENDEZ-VOUS
                            </a>
                        </div>

                        <div class="warning-box">
                            <strong style="text-transform: uppercase; font-size: 11px; color: #856404;">⚠️ Rappel important des horaires :</strong><br>
                            <ul style="margin: 5px 0 0 0; padding-left: 15px;">
                                <li>Heures de service : <strong>08h00 - 16h00</strong></li>
                                <li>Pause déjeuner : <strong>12h30 - 13h30</strong> (Pas de visite)</li>
                                <li>Fermeture : <strong>Samedis et Dimanches</strong>.</li>
                            </ul>
                        </div>
                    @endif
                </td>
            </tr>

            <tr>
                <td class="footer">
                    Notification automatique - Faîtière des Caisses Populaires du Burkina<br>
                    © {{ date('Y') }} FCPB
                </td>
            </tr>
        </table>
    </div>
</body>
</html>