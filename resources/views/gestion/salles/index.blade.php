@extends('layouts.principal')

@section('title', 'Gestion des Salles')

@section('contenu')
<div class="container-fluid py-4">
    {{-- 1. CARTES DE STATISTIQUES DYNAMIQUES --}}
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm text-white h-100" style="background: linear-gradient(135deg, #084298, #0d6efd); border-radius: 15px;">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <h6 class="small text-uppercase opacity-75 mb-1">Total Salles</h6>
                        <h2 class="fw-bold mb-0">{{ $stats['total'] }}</h2>
                    </div>
                    <div class="stat-icon-pro">
                        <i class="bi bi-door-closed fs-2 opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm text-white h-100" style="background: linear-gradient(135deg, #0f5132, #198754); border-radius: 15px;">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <h6 class="small text-uppercase opacity-75 mb-1">Places Libres</h6>
                        <h2 class="fw-bold mb-0">{{ $stats['places_libres'] ?? 0 }}</h2>
                    </div>
                    <div class="stat-icon-pro">
                        <i class="bi bi-check-circle fs-2 opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm text-white h-100" style="background: linear-gradient(135deg, #f59e0b, #fbbf24); border-radius: 15px;">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <h6 class="small text-uppercase opacity-75 mb-1">Occupants</h6>
                        <h2 class="fw-bold mb-0">{{ $stats['total_occupants'] ?? 0 }}</h2>
                    </div>
                    <div class="stat-icon-pro">
                        <i class="bi bi-people fs-2 opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm text-white h-100" style="background: linear-gradient(135deg, #dc3545, #9b1c2e); border-radius: 15px;">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <h6 class="small text-uppercase opacity-75 mb-1">Maintenance</h6>
                        <h2 class="fw-bold mb-0">{{ $stats['maintenance'] ?? 0 }}</h2>
                    </div>
                    <div class="stat-icon-pro">
                        <i class="bi bi-tools fs-2 opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- 2. TABLEAU DES SALLES --}}
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-header bg-white py-3 border-0">
            <div class="row align-items-center">
                <div class="col-md-3">
                    <h5 class="fw-bold m-0 text-dark">Répertoire des Salles</h5>
                </div>
                
                <div class="col-md-4">
                    <div class="input-group input-group-sm border rounded-pill px-2 bg-light">
                        <span class="input-group-text bg-transparent border-0"><i class="bi bi-search text-muted"></i></span>
                        <input type="text" id="searchSalle" class="form-control bg-transparent border-0" 
                               placeholder="Rechercher une salle..." onkeyup="filterSalles()">
                    </div>
                </div>

                <div class="col-md-5 text-end">
                    <a href="{{ route('salles.pdf-global') }}" class="btn btn-outline-danger btn-sm rounded-pill px-3 shadow-sm me-2">
                        <i class="bi bi-file-earmark-pdf me-1"></i> Exporter PDF
                    </a>
                    <button class="btn btn-primary btn-sm rounded-pill px-3 shadow-sm" data-bs-toggle="modal" data-bs-target="#modalAddSalle">
                        <i class="bi bi-plus-lg me-1"></i> Ajouter une salle
                    </button>
                </div>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" id="sallesTable">
                <thead class="table-light">
                    <tr class="small text-uppercase text-muted">
                        <th class="ps-3">1</th> {{-- Numérotation commence à 1 --}}
                        <th>Nom / Bureau</th>
                        <th>Étage</th>
                        <th>Effectif Agents</th>
                        <th>Occupation / Capacité</th>
                        <th>Statut</th>
                        <th class="text-end pe-3">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($salles as $index => $salle)
                    <tr>
                        <td class="ps-3 fw-bold text-muted">{{ $salles->firstItem() + $index }}</td>
                        <td><div class="fw-bold text-dark">{{ $salle->nom }}</div></td>
                        <td><span class="badge bg-light text-dark border fw-normal">{{ $salle->etage }}</span></td>
                        
                        {{-- COLONNE EFFECTIF AGENTS --}}
                        <td>
                            @php
                                $nomsAgents = $salle->agents->pluck('nom_complet')->implode('<br>');
                                $estSurcharge = $salle->agents_count > $salle->capacite;
                            @endphp
                            <div class="d-inline-block" data-bs-toggle="tooltip" data-bs-html="true" 
                                 title="{{ $salle->agents_count > 0 ? '<strong>Agents présents :</strong><br>'.$nomsAgents : 'Aucun agent' }}">
                                <span class="badge {{ $estSurcharge ? 'bg-danger shadow-sm pulse-danger' : 'bg-info-subtle text-info border border-info-subtle' }} rounded-pill px-3">
                                    <i class="bi {{ $estSurcharge ? 'bi-exclamation-triangle-fill' : 'bi-person-badge' }} me-1"></i>
                                    {{ $salle->agents_count }}
                                </span>
                            </div>
                        </td>

                        <td>
                            <div class="d-flex align-items-center">
                                <span class="me-2 fw-bold small">{{ $salle->places_occupees }} / {{ $salle->capacite }}</span>
                                <div class="progress w-50" style="height: 6px;">
                                    @php $percent = ($salle->capacite > 0) ? ($salle->places_occupees / $salle->capacite) * 100 : 0; @endphp
                                    <div class="progress-bar {{ $percent >= 100 ? 'bg-danger' : ($percent > 50 ? 'bg-warning' : 'bg-success') }}" 
                                         role="progressbar" style="width: {{ $percent }}%"></div>
                                </div>
                            </div>
                        </td>
                        <td>
                            @php
                                $bgColor = match($salle->statut) {
                                    'Libre' => '#d1e7dd',
                                    'Occupée' => '#f8d7da',
                                    'Maintenance' => '#fff3cd',
                                    'Partiellement Occupée', 'Partielle' => '#cff4fc',
                                    default => '#f8f9fa'
                                };
                            @endphp
                            <select class="form-select form-select-sm rounded-pill px-3 change-statut border-0 shadow-sm" 
                                    data-id="{{ $salle->id }}"
                                    style="width: 160px; cursor: pointer; background-color: {{ $bgColor }}; font-weight: 600;">
                                <option value="Libre" {{ $salle->statut == 'Libre' ? 'selected' : '' }}>🟢 Libre</option>
                                <option value="Partielle" {{ ($salle->statut == 'Partielle' || $salle->statut == 'Partiellement Occupée') ? 'selected' : '' }}>🔵 Partielle</option>
                                <option value="Occupée" {{ $salle->statut == 'Occupée' ? 'selected' : '' }}>🔴 Occupée</option>
                                <option value="Maintenance" {{ $salle->statut == 'Maintenance' ? 'selected' : '' }}>🟠 Maintenance</option>
                            </select>
                        </td>
                        <td class="text-end pe-3">
                            <div class="btn-group">
                                <a href="{{ route('salles.show', $salle->id) }}" class="btn btn-outline-info btn-sm rounded-circle me-1 shadow-sm" title="Voir détails">
                                    <i class="bi bi-eye-fill"></i>
                                </a>
                                <form action="{{ route('salles.forcer-liberation', $salle->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-outline-warning btn-sm rounded-circle me-1 shadow-sm" title="Vider la salle" onclick="return confirm('Voulez-vous libérer tous les occupants de cette salle ?')">
                                        <i class="bi bi-eraser-fill"></i>
                                    </button>
                                </form>
                                <form action="{{ route('salles.destroy', $salle->id) }}" method="POST" class="d-inline">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger btn-sm rounded-circle shadow-sm" onclick="return confirm('Attention : Cette action est irréversible. Supprimer la salle ?')">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">
                            <i class="bi bi-inbox fs-1 d-block mb-2 opacity-25"></i> Aucune salle trouvée dans le système.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-footer bg-white border-0 py-3">
            {{ $salles->links() }}
        </div>
    </div>
</div>

{{-- MODAL AJOUT --}}
<div class="modal fade" id="modalAddSalle" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form action="{{ route('salles.store') }}" method="POST" class="modal-content border-0 shadow-lg" style="border-radius: 20px;">
            @csrf
            <div class="modal-header border-0 pb-0">
                <h5 class="fw-bold"><i class="bi bi-plus-circle-fill text-primary me-2"></i>Nouvelle Salle</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body py-4">
                <div class="mb-3">
                    <label class="form-label small fw-bold">Nom de la salle / Bureau</label>
                    <input type="text" name="nom" class="form-control rounded-3" placeholder="ex: Bureau DRH" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-bold">Étage</label>
                    <input type="text" name="etage" class="form-control rounded-3" placeholder="ex: 2ème Étage" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-bold">Capacité maximale</label>
                    <input type="number" name="capacite" class="form-control rounded-3" value="1" min="1" required>
                </div>
            </div>
            <div class="modal-footer border-0 pt-0">
                <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Annuler</button>
                <button type="submit" class="btn btn-primary rounded-pill px-4 shadow">Créer la salle</button>
            </div>
        </form>
    </div>
</div>

{{-- TOASTS --}}
<div class="toast-container position-fixed bottom-0 end-0 p-3" style="z-index: 1055;">
    <div id="statusToast" class="toast align-items-center text-white border-0" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="d-flex">
            <div class="toast-body" id="toastMessage"></div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>
    </div>
</div>

<style>
    .stat-icon-pro { background: rgba(255, 255, 255, 0.2); padding: 12px; border-radius: 12px; }
    .progress { background-color: #f0f0f0; border-radius: 10px; overflow: hidden; }
    #sallesTable tbody tr:hover { background-color: #fbfbfb; transition: 0.2s; }
    .form-select-sm:focus { box-shadow: none; border: 1px solid #dee2e6; }
    
    .pulse-danger { animation: pulse-red 2s infinite; border: 1px solid #dc3545; }
    @keyframes pulse-red {
        0% { box-shadow: 0 0 0 0 rgba(220, 53, 69, 0.4); }
        70% { box-shadow: 0 0 0 10px rgba(220, 53, 69, 0); }
        100% { box-shadow: 0 0 0 0 rgba(220, 53, 69, 0); }
    }
</style>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Initialisation des Tooltips
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
        tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl)
        });
    });

    function filterSalles() {
        let input = document.getElementById('searchSalle').value.toLowerCase();
        let rows = document.querySelectorAll('#sallesTable tbody tr');
        rows.forEach(row => {
            let text = row.innerText.toLowerCase();
            if(!row.querySelector('td[colspan]')) { // Éviter la ligne "Aucune salle"
                row.style.display = text.includes(input) ? '' : 'none';
            }
        });
    }

    $(document).on('change', '.change-statut', function() {
        let salleId = $(this).data('id');
        let nouveauStatut = $(this).val();
        let selectElement = $(this);
        let toastEl = document.getElementById('statusToast');
        let toast = new bootstrap.Toast(toastEl);

        $.ajax({
            url: `/salles/${salleId}/statut`,
            type: 'PATCH',
            data: { 
                _token: '{{ csrf_token() }}', 
                statut: nouveauStatut 
            },
            success: function(response) {
                let colors = {
                    'Libre': '#d1e7dd',
                    'Occupée': '#f8d7da',
                    'Maintenance': '#fff3cd',
                    'Partielle': '#cff4fc'
                };
                selectElement.css('background-color', colors[nouveauStatut]);

                $('#toastMessage').text(response.message || 'Statut mis à jour avec succès');
                $('#statusToast').removeClass('bg-success bg-danger bg-warning bg-info text-dark');
                
                let toastClass = 'bg-success';
                if(nouveauStatut === 'Occupée') toastClass = 'bg-danger';
                if(nouveauStatut === 'Maintenance') toastClass = 'bg-warning text-dark';
                if(nouveauStatut === 'Partielle') toastClass = 'bg-info text-dark';
                
                $('#statusToast').addClass(toastClass);
                toast.show();

                // Si maintenance, on peut recharger la page pour mettre à jour les compteurs
                if(nouveauStatut === 'Maintenance') {
                    setTimeout(() => location.reload(), 1500);
                }
            },
            error: function() {
                $('#toastMessage').text('Erreur lors de la mise à jour du statut');
                $('#statusToast').addClass('bg-danger');
                toast.show();
            }
        });
    });
</script>
@endpush