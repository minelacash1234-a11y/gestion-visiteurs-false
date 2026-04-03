@extends('layouts.principal')

@section('title', 'Gestion des Directions')

@section('contenu') 
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center border-bottom">
                    <div>
                        <h5 class="fw-bold text-dark mb-0">📑 Liste des Directions</h5>
                        <p class="text-muted small mb-0">Structure hiérarchique par entité</p>
                    </div>
                    {{-- Bouton modifié en vert FCPB --}}
                    <a href="{{ route('directions.create') }}" class="btn btn-success rounded-pill px-4 shadow-sm">
                        <i class="bi bi-plus-lg me-2"></i>Nouvelle Direction
                    </a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr class="text-uppercase text-secondary x-small fw-bolder">
                                    <th class="text-center" style="width: 50px;">#</th>
                                    <th>Direction</th>
                                    <th>Entité</th>
                                    <th>Directeur (Chef)</th>
                                    <th>Localisation</th>
                                    <th class="text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($directions as $direction)
                                <tr>
                                    <td class="text-center fw-bold text-muted">
                                        {{-- Numérotation à partir de 1 [cite: 2026-01-31] --}}
                                        {{ $loop->iteration }}
                                    </td>
                                    <td><span class="fw-bold text-dark">{{ $direction->nom }}</span></td>
                                    {{-- Badge modifié pour utiliser le texte vert --}}
                                    <td><span class="badge bg-light text-success border">{{ optional($direction->entite)->nom }}</span></td>
                                    <td>
                                        <div class="fw-bold small">{{ $direction->chef_direction_nom ?? 'Non défini' }}</div>
                                        <div class="text-muted x-small">
                                            <i class="bi bi-envelope me-1 text-success"></i>{{ $direction->chef_direction_email }}
                                        </div>
                                    </td>
                                    <td>
                                        <div class="d-flex flex-column">
                                            <span class="small text-dark" title="Étage">
                                                <i class="bi bi-layers text-success me-1"></i> 
                                                <small class="text-muted">Étage :</small> {{ $direction->etage ?? '0' }}
                                            </span>
                                            <span class="small text-dark" title="Local / Bâtiment">
                                                <i class="bi bi-building text-success me-1"></i> 
                                                <small class="text-muted">Réf :</small> {{ $direction->bureau_nom ?? 'N/A' }}
                                            </span>
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <div class="btn-group">
                                            {{-- Icône de modification en vert --}}
                                            <a href="{{ route('directions.edit', $direction->id) }}" class="btn btn-sm btn-outline-success border-0" title="Modifier">
                                                <i class="bi bi-pencil-square"></i>
                                            </a>
                                            <form action="{{ route('directions.destroy', $direction->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Attention : Cela supprimera aussi tous les services rattachés !')">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger border-0" title="Supprimer">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="text-center py-5">
                                        <div class="text-muted">
                                            <i class="bi bi-inbox display-4 d-block mb-2 text-success opacity-50"></i>
                                            Aucune direction enregistrée.
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .x-small { font-size: 0.75rem; }
    /* Ajustement pour correspondre aux couleurs institutionnelles [cite: 2026-02-26] */
    .btn-success { background-color: #2d8a42; border-color: #2d8a42; }
    .text-success { color: #2d8a42 !important; }
    .table-hover tbody tr:hover { background-color: rgba(45, 138, 66, 0.05); }
</style>
@endsection