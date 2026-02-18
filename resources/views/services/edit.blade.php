@extends('layouts.principal')

@section('title', 'Modifier le Service')

@section('content')
<div class="container-fluid py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card border-0 shadow-lg rounded-4">
                <div class="card-header bg-white border-bottom py-3">
                    <h5 class="fw-bold mb-0 text-warning"><i class="bi bi-pencil-square me-2"></i>Modifier : {{ $service->nom }}</h5>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('services.update', $service->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="row g-3">
                            <div class="col-md-12">
                                <label class="form-label fw-bold">Direction Parente</label>
                                <select name="direction_id" class="form-select select2" required>
                                    @foreach($directions as $direction)
                                        <option value="{{ $direction->id }}" {{ $service->direction_id == $direction->id ? 'selected' : '' }}>
                                            {{ $direction->nom }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-12">
                                <label class="form-label fw-bold">Nom du Service</label>
                                <input type="text" name="nom" class="form-control" value="{{ $service->nom }}" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold">Nom du Chef</label>
                                <input type="text" name="chef_service_nom" class="form-control" value="{{ $service->chef_service_nom }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Email du Chef</label>
                                <input type="email" name="chef_service_email" class="form-control" value="{{ $service->chef_service_email }}">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold">Bureau</label>
                                <input type="text" name="bureau_nom" class="form-control" value="{{ $service->bureau_nom }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Étage</label>
                                <input type="text" name="etage" class="form-control" value="{{ $service->etage }}">
                            </div>
                        </div>

                        <div class="mt-4 pt-3 border-top d-flex justify-content-end gap-2">
                            <a href="{{ route('services.index') }}" class="btn btn-light rounded-pill px-4">Annuler</a>
                            <button type="submit" class="btn btn-warning text-white rounded-pill px-4">Mettre à jour</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection