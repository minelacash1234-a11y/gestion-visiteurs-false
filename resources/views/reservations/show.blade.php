@extends('layouts.principal')

@section('title', 'Détails de la Réservation')

@section('contenu')
<div class="container-fluid py-4" id="printableArea">
    {{-- Bouton Retour - Masqué à l'impression --}}
    <div class="mb-4 d-print-none">
        <a href="{{ route('reservations.index') }}" class="btn btn-outline-fcpb rounded-pill px-4 btn-sm fw-bold">
            <i class="bi bi-arrow-left me-2"></i>Retour au Planning
        </a>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            {{-- Carte Principale --}}
            <div class="card border-0 shadow-lg rounded-4 overflow-hidden card-printable">
                {{-- En-tête de la fiche --}}
                <div class="bg-fcpb p-4 text-white text-center">
                    <div class="mb-2 d-print-none">
                        <i class="bi bi-file-earmark-text display-4"></i>
                    </div>
                    <h3 class="fw-bold text-uppercase mb-0">Fiche de Réservation</h3>
                    <p class="mb-0 opacity-75 small">ID : #RES-{{ str_pad($reservation->id, 4, '0', STR_PAD_LEFT) }}</p>
                </div>

                <div class="card-body p-4 p-md-5 bg-white">
                    <div class="row g-4">
                        {{-- Section Objet --}}
                        <div class="col-12 border-bottom pb-4 mb-2">
                            <h6 class="text-fcpb text-uppercase fw-bold mb-3"><i class="bi bi-info-circle me-2"></i>Informations Générales</h6>
                            <h4 class="fw-bold text-dark mb-1">{{ $reservation->titre }}</h4>
                            <p class="text-muted mb-0">{{ $reservation->description ?? 'Aucune description fournie.' }}</p>
                        </div>

                        {{-- Section Détails Gauche --}}
                        <div class="col-md-6">
                            <div class="d-flex align-items-start mb-4">
                                <div class="bg-light-fcpb p-3 rounded-3 me-3 text-fcpb icon-container">
                                    <i class="bi bi-door-open fs-4"></i>
                                </div>
                                <div>
                                    <label class="text-muted d-block small">Salle réservée</label>
                                    <span class="fw-bold text-dark fs-5">{{ $reservation->salle->nom ?? 'N/A' }}</span>
                                    <small class="d-block text-muted">Étage : {{ $reservation->salle->etage == 0 ? 'RDC' : $reservation->salle->etage }}</small>
                                </div>
                            </div>

                            <div class="d-flex align-items-start">
                                <div class="bg-light-fcpb p-3 rounded-3 me-3 text-fcpb icon-container">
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
                            <div class="d-flex align-items-center mb-4 p-3 rounded-4 border border-fcpb-subtle bg-light-fcpb shadow-sm info-box">
                                <div class="text-fcpb me-3">
                                    <i class="bi bi-calendar-check fs-2"></i>
                                </div>
                                <div>
                                    <label class="text-muted d-block small text-uppercase">Date de l'événement</label>
                                    <span class="fw-bold text-dark fs-5 text-nowrap">{{ $reservation->date_reservation->format('d F Y') }}</span>
                                </div>
                            </div>

                            <div class="d-flex align-items-center p-3 rounded-4 border border-fcpb-subtle bg-light-fcpb shadow-sm info-box">
                                <div class="text-fcpb me-3">
                                    <i class="bi bi-clock-history fs-2"></i>
                                </div>
                                <div>
                                    <label class="text-muted d-block small text-uppercase">Plage Horaire</label>
                                    <span class="fw-bold text-dark fs-5">
                                        {{ \Carbon\Carbon::parse($reservation->heure_debut)->format('H:i') }} à {{ \Carbon\Carbon::parse($reservation->heure_fin)->format('H:i') }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        {{-- Section Statut --}}
                        <div class="col-12 mt-4">
                            <div class="alert alert-fcpb d-flex align-items-center rounded-4 border-0 p-3 mb-0" role="alert">
                                <i class="bi bi-check-circle-fill fs-4 me-3"></i>
                                <div>
                                    <span class="fw-bold">Statut actuel : RÉSERVÉ</span><br>
                                    <small>Cette réservation est confirmée et validée par la direction.</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Pied de page - Masqué à l'impression --}}
                <div class="card-footer bg-light p-4 text-center border-0 d-print-none">
                    <div class="row align-items-center">
                        <div class="col-md-4 text-start">
                            <small class="text-muted">Généré le : {{ date('d/m/Y H:i') }}</small>
                        </div>
                        <div class="col-md-8 text-end">
                            <a href="{{ route('reservations.edit', $reservation->id) }}" class="btn btn-fcpb btn-sm rounded-pill px-4 me-2 fw-bold shadow-sm">
                                <i class="bi bi-pencil-square me-1"></i>Modifier la réservation
                            </a>
                            <button onclick="window.print()" class="btn btn-outline-secondary btn-sm rounded-pill px-3">
                                <i class="bi bi-printer me-1"></i>Imprimer la fiche
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="mt-4 text-center text-muted small d-print-block">
                <i class="bi bi-shield-lock me-1"></i> Note : Les réservations sont autorisées de 08:00 à 16:00 (Hors pause 12:30 - 13:30).
            </div>
        </div>
    </div>
</div>

<style>
    :root {
        --fcpb-green: #2d8a42;
        --fcpb-light: #e9f7ef;
        --fcpb-border: #badbcc;
    }

    .bg-fcpb { background-color: var(--fcpb-green) !important; }
    .text-fcpb { color: var(--fcpb-green) !important; }
    .bg-light-fcpb { background-color: var(--fcpb-light); }
    .border-fcpb-subtle { border-color: var(--fcpb-border) !important; }
    .btn-fcpb { background-color: var(--fcpb-green); color: white; border: none; }
    .btn-fcpb:hover { background-color: #246e35; color: white; }
    .btn-outline-fcpb { color: var(--fcpb-green); border-color: var(--fcpb-green); }
    .alert-fcpb { background-color: var(--fcpb-light); color: var(--fcpb-green); border: 1px solid var(--fcpb-border); }

    @media print {
        /* Masquer tout sauf la zone imprimable */
        body * { visibility: hidden; }
        #printableArea, #printableArea * { visibility: visible; }
        
        /* Ajuster la position pour l'impression */
        #printableArea {
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
            margin: 0;
            padding: 0;
        }

        /* Forcer les couleurs et fonds */
        .bg-fcpb { background-color: var(--fcpb-green) !important; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
        .text-white { color: white !important; -webkit-print-color-adjust: exact; }
        .bg-light-fcpb { background-color: var(--fcpb-light) !important; -webkit-print-color-adjust: exact; }
        
        /* Supprimer les ombres pour plus de clarté */
        .card { box-shadow: none !important; border: 1px solid #ddd !important; }
        
        /* Cacher les éléments inutiles */
        .d-print-none, .btn, .mb-4 { display: none !important; }
        
        /* Assurer que la grille s'affiche correctement */
        .col-md-6 { width: 50% !important; float: left !important; }
        .row { display: block !important; }
    }
</style>
@endsection