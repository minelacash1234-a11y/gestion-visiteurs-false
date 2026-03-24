@extends('layouts.principal')

@section('title', 'Modifier le Service')

@push('styles')
{{-- Utilisation des fichiers locaux au lieu des CDN --}}
<link href="{{ asset('css/select2.min.css') }}" rel="stylesheet" />
<style>
    .form-select:focus, .form-control:focus {
        border-color: #198754;
        box-shadow: 0 0 0 0.25rem rgba(25, 135, 84, 0.25);
    }
    .btn-success {
        background-color: #198754 !important;
        border-color: #198754 !important;
    }
    /* Style personnalisé pour Select2 aux couleurs FCPB */
    .select2-container--default .select2-selection--single {
        border: 1px solid #dee2e6;
        border-radius: 0.5rem;
        height: 38px;
        padding-top: 4px;
    }
    .select2-dropdown {
        border: 1px solid #198754;
        border-radius: 0.5rem;
        z-index: 1060;
    }
    .select2-results__option--highlighted[aria-selected] {
        background-color: #198754 !important;
    }
</style>
@endpush

@section('contenu')
<div class="container-fluid py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card border-0 shadow-lg rounded-4">
                <div class="card-header bg-white border-bottom py-3">
                    <h5 class="fw-bold mb-0 text-success">
                        <i class="bi bi-pencil-square me-2"></i>Modifier : {{ $service->nom }}
                    </h5>
                </div>
                
                <div class="card-body p-4">
                    <form action="{{ route('services.update', $service->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="row g-4">
                            {{-- 1. Sélection Direction --}}
                            <div class="col-md-12">
                                <label class="form-label fw-bold">Direction Parente <span class="text-danger">*</span></label>
                                <select name="direction_id" id="direction_id" class="form-select @error('direction_id') is-invalid @enderror" required>
                                    @foreach($directions as $direction)
                                        <option value="{{ $direction->id }}" {{ (old('direction_id', $service->direction_id) == $direction->id) ? 'selected' : '' }}>
                                            {{ $direction->nom }} ({{ $direction->entite->nom ?? 'Entité FCPB' }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- 2. Nom du Service --}}
                            <div class="col-md-12">
                                <label class="form-label fw-bold">Nom du Service <span class="text-danger">*</span></label>
                                <input type="text" name="nom" class="form-control border-success-subtle @error('nom') is-invalid @enderror" 
                                       value="{{ old('nom', $service->nom) }}" required>
                            </div>

                            {{-- 3. Sélection du Responsable avec RECHERCHE LOCAL --}}
                            <div class="col-md-12">
                                <label class="form-label fw-bold">Responsable (Chef de Service)</label>
                                <select name="agent_id" id="agent_id" class="form-control @error('agent_id') is-invalid @enderror">
                                    <option value="">-- Rechercher un responsable --</option>
                                    @foreach($agents as $agent)
                                        <option value="{{ $agent->id }}" {{ (old('agent_id', $service->agent_id) == $agent->id) ? 'selected' : '' }}>
                                            {{ $agent->nom_complet }} ({{ $agent->matricule }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="mt-4 pt-3 border-top d-flex justify-content-end gap-2">
                            <a href="{{ route('services.index') }}" class="btn btn-light rounded-pill px-4 border fw-bold">Annuler</a>
                            <button type="submit" class="btn btn-success text-white rounded-pill px-4 shadow-sm fw-bold">
                                <i class="bi bi-check-circle me-2"></i>Mettre à jour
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
        // Initialisation avec les paramètres locaux
        $('#agent_id').select2({
            placeholder: "🔍 Recherche locale...",
            allowClear: true,
            width: '100%'
        });

        $('#direction_id').select2({
            width: '100%'
        });
    });
</script>
@endpush