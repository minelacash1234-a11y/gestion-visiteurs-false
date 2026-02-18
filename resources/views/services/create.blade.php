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
                    {{-- L'attribut method="POST" est crucial pour éviter l'erreur 405 --}}
                    <form action="{{ route('services.store') }}" method="POST">
                        @csrf
                        
                        <div class="row g-3">
                            {{-- Sélection Direction --}}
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

                            {{-- Nom du Service --}}
                            <div class="col-md-12">
                                <label class="form-label fw-bold">Nom du Service <span class="text-danger">*</span></label>
                                <input type="text" name="nom" class="form-control @error('nom') is-invalid @enderror" 
                                       placeholder="ex: Service Informatique" value="{{ old('nom') }}" required>
                                @error('nom')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Infos Chef de Service --}}
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Nom du Chef de Service</label>
                                <input type="text" name="chef_service_nom" class="form-control" 
                                       placeholder="Nom complet" value="{{ old('chef_service_nom') }}">
                            </div>
                            
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Email du Chef (pour notifications)</label>
                                <input type="email" name="chef_service_email" class="form-control @error('chef_service_email') is-invalid @enderror" 
                                       placeholder="email@fcpb.bf" value="{{ old('chef_service_email') }}">
                                <small class="text-muted">Utilisé pour envoyer le fichier : <strong>rendez_vous_notification.blade.php</strong> [cite: 2026-02-09]</small>
                                @error('chef_service_email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold">Téléphone du Chef</label>
                                <input type="text" name="chef_service_telephone" class="form-control" value="{{ old('chef_service_telephone') }}">
                            </div>

                            {{-- Localisation --}}
                            <div class="col-md-3">
                                <label class="form-label fw-bold">Nom du Bureau</label>
                                <input type="text" name="bureau_nom" class="form-control" placeholder="ex: Bureau 10" value="{{ old('bureau_nom') }}">
                            </div>
                            
                            <div class="col-md-3">
                                <label class="form-label fw-bold">Étage</label>
                                <select name="etage" class="form-select">
                                    <option value="RDC" {{ old('etage') == 'RDC' ? 'selected' : '' }}>RDC</option>
                                    <option value="1er étage" {{ old('etage') == '1er étage' ? 'selected' : '' }}>1er étage</option>
                                    <option value="2ème étage" {{ old('etage') == '2ème étage' ? 'selected' : '' }}>2ème étage</option>
                                    <option value="3ème étage" {{ old('etage') == '3ème étage' ? 'selected' : '' }}>3ème étage</option>
                                </select>
                            </div>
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