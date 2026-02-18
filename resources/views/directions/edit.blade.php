@extends('layouts.principal')

@section('title', 'Modifier la Direction')

@section('content')
<div class="container-fluid py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card border-0 shadow rounded-4">
                <div class="card-body p-4">
                    <h5 class="fw-bold text-warning mb-4">Modifier : {{ $direction->nom }}</h5>
                    <form action="{{ route('directions.update', $direction->id) }}" method="POST">
                        @csrf @method('PUT')
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Entité</label>
                                <select name="entite_id" class="form-select select2">
                                    @foreach($entites as $entite)
                                        <option value="{{ $entite->id }}" {{ $direction->entite_id == $entite->id ? 'selected' : '' }}>
                                            {{ $entite->nom }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Email du Chef</label>
                                <input type="email" name="chef_direction_email" class="form-control" value="{{ $direction->chef_direction_email }}">
                            </div>
                            {{-- Ajoute ici les autres champs similaires au Create si nécessaire --}}
                        </div>
                        <div class="mt-4 text-end">
                            <button type="submit" class="btn btn-warning text-white rounded-pill px-4">Mettre à jour</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection