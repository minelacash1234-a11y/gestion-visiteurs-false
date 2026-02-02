@extends('layouts.principal')

@section('title', 'Nouveau Badge - FCPB')

@section('contenu')
<div class="container-fluid py-4">
    {{-- 1️⃣ Fil d'Ariane (Breadcrumb) --}}
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('tableau_de_bord.index') }}" class="text-decoration-none">Accueil</a></li>
            <li class="breadcrumb-item"><a href="{{ route('badges.index') }}" class="text-decoration-none">Stock des Badges</a></li>
            <li class="breadcrumb-item active" aria-current="page">Ajouter un badge</li>
        </ol>
    </nav>

    <div class="row justify-content-center">
        <div class="col-lg-6">
            {{-- 2️⃣ Carte de formulaire --}}
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="card-header bg-white border-0 py-3">
                    <div class="d-flex align-items-center">
                        <div class="bg-primary bg-opacity-10 p-2 rounded-3 me-3">
                            <i class="bi bi-plus-circle-fill text-primary fs-4"></i>
                        </div>
                        <div>
                            <h5 class="mb-0 fw-bold">Enregistrer un nouveau badge</h5>
                            <small class="text-muted">Remplissez les informations pour ajouter au stock</small>
                        </div>
                    </div>
                </div>

                <div class="card-body p-4">
                    <form action="{{ route('badges.store') }}" method="POST">
                        @csrf

                        {{-- Champ Code du Badge --}}
                        <div class="mb-4">
                            <label for="code" class="form-label small fw-bold text-uppercase">Code du Badge <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i class="bi bi-qr-code-scan"></i></span>
                                <input type="text" 
                                       name="code" 
                                       id="code" 
                                       class="form-control border-start-0 @error('code') is-invalid @enderror" 
                                       placeholder="Ex: BDG-001" 
                                       value="{{ old('code') }}" 
                                       required>
                                @error('code')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="form-text small text-muted">L'identifiant unique gravé sur le badge physique.</div>
                        </div>

                        {{-- Champ Type de Badge --}}
                        <div class="mb-4">
                            <label for="type" class="form-label small fw-bold text-uppercase">Type de Badge <span class="text-danger">*</span></label>
                            <div class="row g-2">
                                <div class="col-md-4">
                                    <input type="radio" class="btn-check" name="type" id="type_visiteur" value="visiteur" {{ old('type', 'visiteur') == 'visiteur' ? 'checked' : '' }}>
                                    <label class="btn btn-outline-primary w-100 rounded-3 py-2" for="type_visiteur">
                                        <i class="bi bi-person me-2"></i>Visiteur
                                    </label>
                                </div>
                                <div class="col-md-4">
                                    <input type="radio" class="btn-check" name="type" id="type_prestataire" value="prestataire" {{ old('type') == 'prestataire' ? 'checked' : '' }}>
                                    <label class="btn btn-outline-primary w-100 rounded-3 py-2" for="type_prestataire">
                                        <i class="bi bi-tools me-2"></i>Presta.
                                    </label>
                                </div>
                                <div class="col-md-4">
                                    <input type="radio" class="btn-check" name="type" id="type_vip" value="vip" {{ old('type') == 'vip' ? 'checked' : '' }}>
                                    <label class="btn btn-outline-primary w-100 rounded-3 py-2" for="type_vip">
                                        <i class="bi bi-star me-2"></i>VIP
                                    </label>
                                </div>
                            </div>
                            @error('type')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Champ Description --}}
                        <div class="mb-4">
                            <label for="description" class="form-label small fw-bold text-uppercase">Description ou état</label>
                            <textarea name="description" 
                                      id="description" 
                                      class="form-control @error('description') is-invalid @enderror" 
                                      rows="3" 
                                      placeholder="Ex: Neuf avec cordon bleu, ou à remplacer prochainement...">{{ old('description') }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <hr class="my-4 text-muted opacity-25">

                        {{-- 3️⃣ Boutons d'action --}}
                        <div class="d-flex justify-content-between align-items-center">
                            <a href="{{ route('badges.index') }}" class="btn btn-light rounded-pill px-4">
                                <i class="bi bi-arrow-left me-2"></i>Retour
                            </a>
                            <button type="submit" class="btn btn-success rounded-pill px-5 shadow-sm">
                                <i class="bi bi-check-lg me-2"></i>Enregistrer le badge
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            {{-- 4️⃣ Aide / Rappel --}}
            <div class="mt-4 p-3 bg-light border border-dashed rounded-4">
                <div class="d-flex">
                    <i class="bi bi-info-circle text-primary fs-5 me-3"></i>
                    <p class="small text-muted mb-0">
                        <strong>Note :</strong> Une fois créé, le badge sera automatiquement marqué comme 
                        <span class="badge bg-success-subtle text-success border border-success px-2 rounded-pill">Disponible</span> 
                        et pourra être attribué immédiatement à un nouveau visiteur.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .breadcrumb-item + .breadcrumb-item::before { content: "›"; font-size: 1.2rem; line-height: 1; }
    .form-control:focus, .form-select:focus { border-color: #0d6efd; box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.1); }
    .btn-check:checked + .btn-outline-primary { background-color: #0d6efd; color: white; border-color: #0d6efd; }
    .border-dashed { border-style: dashed !important; }
</style>
@endsection