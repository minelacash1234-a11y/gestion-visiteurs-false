<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notification FCPB</title>
    <style>
        body { font-family: 'Segoe UI', Helvetica, Arial, sans-serif; background-color: #f4f7f9; color: #333333; margin: 0; padding: 0; }
        .wrapper { width: 100%; background-color: #f4f7f9; padding-bottom: 40px; }
        .main { background-color: #ffffff; max-width: 600px; margin: 20px auto; border-radius: 12px; border: 1px solid #e1e8ed; overflow: hidden; border-collapse: collapse; }
        
        .header { background-color: #2d8a42; padding: 25px; text-align: center; color: #ffffff !important; }
        .header-alert { background-color: #dc3545 !important; }
        .logo-fcpb { max-width: 130px; height: auto; margin-bottom: 10px; }
        .header h2 { margin: 0; font-size: 18px; font-weight: bold; text-transform: uppercase; color: #ffffff !important; }
        
        .content { padding: 30px; }
        .title { font-size: 18px; font-weight: 600; margin-bottom: 15px; color: #1a1a1a; }
        
        .details-table { width: 100%; margin-bottom: 25px; background-color: #f8fafc; border-radius: 8px; border: 1px solid #edf2f7; border-collapse: collapse; }
        .details-table td { padding: 12px 15px; border-bottom: 1px solid #edf2f7; vertical-align: top; }
        .label { font-weight: bold; color: #6c757d; font-size: 11px; text-transform: uppercase; width: 35%; }
        .value { color: #212529; font-size: 14px; }
        
        .actions { text-align: center; padding: 10px 0; }
        .btn { 
            display: block; 
            width: 80%; 
            margin: 12px auto; 
            padding: 14px 20px; 
            text-decoration: none !important; 
            border-radius: 8px; 
            font-weight: bold; 
            font-size: 13px; 
            color: #ffffff !important; 
            text-align: center; 
        }
        .btn-confirm { background-color: #198754; } /* Vert FCPB */
        .btn-reschedule { background-color: #f39c12; } 
        .btn-reject { background-color: #dc3545; }
        
        .footer { text-align: center; padding: 20px; font-size: 11px; color: #adb5bd; line-height: 1.5; }
        .warning-box { background-color: #fff8eb; border-left: 4px solid #f39c12; padding: 15px; font-size: 12px; color: #664d03; margin-top: 20px; border-radius: 0 8px 8px 0; }
    </style>
</head>
<body>
    <div class="wrapper">
        <table class="main" width="600" cellpadding="0" cellspacing="0" align="center">
            {{-- HEADER --}}
            <tr>
                <td class="header {{ isset($nature) ? 'header-alert' : '' }}">
                    @php $logoPath = public_path('img/logo-fcpb.png'); @endphp
                    @if(file_exists($logoPath))
                        <img src="{{ $message->embed($logoPath) }}" alt="Logo FCPB" class="logo-fcpb">
                    @endif
                    <h2>FCPB | {{ isset($nature) ? 'ALERTE DE SÉCURITÉ' : 'GESTION DES VISITEURS' }}</h2>
                </td>
            </tr>

            {{-- CONTENT --}}
            <tr>
                <td class="content">
                    <div class="title">Bonjour {{ $rdv->agent->nom_complet ?? 'Cher Agent' }},</div>
                    
                    <p style="font-size: 14px; color: #495057; line-height: 1.6;">
                        @if(isset($nature))
                            Une alerte de vigilance a été publiée pour votre zone concernant l'incident : <strong>{{ $sujet }}</strong>.
                        @else
                            Vous avez reçu une nouvelle demande de visite. <strong>Veuillez choisir une action ci-dessous pour traiter cette demande :</strong>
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
                                    Le <strong>{{ \Carbon\Carbon::parse($rdv->date_rdv)->format('d/m/Y') }}</strong> à 
                                    <strong>{{ \Carbon\Carbon::parse($rdv->heure_debut)->format('H:i') }}</strong>
                                </td>
                            </tr>
                            <tr>
                                <td class="label">Motif / Objet</td>
                                <td class="value"><em>{{ $rdv->objet }}</em></td>
                            </tr>
                            @if($rdv->priorite)
                            <tr>
                                <td class="label">Priorité</td>
                                <td class="value">
                                    <span style="color: {{ in_array($rdv->priorite, ['Urgente', 'Très urgente']) ? '#dc3545' : '#198754' }}; font-weight: bold;">
                                        {{ $rdv->priorite }}
                                    </span>
                                </td>
                            </tr>
                            @endif
                        @endif
                    </table>

                    {{-- ACTIONS --}}
                    @if(!isset($nature))
                        <div class="actions">
                            {{-- Correction : Utilisation des variables directes transmises par le Mailable --}}
                            <a href="{{ $urlConfirmer ?? '#' }}" class="btn btn-confirm">ACCEPTER LE RENDEZ-VOUS</a>
                            <a href="{{ $urlReprogrammer ?? '#' }}" class="btn btn-reschedule">REPROGRAMMER LA VISITE</a>
                            <a href="{{ $urlRefuser ?? '#' }}" class="btn btn-reject">REFUSER LE RENDEZ-VOUS</a>
                        </div>

                        {{-- RAPPEL DES CONTRAINTES FCPB --}}
                        <div class="warning-box">
                            <strong style="text-transform: uppercase; font-size: 11px; color: #856404;">⚠️ Rappel des horaires FCPB :</strong>
                            <ul style="margin: 8px 0 0 0; padding-left: 18px; line-height: 1.4;">
                                <li>Heures de service : <strong>08h00 - 16h00</strong>.</li>
                                <li>Pause déjeuner (Fermé) : <strong>12h30 - 13h30</strong>.</li>
                                <li><strong>Fermé</strong> les Samedis et Dimanches.</li>
                            </ul>
                        </div>
                    @endif
                </td>
            </tr>

            {{-- FOOTER --}}
            <tr>
                <td class="footer">
                    Ceci est une notification automatique de l'application de Gestion des Visiteurs.<br>
                    <strong>Faîtière des Caisses Populaires du Burkina</strong><br>
                    © {{ date('Y') }} FCPB | Direction de la Sécurité Informatique
                </td>
            </tr>
        </table>
    </div>
</body>
</html>