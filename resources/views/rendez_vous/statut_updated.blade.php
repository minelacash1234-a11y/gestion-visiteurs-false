<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mise à jour du Rendez-vous | FCPB</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body { background-color: #f4f7f9; font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; }
        .success-card { max-width: 550px; border: none; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.08); }
        .icon-circle { width: 100px; height: 100px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 25px; }
        
        /* Couleurs dynamiques selon le statut */
        .bg-confirm { background-color: #d1e7dd; color: #0f5132; }
        .bg-refuse { background-color: #f8d7da; color: #842029; }
        .bg-repro { background-color: #fff3cd; color: #856404; }
        
        .rdv-details { background-color: #f8f9fa; border-radius: 12px; padding: 20px; text-align: left; }
        .detail-item { margin-bottom: 8px; border-bottom: 1px solid #eee; padding-bottom: 8px; }
        .detail-item:last-child { border-bottom: none; margin-bottom: 0; padding-bottom: 0; }
    </style>
</head>
<body class="d-flex align-items-center min-vh-100">

    <div class="container">
        <div class="card success-card mx-auto overflow-hidden">
            {{-- Définition du statut pour la logique d'affichage --}}
            @php
                $currentStatut = $rdv->statut ?? $statut ?? 'refuse';
                $color = '#dc3545'; 
                if($currentStatut === 'confirme') $color = '#198754';
                if($currentStatut === 'reprogramme') $color = '#ffc107';
            @endphp
            
            <div style="height: 8px; width: 100%; background: {{ $color }};"></div>
            
            <div class="card-body p-5 text-center">
                
                {{-- Icône dynamique --}}
                <div class="icon-circle @if($currentStatut === 'confirme') bg-confirm @elseif($currentStatut === 'reprogramme') bg-repro @else bg-refuse @endif">
                    <i class="bi @if($currentStatut === 'confirme') bi-check-lg @elseif($currentStatut === 'reprogramme') bi-calendar2-check @else bi-x-lg @endif display-3"></i>
                </div>

                <h2 class="fw-bold mb-3">
                    @if($currentStatut === 'confirme')
                        Rendez-vous Confirmé
                    @elseif($currentStatut === 'reprogramme')
                        Rendez-vous Reprogrammé
                    @else
                        Rendez-vous Décliné
                    @endif
                </h2>
                
                <p class="text-muted mb-4">
                    {{ $message ?? "L'action a été enregistrée avec succès dans le système de gestion des visiteurs." }}
                </p>

                @if(isset($rdv))
                <div class="rdv-details mb-4">
                    <div class="detail-item">
                        <span class="text-secondary small d-block">Visiteur</span>
                        <strong class="text-dark">
                            {{ strtoupper($rdv->visiteur->nom ?? 'Inconnu') }} {{ $rdv->visiteur->prenom ?? '' }}
                        </strong>
                    </div>
                    <div class="detail-item">
                        <span class="text-secondary small d-block">Date et Heure</span>
                        <strong class="text-dark">
                            Le {{ \Carbon\Carbon::parse($rdv->date_rendez_vous)->format('d/m/Y') }} 
                            à {{ is_string($rdv->heure_debut) ? substr($rdv->heure_debut, 0, 5) : $rdv->heure_debut }}
                        </strong>
                    </div>
                    <div class="detail-item">
                        <span class="text-secondary small d-block">Objet</span>
                        <strong class="text-dark">{{ $rdv->objet }}</strong>
                    </div>
                    @if($rdv->statut === 'refuse' && $rdv->notes)
                    <div class="detail-item">
                        <span class="text-secondary small d-block">Motif du refus</span>
                        <strong class="text-danger small">{{ $rdv->notes }}</strong>
                    </div>
                    @endif
                </div>
                @endif

                <div class="d-grid gap-2">
                    <p class="text-secondary small">
                        <i class="bi bi-info-circle me-1"></i>
                        Les services d'accueil de la FCPB et le visiteur ont été notifiés.
                    </p>
                    <a href="{{ url('/') }}" class="btn btn-primary rounded-pill py-2 fw-bold shadow-sm">
                        <i class="bi bi-house-door me-2"></i>Retour à l'accueil
                    </a>
                </div>
            </div>
            
            <div class="card-footer bg-white border-0 py-3 text-center">
                <small class="text-muted fst-italic">Système de Sécurité FCPB — {{ date('Y') }}</small>
            </div>
        </div>
    </div>

</body>
</html>