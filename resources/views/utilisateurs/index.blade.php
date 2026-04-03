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
                           placeholder="Nom ou email..." 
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

    {{-- STATISTIQUES --}}
    <div class="row g-3 mb-4 text-center">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm p-3 h-100 card-stat" style="background-color: #e7f1ff; border-bottom: 4px solid #0d6efd !important;">
                <div class="text-uppercase fw-bold text-muted small mb-1">TOTAL</div>
                <div class="display-6 fw-bold my-1 text-primary">{{ $utilisateurs->total() }}</div>
                <div class="mt-auto small fw-medium text-success">Effectif global</div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm p-3 h-100 card-stat" style="background-color: #f8d7da; border-bottom: 4px solid #dc3545 !important;">
                <div class="text-uppercase fw-bold text-muted small mb-1">ADMINISTRATEURS</div>
                <div class="display-6 fw-bold my-1 text-danger">{{ $stats['admins'] ?? 0 }}</div>
                <div class="mt-auto small fw-medium text-muted">Gestion système</div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm p-3 h-100 card-stat" style="background-color: #d1e7dd; border-bottom: 4px solid #198754 !important;">
                <div class="text-uppercase fw-bold text-muted small mb-1">ACTIFS</div>
                <div class="display-6 fw-bold my-1 text-success">{{ $stats['actifs'] ?? 0 }}</div>
                <div class="mt-auto small fw-medium text-success">Opérationnels</div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm p-3 h-100 card-stat" style="background-color: #fff3cd; border-bottom: 4px solid #ffc107 !important;">
                <div class="text-uppercase fw-bold text-muted small mb-1">INACTIFS</div>
                <div class="display-6 fw-bold my-1 text-warning-emphasis">{{ $stats['inactifs'] ?? 0 }}</div>
                <div class="mt-auto small fw-medium text-muted">Accès restreint</div>
            </div>
        </div>
    </div>

    {{-- TABLEAU --}}
    <div class="card shadow-sm border-0 overflow-hidden">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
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
                        @forelse($utilisateurs as $index => $u)
                        <tr>
                            <td class="ps-3 fw-bold text-muted">
                                {{-- Numérotation correcte décroissante --}}
                                {{ $utilisateurs->total() - (($utilisateurs->currentPage() - 1) * $utilisateurs->perPage() + $index) }}
                            </td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar-sm me-3 bg-success-subtle text-success rounded-circle d-flex align-items-center justify-content-center fw-bold" style="width: 38px; height: 38px;">
                                        {{ strtoupper(substr($u->nom_complet, 0, 1)) }}
                                    </div>
                                    <div>
                                        <span class="fw-bold d-block text-dark">{{ $u->nom_complet }}</span>
                                        <small class="text-muted">Inscrit le {{ $u->created_at->format('d/m/Y') }}</small>
                                    </div>
                                </div>
                            </td>
                            <td class="text-muted">{{ $u->email }}</td>
                            <td>
                                <span class="badge rounded-pill fw-normal {{ $u->role == 'admin' ? 'bg-primary' : 'bg-info-subtle text-info border border-info' }}">
                                    {{ ucfirst($u->role) }}
                                </span>
                            </td>
                            <td>
                                {{-- Correction : Alignement sur le statut 'active' défini dans le contrôleur --}}
                                @if(strtolower($u->status) === 'active')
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
                                    <a href="{{ route('admin.utilisateurs.show', $u->id) }}" class="btn btn-light btn-sm border border-info-subtle text-info action-btn" title="Détails">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.utilisateurs.edit', $u->id) }}" class="btn btn-light btn-sm border border-warning-subtle text-warning action-btn" title="Modifier">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>

                                    {{-- Actions protégées : Ne pas s'auto-désactiver ou s'auto-supprimer --}}
                                    @if($u->id !== Auth::id())
                                        <form action="{{ route('admin.utilisateurs.toggle', $u->id) }}" method="POST" class="d-inline">
                                            @csrf @method('PATCH')
                                            <button type="submit" class="btn btn-light btn-sm border {{ strtolower($u->status) === 'active' ? 'border-success-subtle text-success' : 'border-secondary-subtle text-secondary' }} action-btn" 
                                                    title="{{ strtolower($u->status) === 'active' ? 'Désactiver' : 'Activer' }}">
                                                <i class="bi {{ strtolower($u->status) === 'active' ? 'bi-toggle-on' : 'bi-toggle-off' }}"></i>
                                            </button>
                                        </form>

                                        <form action="{{ route('admin.utilisateurs.destroy', $u->id) }}" method="POST" class="d-inline">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-light btn-sm border border-danger-subtle text-danger action-btn" 
                                                    onclick="return confirm('Confirmer la suppression de {{ $u->nom_complet }} ?')" title="Supprimer">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    @else
                                        {{-- Indicateur visuel pour le compte actuel --}}
                                        <span class="btn btn-sm btn-light border-0 disabled text-muted action-btn" title="Votre compte">
                                            <i class="bi bi-person-fill-lock"></i>
                                        </span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">
                                <i class="bi bi-search display-6 d-block mb-2 opacity-25"></i>
                                Aucun utilisateur trouvé.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        
        {{-- Pagination --}}
        @if($utilisateurs->hasPages())
        <div class="card-footer bg-white border-top py-3 d-flex justify-content-between align-items-center">
            <small class="text-muted">
                Affichage de {{ $utilisateurs->firstItem() }} à {{ $utilisateurs->lastItem() }} sur {{ $utilisateurs->total() }} utilisateurs
            </small>
            <div>
                {{ $utilisateurs->appends(request()->input())->links() }}
            </div>
        </div>
        @endif
    </div>
</div>

<style>
    .card-stat { transition: all 0.3s ease; }
    .card-stat:hover { transform: translateY(-5px); box-shadow: 0 .5rem 1rem rgba(0,0,0,.15)!important; }
    .action-btn { width: 32px; height: 32px; display: inline-flex; align-items: center; justify-content: center; border-radius: 8px; transition: all 0.2s; }
    .action-btn:hover { background-color: #f8f9fa; filter: brightness(0.95); }
    .text-warning-emphasis { color: #856404 !important; }
    .pagination { margin-bottom: 0; }
</style>
@endsection