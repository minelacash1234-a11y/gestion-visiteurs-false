@extends('layouts.principal')

@section('title', 'Diffuser une Vigilance')

@section('content')
<div class="container-fluid py-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            {{-- Affichage des erreurs de validation --}}
            @if ($errors->any())
                <div class="alert alert-danger border-0 shadow-sm mb-4 rounded-4 text-white bg-danger animate__animated animate__shakeX">
                    <div class="d-flex align-items-center mb-2">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>
                        <span class="fw-bold">Veuillez corriger les erreurs suivantes :</span>
                    </div>
                    <ul class="mb-0 small">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="card shadow-sm border-0 rounded-4 overflow-hidden">
                <div class="card-header bg-white py-3 border-bottom">
                    <div class="d-flex align-items-center">
                        <div class="icon-box bg-success-subtle text-success rounded-3 p-2 me-3" style="background-color: rgba(45, 138, 66, 0.1) !important;">
                            <i class="bi bi-megaphone-fill fs-4"></i>
                        </div>
                        <div>
                            <h5 class="mb-0 fw-bold text-dark">Communication de Sécurité - FCPB</h5>
                            <p class="text-muted small mb-0">Informez le personnel sans provoquer de panique inutile.</p>
                        </div>
                    </div>
                </div>
                <div class="card-body p-4">
                    {{-- Ajout de l'ID pour le script anti-doublon --}}
                    <form action="{{ route('alertes.store') }}" method="POST" id="formAlerte">
                        @csrf
                        
                        <div class="row g-4">
                            {{-- Nature de l'intervention --}}
                            <div class="col-md-6">
                                <label class="form-label fw-bold small text-uppercase">Nature de l'intervention</label>
                                <select name="nature_intervention" class="form-select border-2 @error('nature_intervention') is-invalid @enderror" required>
                                    <option value="" disabled selected>Choisir une option...</option>
                                    <option value="travaux" {{ old('nature_intervention') == 'travaux' ? 'selected' : '' }}>🚧 Travaux de maintenance</option>
                                    <option value="maintenance" {{ old('nature_intervention') == 'maintenance' ? 'selected' : '' }}>🛠️ Maintenance technique</option>
                                    <option value="exercice" {{ old('nature_intervention') == 'exercice' ? 'selected' : '' }}>🔔 Exercice de sécurité (Test)</option>
                                    <option value="danger_modere" {{ old('nature_intervention') == 'danger_modere' ? 'selected' : '' }}>⚠️ Vigilance (Situation inhabituelle)</option>
                                </select>
                                @error('nature_intervention') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            {{-- Périmètre / Salle --}}
                            <div class="col-md-6">
                                <label class="form-label fw-bold small text-uppercase">Périmètre concerné</label>
                                <select name="perimetre_concerne" id="select-perimetre" class="form-select border-2 @error('perimetre_concerne') is-invalid @enderror">
                                    <option value="global">Ensemble du bâtiment (Global)</option>
                                    @foreach($salles as $salle)
                                        <option value="{{ $salle->id }}" {{ old('perimetre_concerne') == $salle->id ? 'selected' : '' }}>
                                            📍 {{ $salle->nom }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('perimetre_concerne') <div class="invalid-feedback small">{{ $message }}</div> @enderror
                            </div>

                            {{-- Objet du message --}}
                            <div class="col-12">
                                <label class="form-label fw-bold small text-uppercase">Objet du message (Titre)</label>
                                <input type="text" name="objet_message" class="form-control border-2 @error('objet_message') is-invalid @enderror" 
                                       value="{{ old('objet_message') }}" placeholder="Ex: Maintenance de la climatisation" required>
                                @error('objet_message') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            {{-- Détails --}}
                            <div class="col-12">
                                <label class="form-label fw-bold small text-uppercase">Détails et instructions</label>
                                <textarea name="details" class="form-control border-2 @error('details') is-invalid @enderror" rows="4" 
                                          placeholder="Précisez les consignes précises pour les agents..." required>{{ old('details') }}</textarea>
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
                                        <input class="form-check-input" type="checkbox" name="force_urgence" id="forceUrgence" value="1" {{ old('force_urgence') ? 'checked' : '' }}>
                                        <label class="form-check-label fw-bold text-danger" for="forceUrgence">
                                            ⚠️ Forcer l'envoi (Urgence critique / Hors horaires)
                                        </label>
                                        <div class="form-text small text-muted">Cochez cette case si l'alerte doit être diffusée malgré les restrictions horaires (12h30-13h30 / 16h-08h).</div>
                                    </div>
                                </div>
                            </div>

                            {{-- Boutons --}}
                            <div class="col-12 d-flex justify-content-between align-items-center mt-4">
                                <a href="{{ route('alertes.index') }}" class="btn btn-link text-decoration-none text-muted p-0">
                                    <i class="bi bi-arrow-left me-1"></i> Annuler et retourner au journal
                                </a>
                                <button type="submit" id="btnSubmit" class="btn btn-success px-5 py-2 fw-bold shadow-sm rounded-pill">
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
    
    :root { --fcpb-green: #2d8a42; }

    .btn-success {
        background-color: var(--fcpb-green) !important;
        border-color: var(--fcpb-green) !important;
    }

    .btn-success:hover {
        background-color: #246e34 !important;
        filter: brightness(1.1);
    }

    .select2-container--bootstrap-5 .select2-selection {
        border: 2px solid #dee2e6 !important;
        border-radius: 0.5rem !important;
        min-height: calc(3rem + 2px) !important;
    }
    
    .select2-container--bootstrap-5.select2-container--focus .select2-selection {
        border-color: var(--fcpb-green) !important;
        box-shadow: 0 0 0 0.25rem rgba(45, 138, 66, 0.25) !important;
    }

    .custom-switch-green:checked {
        background-color: var(--fcpb-green) !important;
        border-color: var(--fcpb-green) !important;
    }
</style>
@endpush

@push('scripts')
<script src="{{ asset('js/jquery-3.7.1.min.js') }}"></script>
<script src="{{ asset('js/select2.min.js') }}"></script>
<script>
    $(document).ready(function() {
        // Initialisation Select2
        $('#select-perimetre').select2({
            theme: 'bootstrap-5',
            placeholder: "Rechercher une salle ou zone...",
            width: '100%',
            allowClear: true
        });

        // SECURITÉ ANTI-DOUBLON : Désactive le bouton après le clic
        $('#formAlerte').on('submit', function() {
            const btn = $('#btnSubmit');
            btn.prop('disabled', true);
            btn.html('<span class="spinner-border spinner-border-sm me-2"></span> Diffusion...');
        });
    });
</script>
@endpush
@endsection