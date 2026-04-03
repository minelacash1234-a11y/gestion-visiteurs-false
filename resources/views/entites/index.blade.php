@extends('layouts.principal')

@section('title', 'Gestion des Entités')

@section('contenu') {{-- Corrigé en 'contenu' pour la cohérence avec vos autres vues --}}
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center border-bottom">
                    <div>
                        <h5 class="fw-bold text-dark mb-0">🏢 Nos Entités / Agences</h5>
                        <p class="text-muted small mb-0">Définissez les sites principaux de l'organisation</p>
                    </div>
                    {{-- Bouton modifié en vert FCPB --}}
                    <a href="{{ route('entites.create') }}" class="btn btn-success rounded-pill px-4 shadow-sm">
                        <i class="bi bi-plus-lg me-2"></i>Nouvelle Entité
                    </a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr class="text-uppercase text-secondary x-small fw-bolder">
                                    <th class="text-center" style="width: 70px;">#</th>
                                    <th>Nom de l'Entité</th>
                                    <th>Localisation / Adresse</th>
                                    <th class="text-center">Directions rattachées</th>
                                    <th class="text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($entites as $entite)
                                <tr>
                                    <td class="text-center fw-bold text-muted">
                                        {{-- Numérotation à partir de 1 [cite: 2026-01-31] --}}
                                        {{ $loop->iteration }}
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            {{-- Avatar passé en vert --}}
                                            <div class="avatar avatar-sm text-success me-3 rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px; background-color: rgba(45, 138, 66, 0.1);">
                                                <i class="bi bi-building"></i>
                                            </div>
                                            <span class="fw-bold text-dark">{{ $entite->nom }}</span>
                                        </div>
                                    </td>
                                    <td>
                                        <i class="bi bi-geo-alt me-1 text-success"></i> {{ $entite->adresse ?? 'Adresse non spécifiée' }}
                                    </td>
                                    <td class="text-center">
                                        {{-- Badge modifié en vert --}}
                                        <span class="badge bg-success-subtle text-success border border-success rounded-pill px-3">
                                            {{ $entite->directions_count ?? $entite->directions->count() }} Directions
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <div class="btn-group">
                                            {{-- Icône de modification en vert --}}
                                            <a href="{{ route('entites.edit', $entite->id) }}" class="btn btn-outline-success btn-sm border-0" title="Modifier">
                                                <i class="bi bi-pencil-square"></i>
                                            </a>
                                            <form action="{{ route('entites.destroy', $entite->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Supprimer cette entité supprimera toutes ses directions et services rattachés. Continuer ?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-outline-danger btn-sm border-0" title="Supprimer">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="text-center py-5">
                                        <div class="text-muted">
                                            <i class="bi bi-inbox display-4 d-block mb-2 text-success opacity-25"></i>
                                            Aucune entité configurée.
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                {{-- Footer informatif avec rappel des horaires [cite: 2026-02-09] --}}
                <div class="card-footer bg-white border-0 py-3 text-center">
                    <small class="text-muted">
                        <i class="bi bi-clock-history me-1 text-success"></i> 
                        Horaires d'ouverture : 08h00 - 12h30 | 13h30 - 16h00
                    </small>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .x-small { font-size: 0.75rem; }
    /* Couleurs FCPB [cite: 2026-02-26] */
    .btn-success { background-color: #2d8a42 !important; border-color: #2d8a42 !important; }
    .text-success { color: #2d8a42 !important; }
    .bg-success-subtle { background-color: rgba(45, 138, 66, 0.1) !important; }
    .border-success { border-color: rgba(45, 138, 66, 0.3) !important; }
    .table-hover tbody tr:hover { background-color: rgba(45, 138, 66, 0.05); }
</style>
@endsection