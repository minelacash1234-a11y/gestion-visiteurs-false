@extends('layouts.principal')

@section('title', 'Modifier l\'Entité')

@section('content')
<div class="container-fluid py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white py-3 border-0">
                    <div class="d-flex align-items-center">
                        <a href="{{ route('entites.index') }}" class="btn btn-light rounded-circle me-3">
                            <i class="bi bi-arrow-left"></i>
                        </a>
                        <h5 class="mb-0 fw-bold text-dark">
                            <i class="bi bi-pencil-square me-2 text-warning"></i>Modifier l'Entité : {{ $entite->nom }}
                        </h5>
                    </div>
                </div>
                
                <div class="card-body">
                    <form action="{{ route('entites.update', $entite->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="row g-3">
                            {{-- Nom de l'entité --}}
                            <div class="col-md-12">
                                <label for="nom" class="form-label fw-bold small text-uppercase">Nom de l'Entité <span class="text-danger">*</span></label>
                                <input type="text" name="nom" id="nom" 
                                       class="form-control @error('nom') is-invalid @enderror" 
                                       value="{{ old('nom', $entite->nom) }}" required>
                                @error('nom')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Code / Sigle --}}
                            <div class="col-md-12">
                                <label for="code" class="form-label fw-bold small text-uppercase">Code / Sigle</label>
                                <input type="text" name="code" id="code" 
                                       class="form-control @error('code') is-invalid @enderror" 
                                       value="{{ old('code', $entite->code) }}" placeholder="Ex: DG, BNA, etc.">
                                @error('code')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Adresse --}}
                            <div class="col-md-12">
                                <label for="adresse" class="form-label fw-bold small text-uppercase">Adresse / Localisation</label>
                                <textarea name="adresse" id="adresse" rows="3" 
                                          class="form-control @error('adresse') is-invalid @enderror" 
                                          placeholder="Adresse complète du site...">{{ old('adresse', $entite->adresse) }}</textarea>
                                @error('adresse')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mt-4 pt-3 border-top text-end">
                            <a href="{{ route('entites.index') }}" class="btn btn-light rounded-pill px-4 me-2">Annuler</a>
                            <button type="submit" class="btn btn-primary rounded-pill px-4 shadow-sm">
                                <i class="bi bi-check-lg me-2"></i>Enregistrer les modifications
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection