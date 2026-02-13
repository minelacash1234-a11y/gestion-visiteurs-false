<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notification FCPB</title>
    <style>
        body { font-family: 'Segoe UI', Helvetica, Arial, sans-serif; background-color: #f4f7f9; color: #333333; margin: 0; padding: 0; }
        .wrapper { width: 100%; table-layout: fixed; background-color: #f4f7f9; padding-bottom: 40px; }
        .main { background-color: #ffffff; max-width: 600px; margin: 20px auto; border-spacing: 0; border-radius: 12px; border: 1px solid #e1e8ed; }
        .header { background-color: #2d8a42; padding: 30px; text-align: center; color: #ffffff; border-radius: 11px 11px 0 0; }
        .header-alert { background-color: #dc3545 !important; }
        .header h2 { margin: 0; font-size: 20px; font-weight: bold; letter-spacing: 1px; text-transform: uppercase; color: #ffffff; }
        .content { padding: 30px; }
        .title { font-size: 18px; font-weight: 600; margin-bottom: 15px; color: #1a1a1a; }
        .details-table { width: 100%; margin-bottom: 25px; border-spacing: 0; }
        .details-table td { padding: 12px 10px; border-bottom: 1px solid #f2f4f6; vertical-align: top; }
        .label { font-weight: bold; color: #6c757d; font-size: 11px; text-transform: uppercase; width: 35%; }
        .value { color: #212529; font-size: 14px; }
        
        .actions { text-align: center; padding: 10px 0; }
        .btn { display: inline-block; padding: 12px 24px; text-decoration: none !important; border-radius: 8px; font-weight: bold; font-size: 13px; color: #ffffff !important; margin: 5px; text-align: center; }
        .btn-confirm { background-color: #198754; }
        .btn-reschedule { background-color: #f39c12; }
        .btn-reject { background-color: #dc3545; }
        
        .footer { text-align: center; padding: 20px; font-size: 11px; color: #adb5bd; line-height: 1.6; }
        .badge { display: inline-block; padding: 4px 10px; border-radius: 4px; font-size: 11px; font-weight: bold; color: #ffffff; text-transform: uppercase; }
        .bg-normal { background-color: #2d8a42; }
        .warning-box { background-color: #fff8eb; border-left: 4px solid #f39c12; padding: 15px; font-size: 12px; color: #664d03; margin-top: 20px; text-align: left; }
    </style>
</head>
<body>
    <div class="wrapper">
        <table class="main" width="100%" cellpadding="0" cellspacing="0" align="center">
            <tr>
                <td class="header {{ isset($nature) ? 'header-alert' : '' }}">
                    <h2>FCPB | {{ isset($nature) ? 'ALERTE DE SÉCURITÉ' : 'GESTION DES VISITEURS' }}</h2>
                </td>
            </tr>

            <tr>
                <td class="content">
                    <div class="title">Bonjour {{ $agent->nom_complet ?? '' }},</div>
                    <p style="font-size: 14px; line-height: 1.5; color: #495057;">
                        @if(isset($nature))
                            Une nouvelle notification de vigilance a été publiée pour le bâtiment :
                        @else
                            Une nouvelle demande de visite a été enregistrée pour vous. Voici les détails :
                        @endif
                    </p>
                    
                    <table class="details-table">
                        @if(isset($nature))
                            <tr>
                                <td class="label">Objet</td>
                                <td class="value"><strong>{{ $sujet ?? 'Incident signalé' }}</strong></td>
                            </tr>
                            <tr>
                                <td class="label">Type</td>
                                <td class="value"><span class="badge bg-normal">{{ $nature }}</span></td>
                            </tr>
                            <tr>
                                <td class="label">Zone</td>
                                <td class="value">{{ $zone ?? 'Toutes les zones' }}</td>
                            </tr>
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
                                <td class="label">Objet</td>
                                <td class="value"><em>{{ $rdv->objet }}</em></td>
                            </tr>
                        @endif
                    </table>

                    @if(!isset($nature))
                    <div class="actions">
                        <p style="font-size: 12px; color: #6c757d; margin-bottom: 15px;">Veuillez traiter cette demande via les options ci-dessous :</p>
                        
                        {{-- Bouton Accepter --}}
                        <a href="{{ URL::temporarySignedRoute('rendez_vous.updateStatut', now()->addDays(2), ['id' => $rdv->id, 'statut' => 'confirme']) }}" class="btn btn-confirm">
                            ACCEPTER
                        </a>

                        {{-- Bouton Reprogrammer --}}
                        <a href="{{ URL::temporarySignedRoute('rendez_vous.formulaireReprogrammation', now()->addDays(2), ['id' => $rdv->id]) }}" class="btn btn-reschedule">
                            REPROGRAMMER
                        </a>

                        {{-- Bouton Refuser --}}
                        <a href="{{ URL::temporarySignedRoute('rendez_vous.formulaireRefus', now()->addDays(2), ['id' => $rdv->id]) }}" class="btn btn-reject">
                            REFUSER
                        </a>
                    </div>

                    <div class="warning-box">
                        <strong style="color: #f39c12; text-transform: uppercase; font-size: 11px;">Rappel important des horaires :</strong><br>
                        <ul style="margin: 5px 0 0 0; padding-left: 15px;">
                            <li>Service : <strong>08h00 - 16h00</strong></li>
                            <li>Pause déjeuner : <strong>12h30 - 13h30</strong> (Aucun RDV)</li>
                            <li>Fermeture : Après 16h00 et les weekends (Samedi/Dimanche).</li>
                        </ul>
                    </div>
                    @else
                    <div class="warning-box" style="border-left-color: #dc3545; background-color: #fff5f5;">
                        <strong style="color: #dc3545;">Note de Sûreté :</strong> Cet email est envoyé automatiquement pour application immédiate des consignes de sécurité dans votre zone.
                    </div>
                    @endif
                </td>
            </tr>

            <tr>
                <td class="footer">
                    Ceci est une notification automatique du système FCPB.<br>
                    © {{ date('Y') }} FCPB - Faîtière des Caisses Populaires du Burkina
                </td>
            </tr>
        </table>
    </div>
</body>
</html>