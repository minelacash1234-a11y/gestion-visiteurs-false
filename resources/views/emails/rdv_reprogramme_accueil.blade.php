<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; color: #333; line-height: 1.6; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; border: 1px solid #e0e0e0; border-radius: 8px; }
        .header { background-color: #f8f9fa; padding: 15px; text-align: center; border-bottom: 3px solid #ffc107; }
        .content { padding: 20px; }
        .info-box { background-color: #fff3cd; border-left: 5px solid #ffc107; padding: 15px; margin: 20px 0; }
        .footer { font-size: 12px; color: #777; text-align: center; margin-top: 20px; }
        .btn { display: inline-block; padding: 10px 20px; background-color: #007bff; color: #ffffff; text-decoration: none; border-radius: 5px; font-weight: bold; }
        ul { list-with: none; padding: 0; }
        li { margin-bottom: 10px; }
        strong { color: #555; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2 style="margin: 0; color: #856404;">⏳ Rendez-vous Reprogrammé</h2>
        </div>

        <div class="content">
            <p>Bonjour l'accueil,</p>
            
            <p>L'agent <strong>{{ $rdv->agent->nom_complet }}</strong> vient de modifier l'horaire d'un rendez-vous prévu initialement.</p>

            <div class="info-box">
                <h4 style="margin-top: 0;">Nouveaux détails :</h4>
                <ul>
                    <li><strong>Visiteur :</strong> {{ $rdv->visiteur->nom }} {{ $rdv->visiteur->prenom }}</li>
                    <li><strong>Nouvelle Date :</strong> {{ \Carbon\Carbon::parse($rdv->date_rdv)->format('d/m/Y') }}</li>
                    <li><strong>Nouvelle Heure :</strong> {{ substr($rdv->heure_debut, 0, 5) }}</li>
                    <li><strong>Motif/Note :</strong> {{ $rdv->notes ?? 'Aucune précision fournie' }}</li>
                </ul>
            </div>

            <p>Merci de mettre à jour le registre ou de prendre note de ce changement pour l'accès au bâtiment <strong>{{ $rdv->batiment ?? 'Siège' }}</strong>.</p>

            <div style="text-align: center; margin-top: 30px;">
                <a href="{{ route('rendez_vous.show', $rdv->id) }}" class="btn">Consulter la fiche complète</a>
            </div>
        </div>

        <div class="footer">
            <p>Ceci est une notification automatique du système FCPB - Gestion des Visiteurs.<br>
            Généré le {{ now()->format('d/m/Y à H:i') }}</p>
        </div>
    </div>
</body>
</html>