<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notification de visite</title>
    <style>
        /* Styles de base pour assurer la compatibilité email */
        body { font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; background-color: #f4f7f9; color: #333333; margin: 0; padding: 0; }
        .wrapper { width: 100%; table-layout: fixed; background-color: #f4f7f9; padding-bottom: 40px; }
        .main { background-color: #ffffff; max-width: 600px; margin: 0 auto; border-spacing: 0; color: #333333; border-radius: 8px; overflow: hidden; border: 1px solid #e1e8ed; }
        
        /* Header */
        .header { background-color: #0d6efd; padding: 30px; text-align: center; color: #ffffff; }
        
        /* Contenu */
        .content { padding: 30px; }
        .title { font-size: 20px; font-weight: bold; margin-bottom: 20px; color: #1a1a1a; }
        
        /* Tableau de détails */
        .details-table { width: 100%; margin-bottom: 25px; border-collapse: collapse; }
        .details-table td { padding: 12px 10px; border-bottom: 1px solid #f0f0f0; }
        .label { font-weight: bold; color: #6c757d; font-size: 14px; text-transform: uppercase; width: 35%; }
        .value { color: #212529; font-size: 15px; }
        
        /* Boutons */
        .actions { text-align: center; padding: 20px 0; }
        .btn { display: inline-block; padding: 14px 24px; text-decoration: none; border-radius: 6px; font-weight: bold; font-size: 14px; margin: 5px; }
        .btn-confirm { background-color: #198754; color: #ffffff !important; }
        .btn-reject { background-color: #dc3545; color: #ffffff !important; }
        
        /* Footer */
        .footer { text-align: center; padding: 20px; font-size: 12px; color: #adb5bd; }
        
        /* Badge priorité */
        .badge { padding: 3px 8px; border-radius: 4px; font-size: 12px; color: #ffffff; }
        .bg-urgent { background-color: #fd7e14; }
    </style>
</head>
<body>
    <div class="wrapper">
        <table class="main">
            <tr>
                <td class="header">
                    <h2 style="margin:0;">GESTION DES VISITEURS</h2>
                </td>
            </tr>

            <tr>
                <td class="content">
                    <div class="title">Bonjour {{ $rdv->nom_hote }},</div>
                    <p>Une nouvelle demande de rendez-vous a été enregistrée à votre attention.</p>
                    
                    <table class="details-table">
                        <tr>
                            <td class="label">Visiteur</td>
                            <td class="value"><strong>{{ strtoupper($rdv->visiteur->nom) }} {{ $rdv->visiteur->prenom }}</strong></td>
                        </tr>
                        <tr>
                            <td class="label">Organisation</td>
                            <td class="value">{{ $rdv->visiteur->organisation ?? 'Visiteur Individuel' }}</td>
                        </tr>
                        <tr>
                            <td class="label">Date Prévue</td>
                            <td class="value">{{ \Carbon\Carbon::parse($rdv->date_prevue)->format('d/m/Y') }}</td>
                        </tr>
                        <tr>
                            <td class="label">Heure</td>
                            <td class="value">{{ substr($rdv->heure_debut, 0, 5) }}</td>
                        </tr>
                        <tr>
                            <td class="label">Objet</td>
                            <td class="value">{{ $rdv->objet }}</td>
                        </tr>
                        @if($rdv->priorite !== 'Normale')
                        <tr>
                            <td class="label">Priorité</td>
                            <td class="value"><span class="badge bg-urgent">{{ $rdv->priorite }}</span></td>
                        </tr>
                        @endif
                    </table>

                    <div style="background-color: #fff4e5; padding: 15px; border-radius: 6px; font-size: 14px; color: #856404; margin-bottom: 25px;">
                        <i class="bi bi-info-circle"></i> Veuillez confirmer ou décliner cette demande. Une confirmation permettra au visiteur d'obtenir son badge d'accès.
                    </div>

                    <div class="actions">
                        <a href="{{ $urlAccepter }}" class="btn btn-confirm">
                            ✅ ACCEPTER LA VISITE
                        </a>
                        
                        <a href="{{ $urlRefuser }}" class="btn btn-reject">
                            ❌ DÉCLINER
                        </a>
                    </div>
                </td>
            </tr>

            <tr>
                <td class="footer">
                    Ce mail a été généré automatiquement par le portail d'accueil.<br>
                    © {{ date('Y') }} - Système de Gestion de la Sécurité.
                </td>
            </tr>
        </table>
    </div>
</body>
</html>