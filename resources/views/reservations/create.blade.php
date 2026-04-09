@extends('layouts.principal')

@section('title', 'Programmer une Réunion')

@section('contenu')
{{-- Ressources Select2 via CDN pour garantir la compatibilité --}}
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" />

<div class="container-fluid py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card border-0 shadow-lg rounded-4">
                <div class="card-header bg-white border-bottom py-3">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <h5 class="fw-bold mb-0 text-success">
                                <i class="bi bi-calendar-plus me-2"></i>Nouvelle Réservation
                            </h5>
                            <p class="text-muted small mb-0">Gestion du planning institutionnel FCPB</p>
                        </div>
                        <i class="bi bi-shield-lock fs-4 text-success opacity-25"></i>
                    </div>
                </div>

                <div class="card-body p-4">
                    @if($errors->any())
                        <div class="alert alert-danger border-0 shadow-sm mb-4 rounded-3">
                            <ul class="mb-0 list-unstyled">
                                @foreach($errors->all() as $error)
                                    <li><i class="bi bi-exclamation-triangle-fill me-2"></i>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('reservations.store') }}" method="POST" id="reservationForm">
                        @csrf

                        <div class="row g-3">
                            {{-- Agent Demandeur --}}
                            <div class="col-12">
                                <label class="form-label fw-bold">Agent Demandeur <span class="text-danger">*</span></label>
                                <select name="agent_id" id="agent_select" class="form-select @error('agent_id') is-invalid @enderror" required>
                                    <option></option> {{-- Obligatoire pour le placeholder Select2 --}}
                                    @foreach($agents as $agent)
                                        <option value="{{ $agent->id }}" {{ old('agent_id') == $agent->id ? 'selected' : '' }}>
                                            {{ $agent->name }} — {{ $agent->fonction ?? 'Agent' }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- Sélection de la Salle --}}
                            <div class="col-12">
                                <label class="form-label fw-bold">Salle de Réunion / Bureau <span class="text-danger">*</span></label>
                                <select name="salle_id" class="form-select rounded-pill @error('salle_id') is-invalid @enderror" required>
                                    <option value="" selected disabled>Choisir la salle cible...</option>
                                    @foreach($salles as $salle)
                                        <option value="{{ $salle->id }}" {{ old('salle_id') == $salle->id ? 'selected' : '' }}>
                                            {{ $salle->nom }} — Bât. {{ $salle->batiment }} ({{ $salle->etage == 0 ? 'RDC' : $salle->etage . 'e étage' }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- Objet --}}
                            <div class="col-12">
                                <label class="form-label fw-bold">Objet / Nom du Visiteur <span class="text-danger">*</span></label>
                                <input type="text" name="nom_visiteur" class="form-control rounded-pill" 
                                       placeholder="Ex: AUDIENCE DG ou RÉUNION DE SERVICE" value="{{ old('nom_visiteur') }}" required>
                            </div>

                            {{-- Date --}}
                            <div class="col-md-4">
                                <label class="form-label fw-bold">Date <span class="text-danger">*</span></label>
                                <input type="date" name="date_reservation" id="date_reservation" class="form-control rounded-pill" 
                                       value="{{ old('date_reservation') }}" min="{{ date('Y-m-d') }}" required>
                            </div>

                            {{-- Heure Début --}}
                            <div class="col-md-4">
                                <label class="form-label fw-bold">Heure Début <span class="text-danger">*</span></label>
                                <input type="time" name="heure_debut" id="heure_debut" class="form-control rounded-pill" 
                                       value="{{ old('heure_debut', '08:00') }}" required>
                            </div>

                            {{-- Heure Fin --}}
                            <div class="col-md-4">
                                <label class="form-label fw-bold">Heure Fin <span class="text-danger">*</span></label>
                                <input type="time" name="heure_fin" id="heure_fin" class="form-control rounded-pill" 
                                       value="{{ old('heure_fin', '16:00') }}" required>
                            </div>

                            {{-- Description --}}
                            <div class="col-12">
                                <label class="form-label fw-bold">Description (Optionnel)</label>
                                <textarea name="description" class="form-control rounded-4" rows="3" placeholder="Précisez ici les besoins spécifiques...">{{ old('description') }}</textarea>
                            </div>
                        </div>

                        {{-- Rappel des horaires FCPB --}}
                        <div class="alert bg-light border-0 rounded-4 mt-4 small">
                            <h6 class="text-success fw-bold small"><i class="bi bi-info-circle-fill me-2"></i>Règles de fonctionnement :</h6>
                            <ul class="mb-0 text-muted">
                                <li>Heures de service : <strong>08h00 — 16h00</strong>.</li>
                                <li>Pause déjeuner : <strong>12h30 — 13h30</strong> (indisponible).</li>
                                <li>Jours ouvrés : <strong>Lundi au Vendredi</strong>.</li>
                            </ul>
                        </div>

                        <div class="d-flex justify-content-between align-items-center mt-4">
                            <a href="{{ route('reservations.index') }}" class="btn btn-light rounded-pill px-4 border">
                                <i class="bi bi-arrow-left me-2"></i>Retour
                            </a>
                            <button type="submit" class="btn btn-success rounded-pill px-5 shadow fw-bold">
                                <i class="bi bi-check-lg me-2"></i>Valider la Réservation
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Script Load Order : jQuery puis Select2 --}}
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
$(document).ready(function() {
    // Initialisation Select2 avec le thème Bootstrap 5
    $('#agent_select').select2({
        theme: 'bootstrap-5',
        placeholder: "Rechercher l'agent demandeur...",
        allowClear: true,
        width: '100%'
    });

    // Validation des règles métier FCPB avant envoi
    $('#reservationForm').on('submit', function(e) {
        const debut = $('#heure_debut').val();
        const fin = $('#heure_fin').val();
        const dateInput = $('#date_reservation').val();
        
        if(!dateInput) return;

        const date = new Date(dateInput);
        const jour = date.getUTCDay(); // 0=Dimanche, 6=Samedi

        // 1. Contrôle Week-end
        if (jour === 0 || jour === 6) {
            e.preventDefault();
            alert("🚫 Le bureau est fermé les Samedis et Dimanches.");
            return;
        }

        // 2. Contrôle Heures de service (08h-16h)
        if (debut < "08:00" || fin > "16:00") {
            e.preventDefault();
            alert("🚫 Les réservations ne sont possibles qu'entre 08h00 et 16h00.");
            return;
        }

        // 3. Contrôle Pause Déjeuner (12h30-13h30)
        const debutPause = "12:30";
        const finPause = "13:30";
        if (!(fin <= debutPause || debut >= finPause)) {
            e.preventDefault();
            alert("🚫 Impossible de réserver durant la pause déjeuner (12h30 — 13h30).");
            return;
        }

        // 4. Chronologie
        if (debut >= fin) {
            e.preventDefault();
            alert("🚫 L'heure de fin doit être après l'heure de début.");
            return;
        }
    });
});
</script>

<style>
    .text-success { color: #198754 !important; }
    .btn-success { background-color: #198754 !important; border-color: #198754 !important; }
    .rounded-4 { border-radius: 1rem !important; }
    
    /* Correction du design Select2 pour matcher avec le style arrondi */
    .select2-container--bootstrap-5 .select2-selection {
        border-radius: 50rem !important;
        padding: 0.375rem 0.75rem;
        height: calc(3.5rem + 2px); /* Hauteur harmonisée */
        line-height: 1.25;
    }
</style>
@endsection