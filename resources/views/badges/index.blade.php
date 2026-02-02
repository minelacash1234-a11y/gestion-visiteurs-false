@extends('layouts.principal')

@section('title', 'Stock des Badges')

@section('contenu')
<div class="container-fluid py-4">
    {{-- 1️⃣ En-tête & Barre de Recherche --}}
    <div class="row align-items-center mb-4 g-3">
        <div class="col-md-4">
            <h1 class="h3 mb-0 text-gray-800 fw-bold">🗂️ Stock des Badges</h1>
            <p class="text-muted small mb-0">Inventaire et état du matériel d'identification (FCPB)</p>
        </div>
        <div class="col-md-5">
            <div class="input-group shadow-sm rounded-pill overflow-hidden border-0 bg-white">
                <span class="input-group-text bg-white border-0 ps-3"><i class="bi bi-search text-muted"></i></span>
                <input type="text" id="searchInput" class="form-control border-0 py-2 shadow-none" placeholder="Rechercher un code badge (ex: B-101)...">
            </div>
        </div>
        <div class="col-md-3 text-end">
            <button type="button" class="btn btn-success shadow-sm rounded-pill px-4" data-bs-toggle="modal" data-bs-target="#modalAddBadge">
                <i class="bi bi-plus-lg me-2"></i>Nouveau Badge
            </button>
        </div>
    </div>

    {{-- 2️⃣ Statistiques dynamiques --}}
    <div class="row mb-4 g-3">
        @php
            $cards = [
                ['Total Stock', $stats['total'], 'primary', 'bi-box-seam'],
                ['Disponibles', $stats['disponible'], 'success', 'bi-check-circle'],
                ['En cours d\'usage', $stats['occupe'], 'info', 'bi-person-badge'],
                ['Alertes (Perdus/H.S)', $stats['alerte'], 'danger', 'bi-exclamation-triangle']
            ];
        @endphp
        @foreach($cards as $card)
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-white border-start border-{{ $card[2] }} border-4 h-100">
                <div class="small text-muted fw-bold text-uppercase" style="font-size: 0.65rem;">
                    <i class="bi {{ $card[3] }} me-1"></i> {{ $card[0] }}
                </div>
                <div class="h4 fw-bold mb-0 text-dark">{{ $card[1] }}</div>
            </div>
        </div>
        @endforeach
    </div>

    {{-- 3️⃣ Table des badges --}}
    <div class="card border-0 shadow-sm rounded-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" id="badgeTable">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4 border-0 text-uppercase small fw-bold">Code</th>
                        <th class="border-0 text-uppercase small fw-bold">Type</th>
                        <th class="border-0 text-uppercase small fw-bold text-center">Statut</th>
                        <th class="border-0 text-uppercase small fw-bold">Dernière Activité</th>
                        <th class="border-0 text-uppercase small fw-bold text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($badges as $badge)
                    <tr class="badge-row">
                        <td class="ps-4">
                            <span class="fw-bold text-primary badge-code">{{ $badge->code }}</span>
                        </td>
                        <td>
                            <span class="text-muted small">{{ ucfirst($badge->type) }}</span>
                        </td>
                        <td class="text-center">
                            @php
                                $statusStyle = match($badge->statut) {
                                    'disponible' => ['success', 'DISPONIBLE'],
                                    'occupe' => ['info', 'OCCUPÉ'],
                                    'perdu' => ['danger', 'PERDU'],
                                    default => ['secondary', strtoupper($badge->statut)],
                                };
                            @endphp
                            <span class="badge bg-{{ $statusStyle[0] }}-subtle text-{{ $statusStyle[0] }} border border-{{ $statusStyle[0] }} px-3 rounded-pill">
                                {{ $statusStyle[1] }}
                            </span>
                        </td>
                        <td>
                            <span class="text-muted small">{{ $badge->updated_at->format('d/m/Y') }}</span>
                        </td>
                        <td class="text-end pe-4">
                            <div class="dropdown">
                                <button class="btn btn-link text-muted p-0 shadow-none" type="button" data-bs-toggle="dropdown" data-bs-boundary="viewport">
                                    <i class="bi bi-three-dots-vertical fs-5"></i>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0 animate-slide-in">
                                    <li><h6 class="dropdown-header small fw-bold text-uppercase">Changer Statut</h6></li>
                                    <li>
                                        <form action="{{ route('badges.updateStatut', $badge->id) }}" method="POST">
                                            @csrf @method('PATCH')
                                            <input type="hidden" name="statut" value="disponible">
                                            <button type="submit" class="dropdown-item d-flex align-items-center {{ $badge->statut == 'disponible' ? 'disabled' : '' }}">
                                                <i class="bi bi-check2-square text-success me-2"></i> Marquer Disponible
                                            </button>
                                        </form>
                                    </li>
                                    <li>
                                        <form action="{{ route('badges.updateStatut', $badge->id) }}" method="POST">
                                            @csrf @method('PATCH')
                                            <input type="hidden" name="statut" value="perdu">
                                            <button type="submit" class="dropdown-item d-flex align-items-center {{ $badge->statut == 'perdu' ? 'disabled' : '' }}">
                                                <i class="bi bi-flag text-danger me-2"></i> Déclarer Perdu
                                            </button>
                                        </form>
                                    </li>
                                    <li><hr class="dropdown-divider opacity-50"></li>
                                    <li>
                                        <form action="{{ route('badges.destroy', $badge->id) }}" method="POST" onsubmit="return confirm('Supprimer ce badge du stock ?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="dropdown-item text-danger d-flex align-items-center {{ $badge->statut === 'occupe' ? 'disabled' : '' }}">
                                                <i class="bi bi-trash3 me-2"></i> Supprimer du stock
                                            </button>
                                        </form>
                                    </li>
                                </ul>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr id="emptyRow">
                        <td colspan="5" class="text-center py-5 text-muted">Aucun badge dans le stock.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- MODAL D'AJOUT --}}
<div class="modal fade" id="modalAddBadge" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <form action="{{ route('badges.store') }}" method="POST" class="modal-content border-0 shadow-lg rounded-4">
            @csrf
            <div class="modal-header border-0 bg-light rounded-top-4">
                <h5 class="modal-title fw-bold">✨ Nouveau Badge</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="mb-3">
                    <label class="form-label small fw-bold">Identifiant / Code</label>
                    <input type="text" name="code" class="form-control shadow-none" placeholder="Ex: B-101" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-bold">Catégorie</label>
                    <select name="type" class="form-select shadow-none">
                        <option value="visiteur">Visiteur Standard</option>
                        <option value="prestataire">Prestataire</option>
                        <option value="vip">VIP</option>
                    </select>
                </div>
                <div class="mb-1">
                    <label class="form-label small fw-bold text-muted">Note interne (optionnel)</label>
                    <textarea name="description" class="form-control shadow-none" rows="2"></textarea>
                </div>
            </div>
            <div class="modal-footer border-0">
                <button type="button" class="btn btn-light rounded-pill px-3" data-bs-dismiss="modal">Fermer</button>
                <button type="submit" class="btn btn-success rounded-pill px-4 shadow-sm">Valider l'entrée</button>
            </div>
        </form>
    </div>
</div>

<style>
    /* Correction du débordement pour les dropdowns dans une table-responsive */
    .table-responsive { overflow: visible !important; }

    /* Animation d'apparition du menu */
    .animate-slide-in {
        animation: slideIn 0.2s ease-out forwards;
    }

    @keyframes slideIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .dropdown-menu {
        border-radius: 12px;
        padding: 8px;
        min-width: 210px;
        z-index: 1060;
    }

    .dropdown-item {
        border-radius: 8px;
        padding: 8px 12px;
        font-size: 0.85rem;
        font-weight: 500;
        transition: all 0.2s;
    }

    .dropdown-item:hover:not(.disabled) {
        background-color: #f8f9fa;
        color: #0d6efd;
    }

    .table thead th { font-size: 0.7rem; letter-spacing: 0.05em; color: #6c757d; border-bottom: none; }
    .bg-success-subtle { background-color: #d1e7dd !important; }
    .bg-info-subtle { background-color: #cff4fc !important; }
    .bg-danger-subtle { background-color: #f8d7da !important; }
</style>

<script>
    // Système de recherche instantanée
    document.getElementById('searchInput').addEventListener('keyup', function() {
        let searchTerm = this.value.toLowerCase();
        let rows = document.querySelectorAll('.badge-row');
        let hasResults = false;

        rows.forEach(row => {
            let badgeCode = row.querySelector('.badge-code').textContent.toLowerCase();
            if (badgeCode.includes(searchTerm)) {
                row.style.display = "";
                hasResults = true;
            } else {
                row.style.display = "none";
            }
        });

        // Gestion du message "Aucun résultat"
        let emptyMsg = document.getElementById('emptyRow');
        if (emptyMsg) {
            emptyMsg.style.display = hasResults ? "none" : "";
        }
    });
</script>
@endsection