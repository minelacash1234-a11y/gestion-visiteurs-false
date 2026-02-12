@extends('layouts.principal')

@section('title', 'Gestion des Alertes')

@section('contenu')
<div class="container-fluid">
    {{-- Affichage des succès --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- Affichage des avertissements (ex: Échec envoi mail mais alerte créée) --}}
    @if(session('warning'))
        <div class="alert alert-warning alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('warning') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="row mb-4 g-3">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm bg-danger text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <p class="mb-1 opacity-75">Priorité Haute</p>
                            <h2 class="fw-bold mb-0">{{ $stats['critiques'] ?? 0 }}</h2>
                        </div>
                        <i class="bi bi-exclamation-octagon fs-1 opacity-25"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm bg-warning text-dark">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <p class="mb-1 opacity-75">Vigilance Active</p>
                            <h2 class="fw-bold mb-0">{{ $stats['warning'] ?? 0 }}</h2>
                        </div>
                        <i class="bi bi-shield-exclamation fs-1 opacity-25"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm bg-success text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <p class="mb-1 opacity-75">Résolues (Aujourd'hui)</p>
                            <h2 class="fw-bold mb-0">{{ $stats['resolues'] ?? 0 }}</h2>
                        </div>
                        <i class="bi bi-check-circle fs-1 opacity-25"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
            <h5 class="mb-0 fw-bold">Journal des Incidents et Notifications</h5>
            <a href="{{ route('alertes.diffuser') }}" class="btn btn-dark shadow-sm">
                <i class="bi bi-plus-lg me-2"></i>Nouvelle Diffusion
            </a>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light text-muted small text-uppercase">
                        <tr>
                            <th class="ps-4">#</th> {{-- Numérotation FCPB --}}
                            <th>Status</th>
                            <th>Incident / Sujet</th>
                            <th>Zone</th>
                            <th>Date & Heure</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($alertes as $index => $alerte)
                        {{-- Utilisation de est_resolue pour le style visuel --}}
                        <tr class="{{ !$alerte->est_resolue ? 'table-light' : 'opacity-75 text-muted' }}">
                            <td class="ps-4 fw-bold">
                                {{-- Règle : La numérotation commence à 1 --}}
                                {{ ($alertes->currentPage() - 1) * $alertes->perPage() + $loop->iteration }}
                            </td>
                            <td>
                                @if(!$alerte->est_resolue)
                                    <span class="badge rounded-pill bg-{{ $alerte->priorite == 'haute' ? 'danger' : 'warning' }}">
                                        En cours
                                    </span>
                                @else
                                    <span class="badge rounded-pill bg-secondary">Résolu</span>
                                @endif
                            </td>
                            <td>
                                {{-- Affichage du message (notre colonne SQL réelle) avec fallback sur titre --}}
                                <div class="fw-bold text-dark text-truncate" style="max-width: 300px;">
                                    {{ $alerte->message ?? $alerte->titre }}
                                </div>
                                @if($alerte->description)
                                <div class="small text-muted text-truncate" style="max-width: 300px;" title="{{ $alerte->description }}">
                                    {{ $alerte->description }}
                                </div>
                                @endif
                            </td>
                            <td>
                                <span class="text-dark"><i class="bi bi-geo-alt me-1 text-muted"></i>{{ $alerte->salle->nom ?? 'Toutes les zones' }}</span>
                            </td>
                            <td class="small">
                                <span class="d-block fw-bold">{{ $alerte->created_at->translatedFormat('d M Y') }}</span>
                                <span class="text-muted">{{ $alerte->created_at->format('H:i') }}</span>
                            </td>
                            <td class="text-center">
                                @if(!$alerte->est_resolue)
                                    <form action="{{ route('alertes.resoudre', $alerte->id) }}" method="POST" onsubmit="return confirm('Confirmer la résolution de cet incident ?')">
                                        @csrf 
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-sm btn-outline-success rounded-pill px-3">
                                            Marquer Résolu
                                        </button>
                                    </form>
                                @else
                                    <i class="bi bi-check2-all text-success fs-4"></i>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <i class="bi bi-shield-check text-muted opacity-25" style="font-size: 4rem;"></i>
                                <p class="text-muted mt-3">Aucun incident ou notification à signaler.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($alertes->hasPages())
        <div class="card-footer bg-white border-0 py-3">
            {{ $alertes->links() }}
        </div>
        @endif
    </div>
</div>
@endsection