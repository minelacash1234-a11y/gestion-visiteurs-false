@extends('layouts.principal')

@section('title', 'Modifier la Direction')

@section('content')
<div class="container-fluid py-4">
    <div class="row justify-content-center">
        <div class="col-md-10 col-lg-8">
            
            {{-- En-tête avec titre et horloge --}}
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-body d-flex align-items-center justify-content-between p-3">
                    <h1 class="h3 fw-bold text-dark mb-0">Modifier la Direction</h1>
                    <div class="text-end">
                        <p class="small text-muted mb-0">{{ now()->translatedFormat('d M Y') }}</p>
                        <p class="small text-muted mb-0" id="digital-clock"></p>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
                {{-- Header coloré en vert FCPB --}}
                <div class="card-header bg-white border-0 pt-4 pb-0 px-4">
                    <h5 class="card-title fw-bold text-success text-uppercase mb-0">
                        <i class="bi bi-pencil-square me-2"></i>{{ $direction->nom }}
                    </h5>
                </div>

                <div class="card-body p-4">
                    <form action="{{ route('directions.update', $direction->id) }}" method="POST">
                        @csrf 
                        @method('PUT')
                        
                        <div class="row g-4">
                            {{-- 1. Entité de rattachement --}}
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Entité de rattachement</label>
                                <select name="entite_id" class="form-select select2 @error('entite_id') is-invalid @enderror" required>
                                    @foreach($entites as $entite)
                                        <option value="{{ $entite->id }}" {{ (old('entite_id', $direction->entite_id) == $entite->id) ? 'selected' : '' }}>
                                            {{ $entite->nom }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('entite_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            {{-- 2. Nom de la Direction --}}
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Nom de la Direction</label>
                                <input type="text" name="nom" class="form-control @error('nom') is-invalid @enderror" 
                                       value="{{ old('nom', $direction->nom) }}" required>
                                @error('nom') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            {{-- 3. Nom du Directeur (Corrigé selon Tinker) --}}
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Nom du Directeur</label>
                                <input type="text" name="chef_direction_nom" class="form-control @error('chef_direction_nom') is-invalid @enderror" 
                                       value="{{ old('chef_direction_nom', $direction->chef_direction_nom) }}">
                                @error('chef_direction_nom') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            {{-- 4. Email du Directeur (Corrigé selon Tinker) --}}
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Email du Chef/Directeur</label>
                                <input type="email" name="chef_direction_email" class="form-control @error('chef_direction_email') is-invalid @enderror" 
                                       value="{{ old('chef_direction_email', $direction->chef_direction_email) }}">
                                @error('chef_direction_email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            {{-- 5. Étage --}}
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Étage</label>
                                <input type="text" name="etage" class="form-control @error('etage') is-invalid @enderror" 
                                       value="{{ old('etage', $direction->etage) }}">
                                @error('etage') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            {{-- 6. Nom du Bureau (Corrigé selon Tinker) --}}
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Nom du Bureau</label>
                                <input type="text" name="bureau_nom" class="form-control @error('bureau_nom') is-invalid @enderror" 
                                       value="{{ old('bureau_nom', $direction->bureau_nom) }}">
                                @error('bureau_nom') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        {{-- Actions : Bouton Retour et Bouton Mettre à jour --}}
                        <div class="mt-5 d-flex justify-content-end gap-3 border-top pt-3">
                            {{-- REMPLACÉ : Annuler -> Retour --}}
                            <a href="{{ route('directions.index') }}" class="btn btn-outline-secondary rounded-pill px-4 fw-bold">
                                <i class="bi bi-arrow-left-circle me-2"></i>Retour
                            </a>
                            
                            {{-- Bouton mis aux couleurs FCPB --}}
                            <button type="submit" class="btn rounded-pill px-4 fw-bold shadow text-white" 
                                    style="background-color: #2d8a42; border-color: #2d8a42;">
                                <i class="bi bi-check-circle me-2"></i>Mettre à jour
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function updateClock() {
        const now = new Date();
        const hours = String(now.getHours()).padStart(2, '0');
        const minutes = String(now.getMinutes()).padStart(2, '0');
        const seconds = String(now.getSeconds()).padStart(2, '0');
        const clockElement = document.getElementById('digital-clock');
        if(clockElement) clockElement.textContent = `${hours}:${minutes}:${seconds}`;
    }
    setInterval(updateClock, 1000);
    updateClock();
</script>

<style>
    .form-control, .form-select { border-radius: 50px; padding-left: 1.2rem; }
    .form-control:focus { 
        border-color: #2d8a42; 
        box-shadow: 0 0 0 0.25rem rgba(45, 138, 66, 0.25); 
    }
    
    /* Effet hover sur le bouton Vert FCPB */
    .btn[style*="background-color: #2d8a42"]:hover {
        background-color: #246e35 !important;
        border-color: #246e35 !important;
        color: white !important;
    }
</style>
@endsection