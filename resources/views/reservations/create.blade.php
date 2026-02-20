@extends('layouts.principal')

@section('title', 'Programmer une Réunion')

@section('contenu')
<div class="container-fluid py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card border-0 shadow-lg rounded-4">
                <div class="card-header bg-white border-bottom py-3">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <h5 class="fw-bold mb-0 text-primary">
                                <i class="bi bi-calendar-plus me-2"></i>Nouvelle Réservation
                            </h5>
                            <p class="text-muted small mb-0">Gestion des flux et planning institutionnel</p>
                        </div>
                        <i class="bi bi-shield-lock fs-4 text-primary opacity-25"></i>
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

                            {{-- Objet (Mappé sur nom_visiteur pour le contrôleur) --}}
                            <div class="col-12">
                                <label class="form-label fw-bold">Objet du rendez-vous / Nom du Visiteur</label>
                                <input type="text" name="nom_visiteur" class="form-control rounded-pill shadow-sm" 
                                       placeholder="Ex: Audience DG ou Réunion de Service" value="{{ old('nom_visiteur') }}" required>
                            </div>

                            {{-- Date de réservation --}}
                            <div class="col-md-4">
                                <label class="form-label fw-bold">Date</label>
                                <input type="date" name="date_reservation" id="date_reservation" class="form-control rounded-pill shadow-sm" 
                                       min="{{ date('Y-m-d') }}" value="{{ old('date_reservation') }}" required>
                                <div class="form-text text-danger d-none" id="weekendError">
                                    <i class="bi bi-x-circle me-1"></i>Fermé le week-end
                                </div>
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

                        {{-- Rappel des règles institutionnelles [cite: 2026-02-09] --}}
                        <div class="alert bg-light border-start border-4 border-warning mt-4 rounded-3 small text-dark">
                            <div class="d-flex align-items-center">
                                <i class="bi bi-info-circle-fill text-warning me-3 fs-5"></i>
                                <div>
                                    <strong>Contraintes de service :</strong><br>
                                    • Pause : <strong>12h30 - 13h30</strong> | Fin : <strong>16h00</strong> | Week-end : <strong>Fermé</strong>.
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between align-items-center mt-4">
                            <a href="{{ route('reservations.index') }}" class="btn btn-light rounded-pill px-4 border">
                                <i class="bi bi-arrow-left me-2"></i>Retour au Planning
                            </a>
                            <button type="submit" class="btn btn-primary rounded-pill px-5 shadow fw-bold">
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
    const dateInput = document.getElementById('date_reservation');
    const form = document.getElementById('reservationForm');
    const weekendError = document.getElementById('weekendError');

    // 1. Détection Samedi/Dimanche
    dateInput.addEventListener('change', function() {
        const date = new Date(this.value);
        const day = date.getDay(); // 0=Dimanche, 6=Samedi
        if (day === 0 || day === 6) {
            this.classList.add('is-invalid');
            weekendError.classList.remove('d-none');
        } else {
            this.classList.remove('is-invalid');
            weekendError.classList.add('d-none');
        }
    });

    // 2. Validation des horaires [cite: 2026-02-09]
    form.addEventListener('submit', function(e) {
        const debut = document.getElementById('heure_debut').value;
        const fin = document.getElementById('heure_fin').value;
        const dateVal = new Date(dateInput.value);
        const day = dateVal.getDay();

        // Blocage Week-end
        if (day === 0 || day === 6) {
            e.preventDefault();
            alert("🚫 Personne n'est au travail le samedi et le dimanche.");
            return;
        }

        // Blocage Horaires (08:00 - 16:00)
        if (debut < "08:00" || fin > "16:00") {
            e.preventDefault();
            alert("🚫 Les bureaux sont ouverts uniquement de 08h00 à 16h00.");
            return;
        }

        // Blocage Pause Déjeuner (12h30 - 13h30)
        // Un créneau est invalide s'il commence avant 13:30 ET finit après 12:30
        if (debut < "13:30" && fin > "12:30") {
            e.preventDefault();
            alert("🚫 Créneau impossible : La pause déjeuner est de 12h30 à 13h30.");
            return;
        }
        
        if (debut >= fin) {
            e.preventDefault();
            alert("🚫 L'heure de fin doit être après l'heure de début.");
            return;
        }
    });
});
</script>
@endsection