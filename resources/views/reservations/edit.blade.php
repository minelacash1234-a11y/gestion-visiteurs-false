@extends('layouts.principal')

@section('title', 'Modifier la Réservation')

@section('contenu')
<div class="container-fluid py-4">
    {{-- Bouton Retour Rapide --}}
    <div class="mb-4">
        <a href="{{ route('reservations.index') }}" class="btn btn-link text-success p-0 fw-bold text-decoration-none">
            <i class="bi bi-arrow-left-circle-fill me-2"></i>Retour au planning
        </a>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
                {{-- En-tête avec Vert Entreprise --}}
                <div class="card-header bg-success p-4 border-0">
                    <div class="d-flex align-items-center">
                        <div class="bg-white text-success rounded-circle p-2 me-3 shadow-sm">
                            <i class="bi bi-pencil-fill fs-4"></i>
                        </div>
                        <div>
                            <h5 class="mb-0 text-white fw-bold">Modification de Réservation</h5>
                            <small class="text-white opacity-75">Référence : #RES-{{ $reservation->id }}</small>
                        </div>
                    </div>
                </div>

                <div class="card-body p-4 p-md-5 bg-white">
                    <form action="{{ route('reservations.update', $reservation->id) }}" method="POST" id="editReservationForm">
                        @csrf
                        @method('PUT')

                        {{-- Section 1 : Détails de la réunion --}}
                        <div class="mb-5">
                            <h6 class="text-success text-uppercase fw-bold mb-3 small border-bottom pb-2">1. Informations sur la réunion</h6>
                            <div class="row g-3">
                                <div class="col-12">
                                    <label class="form-label fw-bold">Objet / Titre de la réunion</label>
                                    <input type="text" name="titre" class="form-control @error('titre') is-invalid @enderror" 
                                           value="{{ old('titre', $reservation->titre) }}" required 
                                           placeholder="Ex: Réunion de Direction">
                                    @error('titre') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-12">
                                    <label class="form-label fw-bold">Description (Optionnel)</label>
                                    <textarea name="description" class="form-control" rows="2">{{ old('description', $reservation->description) }}</textarea>
                                </div>
                            </div>
                        </div>

                        {{-- Section 2 : Lieu et Temps --}}
                        <div class="mb-4">
                            <h6 class="text-success text-uppercase fw-bold mb-3 small border-bottom pb-2">2. Localisation et Horaires</h6>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Sélectionner la Salle</label>
                                    <select name="salle_id" class="form-select" required>
                                        @foreach($salles as $salle)
                                            <option value="{{ $salle->id }}" {{ (old('salle_id', $reservation->salle_id) == $salle->id) ? 'selected' : '' }}>
                                                {{ $salle->nom }} (Étage {{ $salle->etage == 0 ? 'RDC' : $salle->etage }})
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Date prévue</label>
                                    <input type="date" name="date_reservation" id="date_reservation" 
                                           class="form-control @error('date_reservation') is-invalid @enderror" 
                                           value="{{ old('date_reservation', $reservation->date_reservation->format('Y-m-d')) }}" 
                                           required>
                                    @error('date_reservation') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Heure de début</label>
                                    <input type="time" name="heure_debut" id="heure_debut" 
                                           class="form-control" 
                                           value="{{ old('heure_debut', \Carbon\Carbon::parse($reservation->heure_debut)->format('H:i')) }}" 
                                           min="08:00" max="16:00" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Heure de fin</label>
                                    <input type="time" name="heure_fin" id="heure_fin" 
                                           class="form-control" 
                                           value="{{ old('heure_fin', \Carbon\Carbon::parse($reservation->heure_fin)->format('H:i')) }}" 
                                           min="08:00" max="16:00" required>
                                </div>
                            </div>
                        </div>

                        {{-- Nouveau bandeau d'information flexible --}}
                        <div class="p-3 rounded-4 mb-4 border border-success-subtle" style="background-color: #f0fdf4;">
                            <div class="d-flex align-items-center">
                                <i class="bi bi-info-circle-fill text-success me-3 fs-4"></i>
                                <div>
                                    <span class="fw-bold text-success d-block">Disponibilité du planning :</span>
                                    <p class="small text-muted mb-0">
                                        Les réservations sont possibles **tous les jours** (week-ends inclus) entre **08h00 et 16h00**.
                                    </p>
                                </div>
                            </div>
                        </div>

                        {{-- Boutons d'Action --}}
                        <div class="row g-2">
                            <div class="col-md-8">
                                <button type="submit" class="btn btn-success w-100 rounded-pill py-3 fw-bold shadow-sm">
                                    <i class="bi bi-check-circle me-2"></i>Mettre à jour la réservation
                                </button>
                            </div>
                            <div class="col-md-4">
                                <a href="{{ route('reservations.index') }}" class="btn btn-outline-dark w-100 rounded-pill py-3 fw-bold">
                                    Annuler
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    /* Thème Vert & Blanc Professionnel */
    :root { --company-green: #198754; }

    .bg-success { background-color: var(--company-green) !important; }
    .btn-success { background-color: var(--company-green) !important; border-color: var(--company-green) !important; transition: all 0.3s ease; }
    .btn-success:hover { background-color: #146c43 !important; transform: translateY(-2px); box-shadow: 0 5px 15px rgba(25,135,84,0.3) !important; }
    .text-success { color: var(--company-green) !important; }
    .border-success-subtle { border-color: #d1e7dd !important; }
    
    .form-control, .form-select {
        border-radius: 10px;
        padding: 12px 15px;
        border: 1px solid #dee2e6;
    }

    .form-control:focus, .form-select:focus {
        border-color: var(--company-green);
        box-shadow: 0 0 0 0.25rem rgba(25, 135, 84, 0.1);
    }
</style>

<script>
    document.getElementById('editReservationForm').addEventListener('submit', function(e) {
        const hDebut = document.getElementById('heure_debut').value;
        const hFin = document.getElementById('heure_fin').value;
        
        // Seule validation restante : L'heure de fin doit être après l'heure de début
        if (hFin <= hDebut) {
            e.preventDefault();
            alert("❌ L'heure de fin doit être après l'heure de début.");
            return;
        }
    });
</script>
@endsection