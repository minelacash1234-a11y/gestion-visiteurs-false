@extends('layouts.principal')

@section('title', 'Ajouter un Service')

@section('content')
<div class="container-fluid py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card border-0 shadow-lg rounded-4">
                <div class="card-header bg-white border-bottom py-3">
                    <h5 class="fw-bold mb-0 text-primary"><i class="bi bi-plus-circle me-2"></i>Nouveau Service</h5>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('services.store') }}" method="POST">
                        @csrf
                        
                        <div class="row g-4">
                            {{-- 1. Sélection Direction --}}
                            <div class="col-md-12">
                                <label class="form-label fw-bold">Direction Parente <span class="text-danger">*</span></label>
                                <select name="direction_id" class="form-select @error('direction_id') is-invalid @enderror" required>
                                    <option value="">Sélectionnez une direction...</option>
                                    @foreach($directions as $direction)
                                        <option value="{{ $direction->id }}" {{ old('direction_id') == $direction->id ? 'selected' : '' }}>
                                            {{ $direction->nom }} ({{ $direction->entite->nom ?? 'Entité inconnue' }})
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

                            {{-- 3. Sélection du Responsable (Chef de Service) --}}
                            <div class="col-md-12">
                                <label class="form-label fw-bold">Responsable (Chef de Service) <span class="text-danger">*</span></label>
                                <select name="agent_id" class="form-select @error('agent_id') is-invalid @enderror" required>
                                    <option value="">Choisir l'agent responsable de ce service...</option>
                                    @foreach($agents as $agent)
                                        <option value="{{ $agent->id }}" {{ old('agent_id') == $agent->id ? 'selected' : '' }}>
                                            {{ $agent->nom_complet }} ({{ $agent->matricule }})
                                        </option>
                                    @endforeach
                                </select>
                                <div class="form-text text-muted">
                                    <i class="bi bi-info-circle me-1"></i> Les informations de contact, bureau et étage seront récupérées automatiquement depuis le profil de l'agent.
                                </div>
                                @error('agent_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        {{-- Rappel de gestion automatique --}}
                        <div class="alert alert-info mt-4 border-0 bg-light">
                            <small class="d-block mb-1"><strong>Note de gestion :</strong></small>
                            <ul class="small mb-0">
                                <li>L'email de l'agent choisi recevra les fichiers <code>rendez_vous_notification.blade.php</code> [cite: 2026-02-09].</li>
                                <li>Les rendez-vous seront automatiquement restreints aux horaires de travail (hors 12h30-13h30, après 16h00 et weekends) [cite: 2026-02-09].</li>
                            </ul>
                        </div>

                        <div class="mt-4 pt-3 border-top d-flex justify-content-end gap-2">
                            <a href="{{ route('services.index') }}" class="btn btn-light rounded-pill px-4">Annuler</a>
                            <button type="submit" class="btn btn-primary rounded-pill px-4 shadow-sm">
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