@extends('layouts.principal')

@section('title', 'Diffuser une Vigilance')

@section('content')
<div class="container-fluid py-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            {{-- Affichage des erreurs de validation --}}
            @if ($errors->any())
                <div class="alert alert-danger border-0 shadow-sm mb-4 rounded-4 text-white bg-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="card shadow-sm border-0 rounded-4 overflow-hidden">
                <div class="card-header bg-white py-3 border-bottom">
                    <div class="d-flex align-items-center">
                        {{-- Icone passée en vert FCPB --}}
                        <div class="icon-box bg-success-subtle text-success rounded-3 p-2 me-3">
                            <i class="bi bi-megaphone-fill fs-4"></i>
                        </div>
                        <div>
                            <h5 class="mb-0 fw-bold">Communication de Sécurité - FCPB</h5>
                            <p class="text-muted small mb-0">Informez le personnel sans provoquer de panique inutile.</p>
                        </div>
                    </div>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('alertes.envoyer') }}" method="POST">
                        @csrf
                        
                        <div class="row g-4">
                            {{-- Nature de l'intervention --}}
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Nature de l'intervention</label>
                                <select name="nature_intervention" class="form-select border-2 @error('nature_intervention') is-invalid @enderror" required>
                                    <option value="" disabled selected>Choisir une option...</option>
                                    <option value="travaux" {{ old('nature_intervention') == 'travaux' ? 'selected' : '' }}>🚧 Travaux de maintenance</option>
                                    <option value="maintenance" {{ old('nature_intervention') == 'maintenance' ? 'selected' : '' }}>🛠️ Maintenance technique</option>
                                    <option value="exercice" {{ old('nature_intervention') == 'exercice' ? 'selected' : '' }}>🔔 Exercice de sécurité (Test)</option>
                                    <option value="danger_modere" {{ old('nature_intervention') == 'danger_modere' ? 'selected' : '' }}>⚠️ Vigilance (Situation inhabituelle)</option>
                                </select>
                                @error('nature_intervention') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            {{-- Périmètre / Salle (S'accorde avec le CSS Select2 ci-dessous) --}}
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Périmètre concerné</label>
                                <select name="perimetre_concerne" id="select-perimetre" class="form-select border-2">
                                    <option value="global">Ensemble du bâtiment (Global)</option>
                                    @foreach($salles as $salle)
                                        <option value="{{ $salle->id }}" {{ old('perimetre_concerne') == $salle->id ? 'selected' : '' }}>
                                            📍 {{ $salle->nom }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- Objet du message --}}
                            <div class="col-12">
                                <label class="form-label fw-bold">Objet du message (Titre)</label>
                                <input type="text" name="objet_message" class="form-control border-2 @error('objet_message') is-invalid @enderror" 
                                       value="{{ old('objet_message') }}" placeholder="Ex: Maintenance de la climatisation" required>
                                @error('objet_message') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            {{-- Détails --}}
                            <div class="col-12">
                                <label class="form-label fw-bold">Détails et instructions</label>
                                <textarea name="details" class="form-control border-2 @error('details') is-invalid @enderror" rows="4" 
                                          placeholder="Précisez les consignes pour les agents..." required>{{ old('details') }}</textarea>
                                @error('details') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            {{-- Options spéciales --}}
                            <div class="col-12">
                                <div class="p-3 bg-light rounded-4 border">
                                    <div class="form-check form-switch mb-3">
                                        <input class="form-check-input custom-switch-green" type="checkbox" name="notifier_email" id="emailSwitch" value="1" {{ old('notifier_email', '1') == '1' ? 'checked' : '' }}>
                                        <label class="form-check-label fw-bold" for="emailSwitch">
                                            Notifier tous les agents par Email immédiatement
                                        </label>
                                    </div>
                                    <div class="form-check form-switch mb-0">
                                        <input class="form-check-input" type="checkbox" name="force_urgence" id="forceUrgence" value="1">
                                        <label class="form-check-label fw-bold text-danger" for="forceUrgence">
                                            ⚠️ Forcer l'envoi (Urgence critique / Hors horaires)
                                        </label>
                                        <div class="form-text">Cochez cette case si l'alerte doit être diffusée hors service (16h-08h) ou en pause (12h30-13h30).</div>
                                    </div>
                                </div>
                            </div>

                            {{-- Boutons --}}
                            <div class="col-12 d-flex justify-content-between align-items-center mt-4">
                                <a href="{{ route('alertes.index') }}" class="btn btn-link text-decoration-none text-muted">
                                    <i class="bi bi-arrow-left me-1"></i> Retour au journal
                                </a>
                                {{-- Bouton vert FCPB --}}
                                <button type="submit" class="btn btn-success px-5 py-2 fw-bold shadow-sm rounded-pill">
                                    <i class="bi bi-send-fill me-2"></i> Diffuser la notification
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@push('styles')
<link rel="stylesheet" href="{{ asset('css/select2.min.css') }}">
<link rel="stylesheet" href="{{ asset('css/select2-bootstrap-5-theme.min.css') }}">
<style>
    .rounded-4 { border-radius: 1rem !important; }
    .border-2 { border-width: 2px !important; }
    
    /* Couleur primaire FCPB (Vert) */
    .text-success, .btn-success, .bg-success-subtle {
        --bs-success-rgb: 45, 138, 66; /* #2d8a42 */
    }
    
    .btn-success {
        background-color: #2d8a42 !important;
        border-color: #2d8a42 !important;
    }

    /* Style spécifique pour Select2 aux couleurs FCPB */
    .select2-container--bootstrap-5 .select2-selection {
        border: 2px solid #2d8a42 !important; /* Bordure verte FCPB */
        border-radius: 0.5rem !important;
        height: calc(3.5rem + 2px); /* Hauteur alignée sur vos inputs */
    }

    .select2-container--bootstrap-5 .select2-selection--single .select2-selection__rendered {
        line-height: 3.5rem !important;
        padding-left: 1rem !important;
    }

    /* Switch en vert quand activé */
    .custom-switch-green:checked {
        background-color: #2d8a42 !important;
        border-color: #2d8a42 !important;
    }
</style>
@endpush

@push('scripts')
<script src="{{ asset('js/jquery-3.7.1.min.js') }}"></script>
<script src="{{ asset('js/select2.min.js') }}"></script>
<script>
    $(document).ready(function() {
        $('#select-perimetre').select2({
            theme: 'bootstrap-5',
            placeholder: "Rechercher une salle...",
            width: '100%',
            dropdownParent: $('body')
        });
    });
</script>
@endpush
@endsection