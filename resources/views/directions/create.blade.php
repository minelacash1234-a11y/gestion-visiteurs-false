@extends('layouts.principal')

@section('title', 'Créer une Direction')

@section('content')
<div class="container-fluid py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card border-0 shadow-lg rounded-4">
                <div class="card-header bg-white py-3 border-bottom text-primary fw-bold">
                    <i class="bi bi-diagram-3 me-2"></i>Ajouter une nouvelle Direction
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('directions.store') }}" method="POST">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Entité de rattachement</label>
                                <select name="entite_id" class="form-select select2" required>
                                    <option value="">Choisir l'entité...</option>
                                    @foreach($entites as $entite)
                                        <option value="{{ $entite->id }}">{{ $entite->nom }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Nom de la Direction</label>
                                <input type="text" name="nom" class="form-control" placeholder="ex: Direction Financière" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Nom du Directeur</label>
                                <input type="text" name="chef_direction_nom" class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Email du Directeur</label>
                                <input type="email" name="chef_direction_email" class="form-control" placeholder="directeur@fcpb.bf">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Étage</label>
                                <input type="text" name="etage" class="form-control" placeholder="ex: 2ème étage">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Nom du Bureau</label>
                                <input type="text" name="bureau_nom" class="form-control" placeholder="ex: Bureau D204">
                            </div>
                        </div>
                        <div class="mt-4 d-flex justify-content-end gap-2">
                            <a href="{{ route('directions.index') }}" class="btn btn-light rounded-pill px-4">Annuler</a>
                            <button type="submit" class="btn btn-primary rounded-pill px-4">Enregistrer</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection