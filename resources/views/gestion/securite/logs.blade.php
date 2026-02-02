@extends('layouts.principal')

@section('contenu')
<div class="container-fluid py-4" style="background: #f4f7fa; min-height: 100vh;">
    
    {{-- En-tête de page --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold text-dark mb-1">Journal de Sécurité</h4>
            <p class="text-muted small mb-0">Historique des blocages et réhabilitations des visiteurs.</p>
        </div>
        <a href="{{ route('visiteurs.index') }}" class="btn btn-outline-primary rounded-pill px-4 shadow-sm bg-white">
            <i class="bi bi-arrow-left me-2"></i>Retour au répertoire
        </a>
    </div>

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light text-muted small text-uppercase">
                    <tr>
                        <th class="ps-4">1. Date & Heure</th>
                        <th>Agent / Utilisateur</th>
                        <th>Visiteur Concerné</th>
                        <th>Action</th>
                        <th>Motif / Commentaire</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($logs as $log)
                    <tr>
                        <td class="ps-4">
                            <div class="fw-bold text-dark">{{ $log->created_at->format('d/m/Y') }}</div>
                            <div class="text-muted small">{{ $log->created_at->format('H:i:s') }}</div>
                        </td>
                        <td>
                            <div class="d-flex align-items-center">
                                <div class="avatar-sm me-2 bg-primary-subtle text-primary rounded-circle d-flex align-items-center justify-content-center fw-bold" style="width: 32px; height: 32px; font-size: 0.75rem;">
                                    {{ strtoupper(substr($log->user->name ?? 'A', 0, 1)) }}
                                </div>
                                <span class="fw-medium">{{ $log->user->name ?? 'Utilisateur inconnu' }}</span>
                            </div>
                        </td>
                        <td>
                            <div class="fw-bold text-dark">{{ strtoupper($log->visiteur->nom ?? 'N/A') }}</div>
                            <div class="text-muted small">{{ $log->visiteur->prenom ?? '' }}</div>
                        </td>
                        <td>
                            <span class="badge rounded-pill px-3 py-2 shadow-sm bg-{{ $log->badge_color }}">
                                <i class="bi {{ $log->action === 'bloque' ? 'bi-shield-slash' : 'bi-shield-check' }} me-1"></i>
                                {{ $log->action_texte }}
                            </span>
                        </td>
                        <td class="text-muted small italic">
                            {{ $log->motif ?? 'Aucun motif renseigné' }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-5 text-muted">
                            <i class="bi bi-journal-x display-4 d-block mb-3 opacity-25"></i>
                            Aucun mouvement de sécurité enregistré pour le moment.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if($logs->hasPages())
        <div class="card-footer bg-white border-0 p-4 border-top">
            {{ $logs->links('pagination::bootstrap-5') }}
        </div>
        @endif
    </div>
</div>

<style>
/* Style spécifique pour les avatars de noms */
.avatar-sm {
    flex-shrink: 0;
    border: 1px solid rgba(0,0,0,0.05);
}

/* Amélioration de la lisibilité du tableau */
.table thead th {
    font-weight: 600;
    letter-spacing: 0.5px;
    border-bottom-width: 1px;
}

.table tbody tr:hover {
    background-color: rgba(244, 247, 250, 0.5);
}

/* Couleurs personnalisées pour les badges si nécessaire */
.bg-danger { background-color: #dc3545 !important; }
.bg-success { background-color: #198754 !important; }
</style>
@endsection