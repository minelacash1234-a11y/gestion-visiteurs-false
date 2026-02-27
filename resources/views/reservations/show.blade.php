@extends('layouts.principal')

@section('title', 'Détails de la Réservation')

@section('contenu')
<div class="container-fluid py-4">
    {{-- Bouton Retour --}}
    <div class="mb-4">
        <a href="{{ route('reservations.index') }}" class="btn btn-outline-success rounded-pill px-4 btn-sm fw-bold">
            <i class="bi bi-arrow-left me-2"></i>Retour au Planning
        </a>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            {{-- Carte Principale --}}
            <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
                {{-- En-tête de la fiche --}}
                <div class="bg-success p-4 text-white text-center">
                    <div class="mb-2">
                        <i class="bi bi-file-earmark-text display-4"></i>
                    </div>
                    <h3 class="fw-bold text-uppercase mb-0">Fiche de Réservation</h3>
                    <p class="mb-0 opacity-75 small">ID : #RES-{{ str_pad($reservation->id, 4, '0', STR_PAD_LEFT) }}</p>
                </div>

                <div class="card-body p-4 p-md-5 bg-white">
                    <div class="row g-4">
                        {{-- Section Objet --}}
                        <div class="col-12 border-bottom pb-4 mb-2">
                            <h6 class="text-success text-uppercase fw-bold mb-3"><i class="bi bi-info-circle me-2"></i>Informations Générales</h6>
                            <h4 class="fw-bold text-dark mb-1">{{ $reservation->titre }}</h4>
                            <p class="text-muted mb-0">{{ $reservation->description ?? 'Aucune description fournie.' }}</p>
                        </div>

                        {{-- Section Détails Gauche --}}
                        <div class="col-md-6">
                            <div class="d-flex align-items-start mb-4">
                                <div class="bg-light-success p-3 rounded-3 me-3 text-success">
                                    <i class="bi bi-door-open fs-4"></i>
                                </div>
                                <div>
                                    <label class="text-muted d-block small">Salle réservée</label>
                                    <span class="fw-bold text-dark fs-5">{{ $reservation->salle->nom ?? 'N/A' }}</span>
                                    <small class="d-block text-muted">Étage : {{ $reservation->salle->etage == 0 ? 'RDC' : $reservation->salle->etage }}</small>
                                </div>
                            </div>

                            <div class="d-flex align-items-start">
                                <div class="bg-light-success p-3 rounded-3 me-3 text-success">
                                    <i class="bi bi-person-badge fs-4"></i>
                                </div>
                                <div>
                                    <label class="text-muted d-block small">Demandeur / Agent</label>
                                    <span class="fw-bold text-dark fs-5">{{ $reservation->user->name ?? 'Agent' }}</span>
                                    <small class="d-block text-muted">Statut : Membre du personnel</small>
                                </div>
                            </div>
                        </div>

                        {{-- Section Détails Droite --}}
                        <div class="col-md-6">
                            <div class="d-flex align-items-center mb-4 p-3 rounded-4 border border-success-subtle bg-light-success shadow-sm">
                                <div class="text-success me-3">
                                    <i class="bi bi-calendar-check fs-2"></i>
                                </div>
                                <div>
                                    <label class="text-muted d-block small text-uppercase">Date de l'événement</label>
                                    <span class="fw-bold text-dark fs-5">{{ $reservation->date_reservation->format('d F Y') }}</span>
                                </div>
                            </div>

                            <div class="d-flex align-items-center p-3 rounded-4 border border-success-subtle bg-light-success shadow-sm">
                                <div class="text-success me-3">
                                    <i class="bi bi-clock-history fs-2"></i>
                                </div>
                                <div>
                                    <label class="text-muted d-block small text-uppercase">Plage Horaire</label>
                                    <span class="fw-bold text-dark fs-5">
                                        {{ \Carbon\Carbon::parse($reservation->heure_debut)->format('H:i') }} 
                                        à 
                                        {{ \Carbon\Carbon::parse($reservation->heure_fin)->format('H:i') }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        {{-- Section Statut --}}
                        <div class="col-12 mt-4">
                            <div class="alert alert-success d-flex align-items-center rounded-4 border-0 p-3 mb-0" role="alert">
                                <i class="bi bi-check-circle-fill fs-4 me-3"></i>
                                <div>
                                    <span class="fw-bold">Statut actuel : RÉSERVÉ</span><br>
                                    <small>Cette réservation est confirmée et validée par la direction.</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Pied de page de la fiche --}}
                <div class="card-footer bg-light p-4 text-center border-0">
                    <div class="row align-items-center">
                        <div class="col-md-4 text-start">
                            <small class="text-muted">Généré le : {{ date('d/m/Y H:i') }}</small>
                        </div>
                        <div class="col-md-8 text-end">
                            <a href="{{ route('reservations.edit', $reservation->id) }}" class="btn btn-dark btn-sm rounded-pill px-3 me-2">
                                <i class="bi bi-pencil me-1"></i>Modifier
                            </a>
                            <button onclick="window.print()" class="btn btn-outline-dark btn-sm rounded-pill px-3">
                                <i class="bi bi-printer me-1"></i>Imprimer la fiche
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            
            {{-- Note de rappel administrative --}}
            <div class="mt-4 text-center text-muted small">
                <i class="bi bi-shield-lock me-1"></i> Note : Les réservations sont autorisées de 08:00 à 16:00 (Hors pause 12:30 - 13:30).
            </div>
        </div>
    </div>
</div>

<style>
    /* Thème Professionnel Vert & Blanc */
    .bg-success { background-color: #198754 !important; }
    .text-success { color: #198754 !important; }
    .btn-outline-success { color: #198754; border-color: #198754; }
    .btn-outline-success:hover { background-color: #198754; color: white; }
    .bg-light-success { background-color: #f0fdf4; }
    .border-success-subtle { border-color: #d1e7dd !important; }
    
    .card { border-radius: 20px; }
    
    @media print {
        .btn, .mt-4.text-center { display: none !important; }
        .card { box-shadow: none !important; border: 1px solid #eee !important; }
        .bg-success { background-color: #198754 !important; -webkit-print-color-adjust: exact; }
    }
</style>
@endsection