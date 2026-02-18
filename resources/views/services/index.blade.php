@extends('layouts.principal')

@section('title', 'Gestion des Services')

@section('contenu') {{-- Corrigé : 'contenu' pour correspondre à votre layout standard --}}
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center border-bottom">
                    <div>
                        <h5 class="fw-bold text-dark mb-0">🏢 Liste des Services</h5>
                        <p class="text-muted small mb-0">Gérez les départements et les responsables</p>
                    </div>
                    <a href="{{ route('services.create') }}" class="btn btn-primary rounded-pill px-4 shadow-sm">
                        <i class="bi bi-plus-lg me-2"></i>Nouveau Service
                    </a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr class="text-uppercase text-secondary x-small fw-bolder">
                                    <th class="text-center" style="width: 50px;">#</th>
                                    <th>Service</th>
                                    <th>Direction / Entité</th>
                                    <th>Responsable (Chef)</th>
                                    <th>Localisation</th>
                                    <th class="text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($services as $service)
                                <tr>
                                    <td class="text-center fw-bold text-muted">
                                        {{-- La numérotation commence à 1 [cite: 2026-01-31] --}}
                                        {{ $loop->iteration }}
                                    </td>
                                    <td>
                                        <div class="fw-bold text-dark">{{ $service->nom }}</div>
                                    </td>
                                    <td>
                                        <div class="small fw-bold text-primary">{{ optional($service->direction)->nom }}</div>
                                        <div class="x-small text-muted text-uppercase">{{ optional($service->direction->entite)->nom }}</div>
                                    </td>
                                    <td>
                                        <div class="fw-bold small">{{ $service->chef_service_nom ?? 'Non défini' }}</div>
                                        <div class="text-muted x-small">
                                            <i class="bi bi-envelope me-1"></i>{{ $service->chef_service_email ?? 'Pas d\'email' }}
                                        </div>
                                    </td>
                                    <td>
                                        {{-- Précision de l'Étage et du Bureau avec badges distincts --}}
                                        <div class="d-flex flex-column gap-1">
                                            <span class="badge bg-light text-dark border-start border-primary border-3 text-start py-2">
                                                <i class="bi bi-layers text-primary me-2"></i>
                                                <small class="text-muted">ÉTAGE :</small> {{ $service->etage ?? 'RDC' }}
                                            </span>
                                            <span class="badge bg-light text-dark border-start border-success border-3 text-start py-2">
                                                <i class="bi bi-door-open text-success me-2"></i>
                                                <small class="text-muted">BUREAU :</small> {{ $service->bureau_nom ?? 'N/A' }}
                                            </span>
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <div class="btn-group shadow-sm rounded-pill overflow-hidden bg-white border">
                                            <a href="{{ route('services.edit', $service->id) }}" class="btn btn-white btn-sm px-3" title="Modifier">
                                                <i class="bi bi-pencil-square text-warning"></i>
                                            </a>
                                            <form action="{{ route('services.destroy', $service->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Supprimer ce service ?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-white btn-sm px-3 border-start" title="Supprimer">
                                                    <i class="bi bi-trash text-danger"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="text-center py-5 text-muted">
                                        <i class="bi bi-inbox display-1 opacity-25"></i>
                                        <p class="mt-3">Aucun service enregistré pour le moment.</p>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                {{-- Rappel des horaires de fermeture et pause déjeuner [cite: 2026-02-09] --}}
                <div class="card-footer bg-light-subtle border-0 py-3">
                    <div class="alert alert-info border-0 shadow-sm rounded-3 mb-0">
                        <i class="bi bi-clock-history me-2"></i>
                        <strong>Rappel de service :</strong> Aucun rendez-vous ne peut être pris entre **12h30 et 13h30**, après **16h00**, ou durant les weekends [cite: 2026-02-09].
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .x-small { font-size: 0.75rem; }
    .bg-light-subtle { background-color: #f8fafc; }
    .btn-white { background: white; border: none; }
    .btn-white:hover { background: #f8f9fa; }
    .badge { font-weight: 600; letter-spacing: 0.3px; }
</style>
@endsection