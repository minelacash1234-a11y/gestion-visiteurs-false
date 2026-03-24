@extends('layouts.principal')

@section('title', 'Ajouter un Service')

@push('styles')
{{-- Chargement des styles locaux --}}
<link href="{{ asset('css/select2.min.css') }}" rel="stylesheet" />
<style>
    .form-select:focus, .form-control:focus {
        border-color: #198754;
        box-shadow: 0 0 0 0.25rem rgba(25, 135, 84, 0.25);
    }
    /* Style personnalisé Select2 */
    .select2-container--default .select2-selection--single {
        border: 1px solid #dee2e6;
        border-radius: 0.5rem;
        height: 38px;
        padding-top: 4px;
    }
    .select2-dropdown {
        border: 1px solid #198754;
        border-radius: 0.5rem;
    }
    .select2-results__option--highlighted[aria-selected] {
        background-color: #198754 !important;
    }
</style>
@endpush

@section('contenu') {{-- Corrigé : 'contenu' au lieu de 'content' pour correspondre à votre layout --}}
<div class="container-fluid py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card border-0 shadow-lg rounded-4">
                <div class="card-header bg-white border-bottom py-3">
                    <h5 class="fw-bold mb-0 text-success">
                        <i class="bi bi-plus-circle me-2"></i>Nouveau Service
                    </h5>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('services.store') }}" method="POST">
                        @csrf
                        
                        <div class="row g-4">
                            {{-- 1. Sélection Direction --}}
                            <div class="col-md-12">
                                <label class="form-label fw-bold">Direction Parente <span class="text-danger">*</span></label>
                                <select name="direction_id" id="direction_id" class="form-select @error('direction_id') is-invalid @enderror" required>
                                    <option value="">Sélectionnez une direction...</option>
                                    @foreach($directions as $direction)
                                        <option value="{{ $direction->id }}" {{ old('direction_id') == $direction->id ? 'selected' : '' }}>
                                            {{ $direction->nom }} ({{ $direction->entite->nom ?? 'Entité FCPB' }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('direction_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- 2. Nom du Service --}}
                            <div class="col-md-12">
                                <label class="form-label fw-bold">Nom du Service <span class="text-danger">*</span></label>
                                <input type="text" name="nom" class="form-control @error('nom') is-invalid @enderror" 
                                       placeholder="ex: Service Informatique" value="{{ old('nom') }}" required>
                                @error('nom')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- 3. Sélection du Responsable avec RECHERCHE --}}
                            <div class="col-md-12">
                                <label class="form-label fw-bold">Responsable (Chef de Service)</label>
                                <select name="agent_id" id="agent_id" class="form-control @error('agent_id') is-invalid @enderror">
                                    <option value="">-- Rechercher un agent (Nom ou Matricule) --</option>
                                    @foreach($agents as $agent)
                                        <option value="{{ $agent->id }}" {{ old('agent_id') == $agent->id ? 'selected' : '' }}>
                                            {{ $agent->nom_complet }} ({{ $agent->matricule }})
                                        </option>
                                    @endforeach
                                </select>
                                <div class="form-text text-muted small mt-2">
                                    <i class="bi bi-info-circle me-1"></i> Si l'agent n'existe pas encore, laissez vide et modifiez le service plus tard.
                                </div>
                                @error('agent_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        {{-- Rappel de gestion automatique --}}
                        <div class="alert alert-success mt-4 border-0 bg-light shadow-sm">
                            <h6 class="fw-bold text-success mb-2 small"><i class="bi bi-clock me-1"></i> Rappel Horaires :</h6>
                            <ul class="x-small mb-0 text-muted">
                                <li>Notifications envoyées au responsable désigné.</li>
                                <li>Fermeture : Pause (12h30-13h30), Soir (après 16h00) et Weekends.</li>
                            </ul>
                        </div>

                        <div class="mt-4 pt-3 border-top d-flex justify-content-end gap-2">
                            <a href="{{ route('services.index') }}" class="btn btn-light rounded-pill px-4 border fw-bold">Annuler</a>
                            <button type="submit" class="btn btn-success text-white rounded-pill px-4 shadow-sm fw-bold">
                                <i class="bi bi-save me-2"></i>Enregistrer le Service
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
{{-- Chargement des scripts locaux --}}
<script src="{{ asset('js/jquery.min.js') }}"></script>
<script src="{{ asset('js/select2.min.js') }}"></script>

<script>
    $(document).ready(function() {
        // Recherche dynamique sur le responsable
        $('#agent_id').select2({
            placeholder: "🔍 Tapez un nom ou matricule...",
            allowClear: true,
            width: '100%'
        });

        // Recherche dynamique sur la direction
        $('#direction_id').select2({
            placeholder: "Sélectionnez une direction...",
            width: '100%'
        });
    });
</script>
@endpush