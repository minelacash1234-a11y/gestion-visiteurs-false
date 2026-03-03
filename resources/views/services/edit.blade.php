@extends('layouts.principal')

@section('title', 'Modifier le Service')

@section('contenu')
<div class="container-fluid py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card border-0 shadow-lg rounded-4">
                {{-- Header aux couleurs de l'entreprise --}}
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
                                <select name="direction_id" class="form-select border-success-subtle @error('direction_id') is-invalid @enderror" required>
                                    @foreach($directions as $direction)
                                        <option value="{{ $direction->id }}" {{ (old('direction_id', $service->direction_id) == $direction->id) ? 'selected' : '' }}>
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
                                <input type="text" name="nom" class="form-control border-success-subtle @error('nom') is-invalid @enderror" 
                                       value="{{ old('nom', $service->nom) }}" required>
                                @error('nom')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- 3. Sélection du Responsable --}}
                            <div class="col-md-12">
                                <label class="form-label fw-bold">Responsable (Chef de Service) <span class="text-danger">*</span></label>
                                <select name="agent_id" class="form-select border-success-subtle @error('agent_id') is-invalid @enderror" required>
                                    <option value="">Choisir l'agent responsable...</option>
                                    @foreach($agents as $agent)
                                        <option value="{{ $agent->id }}" {{ (old('agent_id', $service->agent_id) == $agent->id) ? 'selected' : '' }}>
                                            {{ $agent->nom_complet }} ({{ $agent->matricule }})
                                        </option>
                                    @endforeach
                                </select>
                                <div class="form-text text-success small fw-bold">
                                    <i class="bi bi-info-circle me-1"></i> Les informations de contact seront liées au profil de l'agent.
                                </div>
                                @error('agent_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        {{-- Rappel de gestion automatique (Design Vert & Blanc) --}}
                        <div class="alert bg-light mt-4 border-0 border-start border-success border-5 rounded-3 shadow-sm">
                            <h6 class="fw-bold text-success mb-2">
                                <i class="bi bi-gear-fill me-1"></i> Note de mise à jour :
                            </h6>
                            <ul class="small mb-0 text-dark fw-medium">
                                <li>L'agent recevra ses alertes via le fichier <code>rendez_vous_notification.blade.php</code>.</li>
                                <li>Respect strict des horaires : Fermé 12h30-13h30, après 16h00 et weekends.</li>
                                <li>La numérotation des nouvelles visites reprendra selon la règle FCPB (débutant par 1).</li>
                            </ul>
                        </div>

                        {{-- Actions --}}
                        <div class="mt-4 pt-3 border-top d-flex justify-content-end gap-2">
                            <a href="{{ route('services.index') }}" class="btn btn-light rounded-pill px-4 border fw-bold">Annuler</a>
                            <button type="submit" class="btn btn-success text-white rounded-pill px-4 shadow-sm fw-bold">
                                <i class="bi bi-check-circle me-2"></i>Mettre à jour le Service
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .form-select:focus, .form-control:focus {
        border-color: #198754;
        box-shadow: 0 0 0 0.25rem rgba(25, 135, 84, 0.25);
    }
    .btn-success {
        background-color: #198754 !important;
        border-color: #198754 !important;
    }
    .btn-success:hover {
        background-color: #146c43 !important;
    }
</style>
@endsection