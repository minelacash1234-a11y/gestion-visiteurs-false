@extends('layouts.principal')

@section('contenu')
<div class="container-fluid py-4">
    {{-- HEADER & RECHERCHE --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <h4 class="text-success fw-bold mb-0">
            <i class="bi bi-person-gear me-2"></i>Gestion des Utilisateurs
        </h4>
        
        <div class="d-flex flex-wrap gap-3 align-items-center">
            {{-- Barre de recherche --}}
            <form action="{{ route('admin.utilisateurs.index') }}" method="GET">
                <div class="input-group shadow-sm border-0" style="min-width: 300px;">
                    <span class="input-group-text bg-white border-success-subtle border-end-0 rounded-start-pill ps-3">
                        <i class="bi bi-search text-success opacity-50"></i>
                    </span>
                    <input type="text" name="search" 
                           class="form-control border-success-subtle border-start-0 ps-1" 
                           placeholder="Nom, prénom ou email..." 
                           value="{{ request('search') }}"
                           style="font-size: 0.9rem; outline: none !important; box-shadow: none;">
                    <button class="btn btn-success rounded-end-pill px-4 fw-medium" type="submit">
                        Rechercher
                    </button>
                </div>
                @if(request('search'))
                    <div class="text-end mt-1">
                        <a href="{{ route('admin.utilisateurs.index') }}" class="small text-muted text-decoration-none">
                            <i class="bi bi-x-circle me-1"></i>Effacer le filtre
                        </a>
                    </div>
                @endif
            </form>

            <a href="{{ route('admin.utilisateurs.create') }}" class="btn btn-success rounded-pill px-4 shadow-sm fw-bold">
                <i class="bi bi-plus-circle me-1"></i> Nouveau
            </a>
        </div>
    </div>

    {{-- STATISTIQUES AVEC TEXTES EXACTS ET COULEURS DOUCES --}}
    <div class="row g-3 mb-4 text-center">
        {{-- TOTAL : BLEU --}}
        <div class="col-md-3">
            <div class="card border-0 shadow-sm p-3 h-100 card-stat" style="background-color: #e7f1ff; border-bottom: 4px solid #0d6efd !important;">
                <div class="text-uppercase fw-bold text-muted small mb-1" style="letter-spacing: 0.5px;">TOTAL</div>
                <div class="display-6 fw-bold my-1 text-primary">{{ $utilisateurs->total() }}</div>
                <div class="mt-auto small fw-medium text-success">
                    <i class="bi bi-people-fill me-1"></i> Effectif global
                </div>
            </div>
        </div>

        {{-- ADMINISTRATEURS : ROUGE --}}
        <div class="col-md-3">
            <div class="card border-0 shadow-sm p-3 h-100 card-stat" style="background-color: #f8d7da; border-bottom: 4px solid #dc3545 !important;">
                <div class="text-uppercase fw-bold text-muted small mb-1" style="letter-spacing: 0.5px;">ADMINISTRATEURS</div>
                <div class="display-6 fw-bold my-1 text-danger">{{ $stats['admins'] ?? 0 }}</div>
                <div class="mt-auto small fw-medium text-muted">
                    <i class="bi bi-shield-lock-fill me-1"></i> Gestion système
                </div>
            </div>
        </div>

        {{-- ACTIFS : VERT --}}
        <div class="col-md-3">
            <div class="card border-0 shadow-sm p-3 h-100 card-stat" style="background-color: #d1e7dd; border-bottom: 4px solid #198754 !important;">
                <div class="text-uppercase fw-bold text-muted small mb-1" style="letter-spacing: 0.5px;">ACTIFS</div>
                <div class="display-6 fw-bold my-1 text-success">{{ $stats['actifs'] ?? 0 }}</div>
                <div class="mt-auto small fw-medium text-success">
                    <i class="bi bi-check-circle-fill me-1"></i> Opérationnels
                </div>
            </div>
        </div>

        {{-- INACTIFS : JAUNE --}}
        <div class="col-md-3">
            <div class="card border-0 shadow-sm p-3 h-100 card-stat" style="background-color: #fff3cd; border-bottom: 4px solid #ffc107 !important;">
                <div class="text-uppercase fw-bold text-muted small mb-1" style="letter-spacing: 0.5px;">INACTIFS</div>
                <div class="display-6 fw-bold my-1 text-warning-emphasis">{{ $stats['inactifs'] ?? 0 }}</div>
                <div class="mt-auto small fw-medium text-muted">
                    <i class="bi bi-dash-circle-fill me-1"></i> Accès restreint
                </div>
            </div>
        </div>
    </div>

    {{-- TABLEAU DES ACTIONS --}}
    <div class="card shadow-sm border-0 overflow-hidden">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light text-dark">
                        <tr>
                            <th class="ps-3 py-3" style="width: 60px;">#</th> 
                            <th>UTILISATEUR</th>
                            <th>EMAIL</th>
                            <th>RÔLE</th>
                            <th>STATUT</th>
                            <th class="text-center">ACTIONS</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($utilisateurs as $u)
                        <tr>
                            <td class="ps-3 fw-bold text-muted">
                                {{ $utilisateurs->total() - (($utilisateurs->currentPage() - 1) * $utilisateurs->perPage() + $loop->index) }}
                            </td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar-sm me-3 bg-success-subtle text-success rounded-circle d-flex align-items-center justify-content-center fw-bold" style="width: 40px; height: 40px; min-width: 40px;">
                                        {{ strtoupper(substr($u->name, 0, 1)) }}
                                    </div>
                                    <div>
                                        <span class="fw-bold d-block text-dark">{{ $u->name }}</span>
                                        <small class="text-muted text-nowrap">
                                            Inscrit le {{ $u->created_at->format('d/m/Y') }} à {{ $u->created_at->format('H:i') }}
                                        </small>
                                    </div>
                                </div>
                            </td>
                            <td class="text-muted">{{ $u->email }}</td>
                            <td>
                                <span class="badge rounded-pill fw-normal {{ $u->role == 'admin' ? 'bg-primary' : 'bg-info-subtle text-info border border-info' }}">
                                    <i class="bi {{ $u->role == 'admin' ? 'bi-shield-check' : 'bi-person' }} me-1 small"></i>
                                    {{ ucfirst($u->role) }}
                                </span>
                            </td>
                            <td>
                                @if(strtolower($u->status) === 'actif')
                                    <span class="badge bg-success-subtle text-success border border-success px-3 rounded-pill fw-normal">
                                        <i class="bi bi-check-circle-fill me-1"></i> Actif
                                    </span>
                                @else
                                    <span class="badge bg-danger-subtle text-danger border border-danger px-3 rounded-pill fw-normal">
                                        <i class="bi bi-x-circle-fill me-1"></i> Inactif
                                    </span>
                                @endif
                            </td>
                            <td class="text-center px-3">
                                <div class="d-flex justify-content-center gap-1">
                                    <a href="{{ route('admin.utilisateurs.show', $u->id) }}" class="btn btn-light btn-sm border border-info-subtle text-info shadow-none action-btn" title="Détails">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.utilisateurs.edit', $u->id) }}" class="btn btn-light btn-sm border border-warning-subtle text-warning shadow-none action-btn" title="Modifier">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    @if($u->id !== Auth::id())
                                    <form action="{{ route('admin.utilisateurs.toggle', $u->id) }}" method="POST" class="d-inline">
                                        @csrf @method('PATCH')
                                        <button type="submit" class="btn btn-light btn-sm border {{ strtolower($u->status) === 'actif' ? 'border-success-subtle text-success' : 'border-secondary-subtle text-secondary' }} shadow-none action-btn" title="{{ strtolower($u->status) === 'actif' ? 'Désactiver' : 'Activer' }}">
                                            <i class="bi {{ strtolower($u->status) === 'actif' ? 'bi-toggle-on' : 'bi-toggle-off' }}"></i>
                                        </button>
                                    </form>
                                    <form action="{{ route('admin.utilisateurs.destroy', $u->id) }}" method="POST" class="d-inline">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-light btn-sm border border-danger-subtle text-danger shadow-none action-btn" title="Supprimer" onclick="return confirm('Supprimer {{ $u->name }} ?')">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                    @else
                                    <div class="btn btn-sm btn-light border-0 disabled text-muted action-btn" title="Action impossible sur vous-même">
                                        <i class="bi bi-lock"></i>
                                    </div>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <i class="bi bi-people text-muted opacity-25" style="font-size: 3rem;"></i><br>
                                <span class="text-muted">Aucun utilisateur ne correspond à votre recherche.</span>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        
        @if($utilisateurs->hasPages())
        <div class="card-footer bg-white border-top py-3">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-3">
                <small class="text-muted fw-medium">
                    Affichage de <b>{{ $utilisateurs->firstItem() }}</b> à <b>{{ $utilisateurs->lastItem() }}</b> sur <b>{{ $utilisateurs->total() }}</b>
                </small>
                <div class="pagination-sm">
                    {{ $utilisateurs->appends(request()->input())->links() }}
                </div>
            </div>
        </div>
        @endif
    </div>
</div>

<style>
    .card-stat { transition: transform 0.2s ease; cursor: default; }
    .card-stat:hover { transform: translateY(-3px); }
    .display-6 { font-size: 2.2rem; line-height: 1.2; }
    .action-btn { width: 34px; height: 34px; display: inline-flex; align-items: center; justify-content: center; }
    .text-warning-emphasis { color: #856404 !important; }
    .table thead th { font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.8px; font-weight: 700; color: #555; }
    .table-hover tbody tr:hover { background-color: rgba(25, 135, 84, 0.03); }
</style>
@endsection