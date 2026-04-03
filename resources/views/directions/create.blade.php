@extends('layouts.principal')

@section('title', 'Créer une Direction')

@section('content')
<div class="container-fluid py-4">
    <div class="row justify-content-center">
        <div class="col-md-10 col-lg-8">
            
            {{-- En-tête de page --}}
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-body d-flex align-items-center justify-content-between p-3">
                    <h1 class="h3 fw-bold text-dark mb-0">Configuration Structure</h1>
                    <div class="text-end">
                        <p class="small text-muted mb-0">{{ now()->translatedFormat('d M Y') }}</p>
                        <p class="small text-muted mb-0" id="digital-clock"></p>
                    </div>
                </div>
            </div>

            {{-- Formulaire de création --}}
            <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
                <div class="card-header bg-white border-0 pt-4 pb-0 px-4">
                    <h5 class="card-title fw-bold text-success text-uppercase mb-0">
                        <i class="bi bi-diagram-3 me-2"></i>Ajouter une nouvelle Direction
                    </h5>
                </div>
                
                <div class="card-body p-4">
                    <form action="{{ route('directions.store') }}" method="POST">
                        @csrf
                        
                        <div class="row g-4">
                            {{-- 1. Entité de rattachement --}}
                            <div class="col-md-6">
                                <label for="entite_id" class="form-label fw-bold text-dark">Entité de rattachement</label>
                                <select name="entite_id" id="entite_id" class="form-select select2-search @error('entite_id') is-invalid @enderror" required>
                                    <option value="">Choisir l'entité...</option>
                                    @foreach($entites as $entite)
                                        <option value="{{ $entite->id }}" {{ old('entite_id') == $entite->id ? 'selected' : '' }}>
                                            {{ $entite->nom }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('entite_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- 2. Nom de la Direction --}}
                            <div class="col-md-6">
                                <label for="nom" class="form-label fw-bold text-dark">Nom de la Direction</label>
                                <input type="text" name="nom" id="nom" class="form-control @error('nom') is-invalid @enderror" 
                                       value="{{ old('nom') }}" placeholder="ex: Direction Financière" required>
                                @error('nom')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- 3. Nom du Directeur --}}
                            <div class="col-md-6">
                                <label for="nom_directeur" class="form-label fw-bold text-dark">Nom du Directeur/Directrice</label>
                                <input type="text" name="nom_directeur" id="nom_directeur" class="form-control @error('nom_directeur') is-invalid @enderror" 
                                       value="{{ old('nom_directeur') }}" placeholder="ex: Jean Dupont">
                                @error('nom_directeur')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- 4. Email du Directeur --}}
                            <div class="col-md-6">
                                <label for="email_directeur" class="form-label fw-bold text-dark">Email du Chef(fe)/Directeur(Directrice)</label>
                                <input type="email" name="email_directeur" id="email_directeur" class="form-control @error('email_directeur') is-invalid @enderror" 
                                       value="{{ old('email_directeur') }}" placeholder="directeur@fcpb.bf">
                                @error('email_directeur')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- 5. Étage --}}
                            <div class="col-md-6">
                                <label for="etage" class="form-label fw-bold text-dark">Étage</label>
                                <input type="text" name="etage" id="etage" class="form-control @error('etage') is-invalid @enderror" 
                                       value="{{ old('etage') }}" placeholder="ex: 2ème étage">
                                @error('etage')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- 6. Nom du Bureau --}}
                            <div class="col-md-6">
                                <label for="bureau" class="form-label fw-bold text-dark">Nom du Bureau</label>
                                <input type="text" name="bureau" id="bureau" class="form-control @error('bureau') is-invalid @enderror" 
                                       value="{{ old('bureau') }}" placeholder="ex: Bureau D204">
                                @error('bureau')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        {{-- Zone d'actions --}}
                        <div class="d-flex justify-content-end gap-3 mt-5 pt-3 border-top">
                            {{-- Bouton Annuler mis à jour --}}
                            <a href="{{ route('directions.index') }}" class="btn btn-outline-secondary rounded-pill px-4 fw-bold">
                                <i class="bi bi-x-circle me-2"></i>Annuler
                            </a>
                            <button type="submit" class="btn btn-success rounded-pill px-4 fw-bold shadow">
                                <i class="bi bi-check-lg me-2"></i>Enregistrer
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
        document.getElementById('digital-clock').textContent = now.toLocaleTimeString('fr-FR');
    }
    setInterval(updateClock, 1000);
    updateClock();
</script>

<style>
    .form-control, .form-select { border-radius: 50px; padding-left: 1.2rem; }
    .form-control:focus, .form-select:focus { border-color: #2d8a42; box-shadow: 0 0 0 0.25rem rgba(45, 138, 66, 0.25); }
</style>
@endsection