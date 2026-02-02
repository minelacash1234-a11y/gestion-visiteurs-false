@extends('layouts.principal')

@section('title', 'Modifier le Badge - ' . $badge->code)

@section('contenu')
<div class="container-fluid py-4">
    {{-- 1️⃣ Fil d'Ariane --}}
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('tableau_de_bord.index') }}" class="text-decoration-none">Accueil</a></li>
            <li class="breadcrumb-item"><a href="{{ route('badges.index') }}" class="text-decoration-none">Stock des Badges</a></li>
            <li class="breadcrumb-item active" aria-current="page">Modifier le badge</li>
        </ol>
    </nav>

    <div class="row justify-content-center">
        <div class="col-lg-7">
            {{-- 2️⃣ Carte d'édition --}}
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="card-header bg-white border-0 py-3 border-bottom">
                    <div class="d-flex align-items-center">
                        <div class="bg-warning bg-opacity-10 p-2 rounded-3 me-3">
                            <i class="bi bi-pencil-square text-warning fs-4"></i>
                        </div>
                        <div>
                            <h5 class="mb-0 fw-bold">Modifier le badge : <span class="text-primary">{{ $badge->code }}</span></h5>
                            <small class="text-muted">Mise à jour des informations techniques et de l'état</small>
                        </div>
                    </div>
                </div>

                <div class="card-body p-4">
                    <form action="{{ route('badges.update', $badge->id) }}" method="POST">
                        @csrf
                        @method('PUT') {{-- Indispensable pour la mise à jour Laravel --}}

                        <div class="row">
                            {{-- Code du Badge --}}
                            <div class="col-md-6 mb-4">
                                <label for="code" class="form-label small fw-bold text-uppercase">Code du Badge</label>
                                <input type="text" name="code" id="code" 
                                       class="form-control @error('code') is-invalid @enderror" 
                                       value="{{ old('code', $badge->code) }}" required>
                                @error('code')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Type de Badge --}}
                            <div class="col-md-6 mb-4">
                                <label for="type" class="form-label small fw-bold text-uppercase">Catégorie</label>
                                <select name="type" id="type" class="form-select @error('type') is-invalid @enderror">
                                    <option value="visiteur" {{ old('type', $badge->type) == 'visiteur' ? 'selected' : '' }}>Visiteur</option>
                                    <option value="prestataire" {{ old('type', $badge->type) == 'prestataire' ? 'selected' : '' }}>Prestataire</option>
                                    <option value="vip" {{ old('type', $badge->type) == 'vip' ? 'selected' : '' }}>VIP</option>
                                </select>
                            </div>
                        </div>

                        {{-- Gestion du Statut --}}
                        <div class="mb-4">
                            <label class="form-label small fw-bold text-uppercase">État actuel du badge</label>
                            <div class="p-3 bg-light rounded-3 border">
                                @if($badge->statut === 'occupe')
                                    <div class="d-flex align-items-center text-warning">
                                        <i class="bi bi-exclamation-triangle-fill me-2"></i>
                                        <span class="small fw-bold">Ce badge est actuellement utilisé par un visiteur. Le statut ne peut pas être modifié manuellement.</span>
                                    </div>
                                    <input type="hidden" name="statut" value="occupe">
                                @else
                                    <div class="d-flex gap-3">
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="statut" id="s1" value="disponible" {{ $badge->statut == 'disponible' ? 'checked' : '' }}>
                                            <label class="form-check-label small" for="s1 text-success">Disponible</label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="statut" id="s2" value="perdu" {{ $badge->statut == 'perdu' ? 'checked' : '' }}>
                                            <label class="form-check-label small" for="s2 text-danger">Perdu</label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="statut" id="s3" value="defectueux" {{ $badge->statut == 'defectueux' ? 'checked' : '' }}>
                                            <label class="form-check-label small" for="s3 text-muted">Défectueux</label>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>

                        {{-- Description --}}
                        <div class="mb-4">
                            <label for="description" class="form-label small fw-bold text-uppercase">Notes complémentaires</label>
                            <textarea name="description" id="description" class="form-control" rows="3">{{ old('description', $badge->description) }}</textarea>
                        </div>

                        <hr class="my-4 opacity-25">

                        {{-- Actions --}}
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('badges.index') }}" class="btn btn-light rounded-pill px-4">Annuler</a>
                            <button type="submit" class="btn btn-primary rounded-pill px-5 shadow-sm">
                                <i class="bi bi-save me-2"></i>Mettre à jour
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .breadcrumb-item + .breadcrumb-item::before { content: "›"; font-size: 1.2rem; }
    .form-check-input:checked[value="disponible"] { background-color: #198754; border-color: #198754; }
    .form-check-input:checked[value="perdu"] { background-color: #dc3545; border-color: #dc3545; }
</style>
@endsection