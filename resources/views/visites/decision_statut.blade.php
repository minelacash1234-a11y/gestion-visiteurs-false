@extends('layouts.app')

@section('content')
<style>
    /* Design spécifique FCPB */
    body { background-color: #f8faf9; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
    
    .fcpb-card { 
        border-top: 8px solid #28a745; 
        border-radius: 20px; 
        box-shadow: 0 15px 35px rgba(40, 167, 69, 0.1); 
        background: white;
    }
    
    .display-icon { font-size: 5.5rem; margin-bottom: 15px; display: block; }
    
    .status-box { 
        border-left: 5px solid #ffc107; /* Jaune Or FCPB */
        background-color: #f8f9fa;
    }
    
    .badge-fcpb { 
        padding: 10px 20px; 
        border-radius: 50px; 
        font-weight: 600; 
        letter-spacing: 0.5px;
    }

    /* Animation du logo */
    .fcpb-logo { filter: grayscale(20%); transition: 0.3s; }
    .fcpb-logo:hover { filter: grayscale(0%); transform: scale(1.05); }
</style>

<div class="container vh-100 d-flex align-items-center justify-content-center">
    <div class="col-12 col-sm-10 col-md-8 col-lg-5">
        <div class="card fcpb-card border-0 animate__animated animate__fadeInUp">
            <div class="card-body p-4 p-md-5 text-center">
                
                {{-- Icône avec animation selon l'état --}}
                <div class="display-icon">
                    @if(($color ?? '') == 'success')
                        <i class="bi bi-check2-circle text-success animate__animated animate__bounceIn"></i>
                    @elseif(($color ?? '') == 'danger')
                        <i class="bi bi-x-circle text-danger animate__animated animate__shakeX"></i>
                    @else
                        <i class="bi bi-exclamation-circle text-warning animate__animated animate__pulse animate__infinite"></i>
                    @endif
                </div>

                <h3 class="fw-bold text-dark mb-4">{{ $message ?? 'Traitement effectué' }}</h3>

                @if(isset($rdv))
                <div class="status-box p-4 rounded-3 mb-4 text-start">
                    <h6 class="text-uppercase text-secondary small fw-bold mb-3 border-bottom pb-2">Récapitulatif de la visite</h6>
                    <p class="mb-2 text-dark">
                        <i class="bi bi-person-fill me-2 text-success"></i>
                        <strong>Visiteur :</strong> {{ strtoupper($rdv->visiteur->nom ?? 'Inconnu') }} {{ $rdv->visiteur->prenom ?? '' }}
                    </p>
                    <p class="mb-2 text-dark">
                        <i class="bi bi-chat-left-dots-fill me-2 text-success"></i>
                        <strong>Motif :</strong> {{ $rdv->objet ?? 'Non précisé' }}
                    </p>
                    <p class="mb-0">
                        <i class="bi bi-info-circle-fill me-2 text-success"></i>
                        <strong>Statut :</strong> 
                        <span class="badge badge-fcpb bg-{{ $color ?? 'secondary' }}">
                            @if($rdv->statut == 'confirme') ✅ Confirmé 
                            @elseif($rdv->statut == 'annule') ❌ Annulé 
                            @else {{ ucfirst($rdv->statut) }} @endif
                        </span>
                    </p>
                </div>
                @endif

                <p class="text-muted small px-2">
                    Votre décision a été transmise au système central de la <strong>FCPB</strong>. L'agent d'accueil verra le changement immédiatement.
                </p>

                <div class="mt-4">
                    <a href="{{ url('/') }}" class="btn btn-outline-success rounded-pill px-5 fw-bold shadow-sm">
                        <i class="bi bi-house-door me-2"></i>Retour à l'accueil
                    </a>
                </div>
            </div>
        </div>
        
        {{-- Footer Institutionnel --}}
        <div class="text-center mt-4 pb-4">
            <img src="https://www.fcpb.bf/images/logo.png" alt="Logo FCPB" class="fcpb-logo" style="height: 45px;">
            <p class="text-secondary small mt-3 fw-light">
                © {{ date('Y') }} - <strong>FCPB</strong><br>
                <span class="x-small">Système de Gestion des Flux Visiteurs</span>
            </p>
        </div>
    </div>
</div>

{{-- Assets --}}
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
@endsection