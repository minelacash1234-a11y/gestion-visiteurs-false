@extends('layouts.principal')

@section('title', 'Programmer une Réunion')

@section('contenu')
<div class="container-fluid py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card border-0 shadow-lg rounded-4">
                {{-- Header aux couleurs de l'entreprise : Vert et Blanc --}}
                <div class="card-header bg-white border-bottom py-3">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <h5 class="fw-bold mb-0 text-success">
                                <i class="bi bi-calendar-plus me-2"></i>Nouvelle Réservation
                            </h5>
                            <p class="text-muted small mb-0">Gestion libre du planning institutionnel</p>
                        </div>
                        <i class="bi bi-shield-lock fs-4 text-success opacity-25"></i>
                    </div>
                </div>

                <div class="card-body p-4">
                    {{-- Alertes de validation --}}
                    @if($errors->any())
                        <div class="alert alert-danger border-0 shadow-sm mb-4 rounded-3">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li><i class="bi bi-exclamation-triangle-fill me-2"></i>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('reservations.store') }}" method="POST" id="reservationForm">
                        @csrf

                        <div class="row g-3">
                            {{-- Sélection de la Salle --}}
                            <div class="col-12">
                                <label class="form-label fw-bold">Salle de Réunion / Bureau</label>
                                <select name="salle_id" class="form-select rounded-pill shadow-sm" required>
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
                                <label class="form-label fw-bold">Objet du rendez-vous / Nom du Visiteur</label>
                                <input type="text" name="nom_visiteur" class="form-control rounded-pill shadow-sm" 
                                       placeholder="Ex: AUDIENCE DG ou RÉUNION DE SERVICE" value="{{ old('nom_visiteur') }}" required>
                            </div>

                            {{-- Date de réservation --}}
                            <div class="col-md-4">
                                <label class="form-label fw-bold">Date</label>
                                <input type="date" name="date_reservation" id="date_reservation" class="form-control rounded-pill shadow-sm" 
                                       value="{{ old('date_reservation') }}" required>
                            </div>

                            {{-- Heure Début --}}
                            <div class="col-md-4">
                                <label class="form-label fw-bold">Heure Début</label>
                                <input type="time" name="heure_debut" id="heure_debut" class="form-control rounded-pill shadow-sm" 
                                       value="{{ old('heure_debut', '08:00') }}" required>
                            </div>

                            {{-- Heure Fin --}}
                            <div class="col-md-4">
                                <label class="form-label fw-bold">Heure Fin</label>
                                <input type="time" name="heure_fin" id="heure_fin" class="form-control rounded-pill shadow-sm" 
                                       value="{{ old('heure_fin', '16:00') }}" required>
                            </div>

                            {{-- Description --}}
                            <div class="col-12">
                                <label class="form-label fw-bold">Description / Contexte (Optionnel)</label>
                                <textarea name="description" class="form-control rounded-4 shadow-sm" rows="3" placeholder="Précisez ici les besoins spécifiques...">{{ old('description') }}</textarea>
                            </div>
                        </div>

                        {{-- Bandeau d'information mis à jour pour autoriser tous les jours --}}
                        <div class="alert bg-light text-success border-0 rounded-4 mt-4 small">
                            <i class="bi bi-info-circle-fill me-2"></i>
                            Rappel : Les réservations sont possibles **tous les jours de la semaine**, de 08h00 à 16h00.
                        </div>

                        <div class="d-flex justify-content-between align-items-center mt-4">
                            <a href="{{ route('reservations.index') }}" class="btn btn-light rounded-pill px-4 border text-muted">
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

<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('reservationForm');

    form.addEventListener('submit', function(e) {
        const debut = document.getElementById('heure_debut').value;
        const fin = document.getElementById('heure_fin').value;

        // Validation chronologique simple
        if (debut && fin && debut >= fin) {
            e.preventDefault();
            alert("🚫 L'heure de fin doit être strictement après l'heure de début.");
            return;
        }
    });
});
</script>

<style>
    .text-success { color: #198754 !important; }
    .btn-success { background-color: #198754 !important; border-color: #198754 !important; }
    .btn-success:hover { background-color: #146c43 !important; }
    .form-control:focus, .form-select:focus {
        border-color: #198754;
        box-shadow: 0 0 0 0.25rem rgba(25, 135, 84, 0.25);
    }
</style>
@endsection