@extends('layouts.principal')

@section('title', 'Gestion des Alertes')

@section('content')
<div class="container-fluid py-4">
    {{-- On garde uniquement l'affichage des erreurs, le message de succès a été supprimé --}}
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm mb-4 rounded-4" role="alert">
            <div class="d-flex align-items-center">
                <i class="bi bi-exclamation-octagon-fill me-3 fs-4"></i>
                <div>{{ session('error') }}</div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- 1. Cartes de Statistiques --}}
    <div class="row mb-4 g-3">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm bg-danger text-white rounded-4 overflow-hidden">
                <div class="card-body p-4 position-relative">
                    <div class="position-relative" style="z-index: 2;">
                        <p class="mb-1 fw-bold opacity-75 text-uppercase small">Priorité Haute</p>
                        <h2 class="fw-bold mb-0 display-6">{{ $stats['critiques'] ?? 0 }}</h2>
                    </div>
                    <i class="bi bi-exclamation-octagon position-absolute end-0 bottom-0 mb-n2 me-n2 opacity-25" style="font-size: 5rem;"></i>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm bg-warning text-dark rounded-4 overflow-hidden">
                <div class="card-body p-4 position-relative">
                    <div class="position-relative" style="z-index: 2;">
                        <p class="mb-1 fw-bold opacity-75 text-uppercase small">Vigilance Active</p>
                        <h2 class="fw-bold mb-0 display-6">{{ $stats['warning'] ?? 0 }}</h2>
                    </div>
                    <i class="bi bi-shield-exclamation position-absolute end-0 bottom-0 mb-n2 me-n2 opacity-25" style="font-size: 5rem;"></i>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm bg-success text-white rounded-4 overflow-hidden">
                <div class="card-body p-4 position-relative">
                    <div class="position-relative" style="z-index: 2;">
                        <p class="mb-1 fw-bold opacity-75 text-uppercase small">Résolues (Aujourd'hui)</p>
                        <h2 class="fw-bold mb-0 display-6">{{ $stats['resolues'] ?? 0 }}</h2>
                    </div>
                    <i class="bi bi-check-circle position-absolute end-0 bottom-0 mb-n2 me-n2 opacity-25" style="font-size: 5rem;"></i>
                </div>
            </div>
        </div>
    </div>

    {{-- 2. Tableau des Alertes --}}
    <div class="card shadow-sm border-0 rounded-4 overflow-hidden">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center border-bottom">
            <h5 class="mb-0 fw-bold text-dark"><i class="bi bi-journal-text me-2 text-success"></i>Journal des Incidents</h5>
            <a href="{{ route('alertes.create') }}" class="btn btn-success rounded-pill px-4 shadow-sm fw-bold">
                <i class="bi bi-broadcast me-2"></i>Diffuser une Alerte
            </a>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light text-secondary small text-uppercase">
                        <tr>
                            <th class="ps-4 py-3">#</th>
                            <th>Priorité</th>
                            <th>Type</th>
                            <th>Sujet / Détails</th>
                            <th>Localisation</th>
                            <th>Émis le</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($alertes as $alerte)
                        {{-- Correction de la logique de couleur : Rouge si Priorité Haute et non résolue --}}
                        @php $isCritique = !$alerte->est_resolue && $alerte->priorite == 'haute'; @endphp
                        <tr class="{{ $isCritique ? 'table-danger border-start border-danger border-4' : 'bg-white' }} {{ $alerte->est_resolue ? 'bg-light opacity-75' : '' }}">
                            <td class="ps-4 fw-bold text-dark">
                                {{ ($alertes->currentPage() - 1) * $alertes->perPage() + $loop->iteration }}
                            </td>
                            <td>
                                @if(!$alerte->est_resolue)
                                    {!! $alerte->priorite_badge !!}
                                @else
                                    <span class="badge rounded-pill bg-secondary px-3">ARCHIVÉ</span>
                                @endif
                            </td>
                            <td>{!! $alerte->type_badge !!}</td>
                            <td>
                                <div class="fw-bold text-dark mb-0 text-truncate" style="max-width: 250px;" title="{{ $alerte->titre }}">
                                    {{ $alerte->titre ?? 'Sans titre' }}
                                </div>
                                <small class="text-muted d-block text-truncate" style="max-width: 250px;">{{ $alerte->message }}</small>
                            </td>
                            <td>
                                <span class="badge bg-white text-dark border fw-normal shadow-sm">
                                    <i class="bi bi-geo-alt-fill me-1 text-success"></i>
                                    {{ $alerte->salle->nom ?? 'Tous les locaux' }}
                                </span>
                            </td>
                            <td>
                                <div class="small fw-bold">{{ $alerte->created_at->format('d/m/Y') }}</div>
                                <div class="text-muted small">{{ $alerte->created_at->format('H:i') }}</div>
                            </td>
                            <td class="text-center px-4">
                                <div class="d-flex justify-content-center gap-2">
                                    <a href="{{ route('alertes.show', $alerte->id) }}" class="btn btn-sm btn-outline-primary rounded-circle" title="Voir les détails">
                                        <i class="bi bi-eye"></i>
                                    </a>

                                    @if(!$alerte->est_resolue)
                                        <a href="{{ route('alertes.edit', $alerte->id) }}" class="btn btn-sm btn-outline-warning rounded-circle" title="Modifier">
                                            <i class="bi bi-pencil"></i>
                                        </a>

                                        <form action="{{ route('alertes.resoudre', $alerte->id) }}" method="POST" onsubmit="return confirm('Clôturer cet incident ?')">
                                            @csrf @method('PATCH')
                                            <button type="submit" class="btn btn-sm btn-outline-success rounded-circle" title="Marquer comme résolu">
                                                <i class="bi bi-check2"></i>
                                            </button>
                                        </form>
                                    @endif

                                    <form action="{{ route('alertes.destroy', $alerte->id) }}" method="POST" onsubmit="return confirm('Supprimer cette alerte définitivement ?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger rounded-circle" title="Supprimer">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-5">
                                <div class="opacity-25 mb-3">
                                    <i class="bi bi-shield-check text-success" style="font-size: 4rem;"></i>
                                </div>
                                <h6 class="text-muted fw-bold">Aucune alerte enregistrée</h6>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        
        @if($alertes->hasPages())
        <div class="card-footer bg-white border-0 py-3 d-flex justify-content-center">
            {{ $alertes->links('pagination::bootstrap-5') }}
        </div>
        @endif
    </div>
</div>

<style>
    .table > :not(caption) > * > * { padding: 1.1rem 0.5rem; }
    .table-hover tbody tr:hover { background-color: rgba(0,0,0,0.03); transition: 0.2s; }
    .rounded-4 { border-radius: 1rem !important; }
    .badge { font-weight: 600; letter-spacing: 0.3px; }
    .table-danger { background-color: #fff5f5 !important; }
    .btn-outline-primary:hover, .btn-outline-warning:hover, .btn-outline-danger:hover, .btn-outline-success:hover { color: white !important; }
    
    .page-link { color: #198754; }
    .page-item.active .page-link { background-color: #198754; border-color: #198754; }
</style>
@endsection