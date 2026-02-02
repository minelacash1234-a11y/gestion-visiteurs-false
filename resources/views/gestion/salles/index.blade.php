@extends('layouts.principal')

@section('title', 'Gestion des Salles')

@section('contenu')
<div class="container-fluid py-4">
    {{-- 1. CARTES DE STATISTIQUES DYNAMIQUES --}}
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm text-white" style="background: linear-gradient(135deg, #084298, #0d6efd); border-radius: 15px;">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <h6 class="small text-uppercase opacity-75 mb-1">Total Salles</h6>
                        <h2 class="fw-bold mb-0" id="stat-total">{{ $stats['total'] }}</h2>
                    </div>
                    <div class="stat-icon-pro">
                        <i class="bi bi-door-closed fs-2 opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm text-white" style="background: linear-gradient(135deg, #0f5132, #198754); border-radius: 15px;">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <h6 class="small text-uppercase opacity-75 mb-1">Disponibles</h6>
                        <h2 class="fw-bold mb-0" id="stat-dispo">{{ $stats['disponibles'] }}</h2>
                    </div>
                    <div class="stat-icon-pro">
                        <i class="bi bi-check-circle fs-2 opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm text-white" style="background: linear-gradient(135deg, #f59e0b, #fbbf24); border-radius: 15px;">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <h6 class="small text-uppercase opacity-75 mb-1">Occupées</h6>
                        <h2 class="fw-bold mb-0" id="stat-occupe">{{ $stats['occupees'] }}</h2>
                    </div>
                    <div class="stat-icon-pro">
                        <i class="bi bi-people fs-2 opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- 2. TABLEAU DES SALLES --}}
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-header bg-white py-3 border-0">
            <div class="row align-items-center">
                <div class="col-md-4">
                    <h5 class="fw-bold m-0 text-dark">Répertoire des Salles</h5>
                </div>
                
                <div class="col-md-4">
                    <div class="input-group input-group-sm border rounded-pill px-2 bg-light">
                        <span class="input-group-text bg-transparent border-0"><i class="bi bi-search text-muted"></i></span>
                        <input type="text" id="searchSalle" class="form-control bg-transparent border-0" 
                               placeholder="Rechercher une salle..." onkeyup="filterSalles()">
                    </div>
                </div>

                <div class="col-md-4 text-end">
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
                        <th class="ps-3">N°</th>
                        <th>Nom / Bureau</th>
                        <th>Étage</th>
                        <th>Capacité</th>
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
                        <td><i class="bi bi-people me-1 text-muted"></i> {{ $salle->capacite }} places</td>
                        <td>
                            <select class="form-select form-select-sm rounded-pill px-3 change-statut border-0 shadow-sm" 
                                    data-id="{{ $salle->id }}"
                                    style="width: 150px; cursor: pointer; background-color: {{ $salle->statut == 'disponible' ? '#d1e7dd' : ($salle->statut == 'occupee' ? '#f8d7da' : '#fff3cd') }};">
                                <option value="disponible" {{ $salle->statut == 'disponible' ? 'selected' : '' }}>🟢 Libre</option>
                                <option value="occupee" {{ $salle->statut == 'occupee' ? 'selected' : '' }}>🔴 Occupée</option>
                                <option value="maintenance" {{ $salle->statut == 'maintenance' ? 'selected' : '' }}>🟠 Maintenance</option>
                            </select>
                        </td>
                        <td class="text-end pe-3">
                            <form action="{{ route('salles.destroy', $salle->id) }}" method="POST" class="d-inline">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger btn-sm rounded-circle shadow-sm" onclick="return confirm('Supprimer définitivement cette salle ?')">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">
                            <i class="bi bi-inbox fs-1 d-block mb-2 opacity-25"></i>
                            Aucune salle enregistrée.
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

{{-- 3. MODAL AJOUT --}}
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
                    <label class="form-label small fw-bold">Nom de la salle</label>
                    <input type="text" name="nom" class="form-control rounded-3" placeholder="ex: Salle de conférence A" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-bold">Étage / Emplacement</label>
                    <input type="text" name="etage" class="form-control rounded-3" placeholder="ex: 1er Étage" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-bold">Capacité (personnes)</label>
                    <input type="number" name="capacite" class="form-control rounded-3" value="1" min="1">
                </div>
            </div>
            <div class="modal-footer border-0 pt-0">
                <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Annuler</button>
                <button type="submit" class="btn btn-primary rounded-pill px-4 shadow">Enregistrer</button>
            </div>
        </form>
    </div>
</div>

{{-- 4. CONTENEUR DE TOASTS --}}
<div class="toast-container position-fixed bottom-0 end-0 p-3">
    <div id="statusToast" class="toast align-items-center text-white border-0" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="d-flex">
            <div class="toast-body" id="toastMessage"></div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>
    </div>
</div>

<style>
    .stat-icon-pro { background: rgba(255, 255, 255, 0.2); padding: 12px; border-radius: 12px; }
    .form-select-sm { font-size: 0.85rem; font-weight: 500; }
    #sallesTable tbody tr:hover { background-color: #f8f9fa; transition: 0.3s; }
</style>
@endsection

@section('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    // Filtrage dynamique
    function filterSalles() {
        let input = document.getElementById('searchSalle').value.toLowerCase();
        let rows = document.querySelectorAll('#sallesTable tbody tr');
        rows.forEach(row => {
            let text = row.innerText.toLowerCase();
            row.style.display = text.includes(input) ? '' : 'none';
        });
    }

    // Changement de statut via AJAX
    $(document).on('change', '.change-statut', function() {
        let salleId = $(this).data('id');
        let nouveauStatut = $(this).val();
        let selectElement = $(this);
        let toastEl = document.getElementById('statusToast');
        let toast = new bootstrap.Toast(toastEl);

        $.ajax({
            url: `/salles/${salleId}/statut`,
            type: 'PATCH',
            data: { _token: '{{ csrf_token() }}', statut: nouveauStatut },
            success: function(response) {
                // Changement de couleur dynamique
                let bgColor = (nouveauStatut === 'disponible') ? '#d1e7dd' : (nouveauStatut === 'occupee' ? '#f8d7da' : '#fff3cd');
                selectElement.css('background-color', bgColor);

                // Toast
                $('#toastMessage').text(response.message);
                $('#statusToast').removeClass('bg-success bg-danger bg-warning text-dark').addClass(nouveauStatut === 'disponible' ? 'bg-success' : (nouveauStatut === 'occupee' ? 'bg-danger' : 'bg-warning text-dark'));
                toast.show();
                
                // Optionnel : Recharger les stats sans rafraîchir (si vous voulez être perfectionniste)
                // location.reload(); 
            },
            error: function() {
                alert('Erreur lors de la mise à jour.');
            }
        });
    });
</script>
@endsection