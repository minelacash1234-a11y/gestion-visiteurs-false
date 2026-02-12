<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Décision de l'Hôte - {{ $rdv->visiteur->nom ?? '' }}</title>
</head>
<body style="font-family: 'Segoe UI', Arial, sans-serif; line-height: 1.6; color: #333; background-color: #f4f7f6; margin: 0; padding: 20px;">
    <div class="container" style="max-width: 600px; margin: 0 auto; border: 1px solid #e0e0e0; border-radius: 10px; overflow: hidden; background-color: #ffffff; box-shadow: 0 4px 10px rgba(0,0,0,0.05);">
        
        @php
            // Normalisation de la décision pour la vue
            $decisionLwr = strtolower($decision);
            $isConfirmed = ($decisionLwr === 'confirme' || $decisionLwr === 'confirmer');
            $isReprogrammed = ($decisionLwr === 'reprogramme' || $decisionLwr === 'reprogrammer');
            
            // Définition des styles dynamiques
            if ($isConfirmed) {
                $color = '#198754'; // Vert Success
                $statusLabel = 'CONFIRMÉE';
                $icon = '✅';
            } elseif ($isReprogrammed) {
                $color = '#f39c12'; // Orange Warning
                $statusLabel = 'REPROGRAMMÉE';
                $icon = '⏳';
            } else {
                $color = '#d32f2f'; // Rouge Danger
                $statusLabel = 'REFUSÉE';
                $icon = '❌';
            }
        @endphp

        <div class="header" style="padding: 30px; text-align: center; color: #ffffff; background-color: {{ $color }};">
            <h1 style="margin: 0; font-size: 22px; text-transform: uppercase; letter-spacing: 2px; font-weight: bold;">
                {{ $icon }} VISITE {{ $statusLabel }}
            </h1>
        </div>

        <div class="content" style="padding: 30px;">
            <p style="margin-top: 0; font-size: 16px;">Bonjour l'équipe d'accueil,</p>
            <p>L'hôte <strong>{{ $rdv->nom_hote }}</strong> a traité la demande de visite concernant :</p>

            <div class="info-box" style="background-color: #fdfdfd; padding: 20px; border-radius: 8px; margin: 20px 0; border: 1px solid #eeeeee; border-left: 5px solid {{ $color }};">
                <table width="100%" cellpadding="0" cellspacing="0" style="border-collapse: collapse; font-size: 15px;">
                    <tr>
                        <td style="padding: 8px 0; color: #666; width: 40%;"><strong>Visiteur :</strong></td>
                        <td style="padding: 8px 0; font-weight: bold;">{{ strtoupper($rdv->visiteur->nom ?? 'N/A') }} {{ $rdv->visiteur->prenom ?? '' }}</td>
                    </tr>
                    <tr>
                        <td style="padding: 8px 0; color: #666;"><strong>Objet :</strong></td>
                        <td style="padding: 8px 0;">{{ $rdv->objet }}</td>
                    </tr>
                    
                    @if($isReprogrammed)
                    <tr>
                        <td style="padding: 8px 0; color: #e67e22;"><strong>Nouvel horaire :</strong></td>
                        <td style="padding: 8px 0; color: #e67e22; font-weight: bold;">
                            Le {{ \Carbon\Carbon::parse($rdv->date_rdv)->format('d/m/Y') }} à {{ $rdv->heure_debut }}
                        </td>
                    </tr>
                    @endif

                    <tr>
                        <td style="padding: 8px 0; color: #666;"><strong>Date décision :</strong></td>
                        <td style="padding: 8px 0;">{{ $dateAction ?? date('d/m/Y H:i') }}</td>
                    </tr>
                </table>
            </div>

            <div style="text-align: center; margin: 30px 0;">
                <p style="font-size: 14px; color: #7f8c8d; margin-bottom: 10px;">Action requise :</p>
                @if($isConfirmed)
                    <div style="display: inline-block; padding: 12px 25px; border-radius: 50px; font-weight: bold; color: #ffffff; background-color: #198754; text-transform: uppercase; font-size: 13px;">
                        Prêt pour accueil & badge
                    </div>
                @elseif($isReprogrammed)
                    <div style="display: inline-block; padding: 12px 25px; border-radius: 50px; font-weight: bold; color: #ffffff; background-color: #f39c12; text-transform: uppercase; font-size: 13px;">
                        Vérifier avec le visiteur
                    </div>
                @else
                    <div style="display: inline-block; padding: 12px 25px; border-radius: 50px; font-weight: bold; color: #ffffff; background-color: #d32f2f; text-transform: uppercase; font-size: 13px;">
                        Visite classée / Annulée
                    </div>
                @endif
            </div>

            @if($isReprogrammed && $rdv->notes)
                <p style="font-size: 13px; font-style: italic; color: #666; background: #fff9f0; padding: 10px; border-radius: 5px;">
                    <strong>Note de l'agent :</strong> {{ $rdv->notes }}
                </p>
            @endif
        </div>

        <div class="footer" style="font-size: 12px; text-align: center; padding: 25px; color: #95a5a6; background-color: #fafafa; border-top: 1px solid #eeeeee;">
            <p style="margin: 0 0 5px 0;"><strong>Système de Gestion FCPB</strong></p>
            <p style="margin: 0;">Ce mail a été envoyé automatiquement à l'adresse de réception de l'accueil.</p>
            <p style="margin: 10px 0 0 0; color: #bdc3c7;">&copy; {{ date('Y') }} FCPB | Sécurité & Accueil</p>
        </div>
    </div>
</body>
</html>