@extends('layouts.principal')

@section('title', 'Gestion du Stock Badges')

@section('contenu')
<div class="container-fluid py-4">
    {{-- 1. ENTÊTE ET STATISTIQUES --}}
    <div class="row mb-4 align-items-center">
        <div class="col">
            <h2 class="fw-bold text-dark mb-0">📦 Stock des Badges</h2>
            <p class="text-muted">Suivi et inventaire du matériel d'accès</p>
        </div>
        <div class="col-auto">
            <button type="button" class="btn btn-primary rounded-pill px-4 shadow-sm" data-bs-toggle="modal" data-bs-target="#modalAddBadge">
                <i class="bi bi-plus-circle me-2"></i>Nouveau Badge
            </button>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-white">
                <small class="text-muted uppercase-label fw-bold">Total Stock</small>
                <h3 class="fw-bold mb-0">{{ $stats['total'] }}</h3>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-success text-white">
                <small class="opacity-75 uppercase-label fw-bold">Disponibles</small>
                <h3 class="fw-bold mb-0">{{ $stats['disponible'] }}</h3>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-primary text-white">
                <small class="opacity-75 uppercase-label fw-bold">En cours d'usage</small>
                <h3 class="fw-bold mb-0">{{ $stats['occupe'] }}</h3>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-danger text-white">
                <small class="opacity-75 uppercase-label fw-bold">Alertes (Perdus/H.S)</small>
                <h3 class="fw-bold mb-0">{{ $stats['alerte'] }}</h3>
            </div>
        </div>
    </div>

    {{-- 2. TABLEAU DU STOCK --}}
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4">CODE BADGE</th>
                            <th>TYPE</th>
                            <th>STATUT</th>
                            <th>DATE D'AJOUT</th>
                            <th class="text-end pe-4">ACTIONS</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($badges as $badge)
                        <tr>
                            <td class="ps-4">
                                <span class="fw-bold font-monospace text-primary">{{ $badge->code }}</span>
                            </td>
                            <td>{{ $badge->type }}</td>
                            <td>
                                @php
                                    $class = match($badge->statut) {
                                        'disponible' => 'bg-success',
                                        'occupe'     => 'bg-primary',
                                        'perdu'      => 'bg-danger',
                                        'defectueux' => 'bg-warning text-dark',
                                        default      => 'bg-secondary'
                                    };
                                @endphp
                                <span class="badge {{ $class }} rounded-pill px-3">
                                    {{ strtoupper($badge->statut) }}
                                </span>
                            </td>
                            <td>{{ $badge->created_at->format('d/m/Y') }}</td>
                            <td class="text-end pe-4">
                                <div class="dropdown">
                                    <button class="btn btn-light btn-sm rounded-circle" data-bs-toggle="dropdown">
                                        <i class="bi bi-three-dots-vertical"></i>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end shadow border-0 rounded-3">
                                        <li><h6 class="dropdown-header">Changer Statut</h6></li>
                                        <li>
                                            <form action="{{ route('badges.updateStatut', $badge->id) }}" method="POST">
                                                @csrf @method('PATCH')
                                                <input type="hidden" name="statut" value="disponible">
                                                <button type="submit" class="dropdown-item">✅ Marquer Disponible</button>
                                            </form>
                                        </li>
                                        <li>
                                            <form action="{{ route('badges.updateStatut', $badge->id) }}" method="POST">
                                                @csrf @method('PATCH')
                                                <input type="hidden" name="statut" value="perdu">
                                                <button type="submit" class="dropdown-item text-danger">🚩 Déclarer Perdu</button>
                                            </form>
                                        </li>
                                        <li><hr class="dropdown-divider"></li>
                                        <li>
                                            <form action="{{ route('badges.destroy', $badge->id) }}" method="POST" onsubmit="return confirm('Supprimer définitivement ce badge ?')">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="dropdown-item text-muted small">Supprimer du stock</button>
                                            </form>
                                        </li>
                                    </ul>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-5">
                                <i class="bi bi-inbox fs-1 text-muted d-block mb-2"></i>
                                Aucun badge enregistré dans le stock.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- MODAL AJOUT BADGE --}}
<div class="modal fade" id="modalAddBadge" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-0 pb-0">
                <h5 class="fw-bold">Nouveau Badge</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('badges.store') }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-muted">CODE / NUMÉRO DU BADGE</label>
                        <input type="text" name="code" class="form-control bg-light border-0 p-3" placeholder="Ex: BDG-001" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-muted">TYPE DE BADGE</label>
                        <select name="type" class="form-select bg-light border-0 p-3" required>
                            <option value="Visiteur">Visiteur Standard</option>
                            <option value="Prestataire">Prestataire / Entreprise</option>
                            <option value="VIP">Accès VIP / Direction</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4 fw-bold">Enregistrer</button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    .uppercase-label { font-size: 0.65rem; letter-spacing: 0.8px; }
    .table thead th { font-size: 0.75rem; font-weight: 700; color: #6c757d; text-transform: uppercase; }
</style>
@endsection