@extends('layouts.principal')

@section('title', 'Ajouter une Entité')

@section('content')
<div class="container-fluid py-4">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card border-0 shadow-lg rounded-4">
                <div class="card-header bg-white border-bottom py-3">
                    <h5 class="fw-bold mb-0 text-primary"><i class="bi bi-building-add me-2"></i>Nouvelle Entité</h5>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('entites.store') }}" method="POST">
                        @csrf
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold text-dark">Nom de l'Entité</label>
                            <input type="text" name="nom" class="form-control" placeholder="ex: Siège Social FCPB" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold text-dark">Adresse Physique</label>
                            <textarea name="adresse" class="form-control" rows="3" placeholder="Localisation précise du site..."></textarea>
                        </div>

                        <div class="mt-4 pt-3 border-top d-flex justify-content-end gap-2">
                            <a href="{{ route('entites.index') }}" class="btn btn-light rounded-pill px-4">Annuler</a>
                            <button type="submit" class="btn btn-primary rounded-pill px-4 shadow">Enregistrer l'Entité</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection