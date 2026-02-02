<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mise à jour du Rendez-vous | Système d'Accueil</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body { background-color: #f4f7f9; font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; }
        .success-card { max-width: 550px; border: none; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.08); }
        .icon-circle { width: 100px; height: 100px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 25px; }
        .bg-confirm { background-color: #d1e7dd; color: #0f5132; }
        .bg-refuse { background-color: #f8d7da; color: #842029; }
        .rdv-details { background-color: #f8f9fa; border-radius: 12px; padding: 20px; text-align: left; }
        .detail-item { margin-bottom: 8px; border-bottom: 1px solid #eee; padding-bottom: 8px; }
        .detail-item:last-child { border-bottom: none; margin-bottom: 0; padding-bottom: 0; }
    </style>
</head>
<body class="d-flex align-items-center min-vh-100">

    <div class="container">
        <div class="card success-card mx-auto overflow-hidden">
            <div style="height: 8px; width: 100%; background: {{ $statut === 'confirme' ? '#198754' : '#dc3545' }};"></div>
            
            <div class="card-body p-5 text-center">
                <div class="icon-circle {{ $statut === 'confirme' ? 'bg-confirm' : 'bg-refuse' }}">
                    <i class="bi {{ $statut === 'confirme' ? 'bi-check-lg' : 'bi-x-lg' }} display-3"></i>
                </div>

                <h2 class="fw-bold mb-3">
                    {{ $statut === 'confirme' ? 'Rendez-vous Confirmé' : 'Rendez-vous Décliné' }}
                </h2>
                
                <p class="text-muted mb-4">{{ $message }}</p>

                <div class="rdv-details mb-4">
                    <div class="detail-item">
                        <span class="text-secondary small d-block">Visiteur</span>
                        <strong>{{ strtoupper($rdv->visiteur->nom) }} {{ $rdv->visiteur->prenom }}</strong>
                    </div>
                    <div class="detail-item">
                        <span class="text-secondary small d-block">Date et Heure</span>
                        <strong>Le {{ \Carbon\Carbon::parse($rdv->date_prevue)->format('d/m/Y') }} à {{ substr($rdv->heure_debut, 0, 5) }}</strong>
                    </div>
                    <div class="detail-item">
                        <span class="text-secondary small d-block">Objet</span>
                        <strong>{{ $rdv->objet }}</strong>
                    </div>
                </div>

                <div class="d-grid gap-2">
                    <p class="text-secondary small">Une notification automatique a été générée pour l'accueil.</p>
                    <a href="/" class="btn btn-primary rounded-pill py-2 fw-bold">
                        <i class="bi bi-house-door me-2"></i>Retour au tableau de bord
                    </a>
                </div>
            </div>
            
            <div class="card-footer bg-white border-0 py-3 text-center">
                <small class="text-muted">Système de Gestion des Visiteurs v2.0</small>
            </div>
        </div>
    </div>

</body>
</html>