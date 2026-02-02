@extends('layouts.app') {{-- Ou layouts.principal selon votre structure --}}

@section('content')
<div class="container d-flex align-items-center justify-content-center" style="min-height: 80vh;">
    <div class="col-md-6">
        <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
            {{-- Entête colorée selon la décision --}}
            <div class="bg-{{ $color }} p-4 text-center text-white">
                @if($color == 'success')
                    <i class="bi bi-check-circle-fill display-1"></i>
                @elseif($color == 'danger')
                    <i class="bi bi-x-circle-fill display-1"></i>
                @else
                    <i class="bi bi-exclamation-triangle-fill display-1"></i>
                @endif
            </div>

            <div class="card-body p-5 text-center">
                <h2 class="fw-bold mb-3">Confirmation de décision</h2>
                <p class="lead text-muted mb-4">{{ $message }}</p>

                <div class="bg-light p-4 rounded-4 mb-4 text-start">
                    <h6 class="text-uppercase text-muted small fw-bold mb-3">Récapitulatif du rendez-vous</h6>
                    <div class="d-flex align-items-center mb-2">
                        <i class="bi bi-person me-2 text-{{ $color }}"></i>
                        <span><strong>Visiteur :</strong> {{ strtoupper($rdv->visiteur->nom) }} {{ $rdv->visiteur->prenom }}</span>
                    </div>
                    <div class="d-flex align-items-center mb-2">
                        <i class="bi bi-chat-left-text me-2 text-{{ $color }}"></i>
                        <span><strong>Objet :</strong> {{ $rdv->objet }}</span>
                    </div>
                    <div class="d-flex align-items-center">
                        <i class="bi bi-clock me-2 text-{{ $color }}"></i>
                        <span><strong>Heure prévue :</strong> {{ $rdv->heure_debut }}</span>
                    </div>
                </div>

                <p class="small text-muted">
                    L'agent d'accueil a été informé de votre décision en temps réel via le tableau de bord.
                </p>

                <hr class="my-4 opacity-25">

                <div class="d-grid">
                    <a href="/" class="btn btn-outline-secondary rounded-pill py-2">
                        <i class="bi bi-house-door me-2"></i> Fermer cette fenêtre
                    </a>
                </div>
            </div>
            
            <div class="card-footer bg-white border-0 text-center pb-4">
                <img src="{{ asset('assets/images/logo.png') }}" alt="Logo FCPB" style="height: 30px; opacity: 0.6;">
            </div>
        </div>
    </div>
</div>

<style>
    body {
        background-color: #f8f9fa;
    }
    .rounded-4 { border-radius: 1.2rem !important; }
    .display-1 { font-size: 5rem; }
    .shadow-lg { box-shadow: 0 1rem 3rem rgba(0,0,0,.1) !important; }
</style>
@endsection