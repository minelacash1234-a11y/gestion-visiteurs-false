@extends('layouts.principal')

@section('title', 'Gestion du Personnel - Agents')

{{-- Style correctif pour les menus d'actions coupés --}}
@push('styles')
<style>
    .table-responsive { overflow: visible !important; }
    .dropdown-menu { z-index: 1060 !important; }
    /* Couleur entreprise : Vert */
    .btn-primary { background-color: #28a745 !important; border-color: #28a745 !important; }
    .text-primary { color: #28a745 !important; }
    .bg-primary-subtle { background-color: rgba(40, 167, 69, 0.1) !important; }
</style>
@endpush

@section('content')
<div class="container-fluid py-4">

    {{-- 1. EN-TÊTE & ACTIONS --}}
    <div class="row g-3 mb-4 align-items-center">
        <div class="col-md-6">
            <h4 class="fw-bold text-dark mb-1">
                <i class="bi bi-person-badge-fill me-2 text-primary"></i>Répertoire des Agents
            </h4>
            <p class="text-muted small mb-0">Gestion centralisée du personnel et des services.</p>
        </div>
        <div class="col-md-6 text-md-end">
            <button class="btn btn-primary rounded-pill px-4 shadow-sm" onclick="ouvrirModalAjout()">
                <i class="bi bi-plus-lg me-1"></i> Ajouter un Agent
            </button>
        </div>
    </div>
    {{-- 2. BLOC STATISTIQUES --}}
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 bg-white p-3">
                <div class="d-flex align-items-center">
                    <div class="bg-primary-subtle text-primary rounded-3 p-3"><i class="bi bi-people-fill fs-4"></i></div>
                    <div class="ms-3">
                        <h6 class="text-muted small mb-0">Total Agents</h6>
                        <h4 class="fw-bold mb-0">{{ $agents->total() }}</h4>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 bg-white p-3">
                <div class="d-flex align-items-center">
                    <div class="bg-success-subtle text-success rounded-3 p-3"><i class="bi bi-check-circle-fill fs-4"></i></div>
                    <div class="ms-3">
                        <h6 class="text-muted small mb-0">Comptes Actifs</h6>
                        <h4 class="fw-bold mb-0">{{ $stats['actifs'] ?? 0 }}</h4>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 bg-white p-3">
                <div class="d-flex align-items-center">
                    <div class="bg-info-subtle text-info rounded-3 p-3"><i class="bi bi-building fs-4"></i></div>
                    <div class="ms-3">
                        <h6 class="text-muted small mb-0">Services</h6>
                        <h4 class="fw-bold mb-0">{{ $services->count() }}</h4>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- 3. TABLEAU DES AGENTS --}}
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4 py-3 border-0 text-uppercase small fw-bold text-muted">#</th>
                            <th class="border-0 text-uppercase small fw-bold text-muted">Agent & Matricule</th>
                            <th class="border-0 text-uppercase small fw-bold text-muted">Contact / Email</th>
                            <th class="border-0 text-uppercase small fw-bold text-muted">Service & Bureau</th>
                            <th class="border-0 text-uppercase small fw-bold text-muted">Statut</th>
                            <th class="pe-4 border-0 text-uppercase small fw-bold text-muted text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($agents as $agent)
                        <tr>
                            <td class="ps-4 fw-bold text-muted">{{ ($agents->currentPage() - 1) * $agents->perPage() + $loop->iteration }}</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="position-relative">
                                        @php
                                            $photoUrl = ($agent->photo) 
                                                ? asset('storage/' . $agent->photo) 
                                                : "https://ui-avatars.com/api/?name=" . urlencode($agent->nom_complet) . "&background=28a745&color=fff";
                                        @endphp
                                        <img src="{{ $photoUrl }}" class="rounded-circle object-fit-cover shadow-sm border" width="45" height="45">
                                        <span class="position-absolute bottom-0 end-0 p-1 {{ $agent->statut == 'Actif' ? 'bg-success' : 'bg-danger' }} border border-white rounded-circle"></span>
                                    </div>
                                    <div class="ms-3">
                                        <div class="fw-bold text-dark mb-0">{{ $agent->nom_complet }}</div>
                                        <code class="small text-primary fw-bold">{{ $agent->matricule ?? 'NON GÉNÉRÉ' }}</code>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="small fw-semibold text-dark">{{ $agent->telephone }}</div>
                                <div class="small text-muted">{{ $agent->email ?? 'N/A' }}</div>
                            </td>
                            <td>
                                <div class="mb-1 fw-bold small text-dark">{{ $agent->service->nom ?? 'N/A' }}</div>
                                <span class="badge bg-light text-dark border fw-normal small">
                                    Bureau: {{ $agent->salle->nom ?? 'N/A' }} (Étage {{ $agent->etage_nom }})
                                </span>
                            </td>
                            <td>
                                <span class="badge {{ $agent->statut == 'Actif' ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger' }} px-3 py-2 rounded-pill">
                                    {{ $agent->statut }}
                                </span>
                            </td>
                            <td class="pe-4 text-end">
                                <div class="dropdown">
                                    <button class="btn btn-light btn-sm rounded-circle border shadow-sm" data-bs-toggle="dropdown" aria-expanded="false">
                                        <i class="bi bi-three-dots-vertical"></i>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end border-0 shadow rounded-3">
                                        <li><a class="dropdown-item py-2" href="javascript:void(0)" onclick='voirAgent(@json($agent->load(["service", "salle"])))'><i class="bi bi-eye me-2 text-info"></i> Voir la fiche</a></li>
                                        <li><a class="dropdown-item py-2 btn-edit" href="javascript:void(0)" data-agent='@json($agent)' data-url="{{ route('agents.update', $agent->id) }}"><i class="bi bi-pencil me-2 text-warning"></i> Modifier</a></li>
                                        <li><hr class="dropdown-divider"></li>
                                        <li><button onclick="confirmerSuppression('{{ $agent->id }}', '{{ addslashes($agent->nom_complet) }}')" class="dropdown-item py-2 text-danger"><i class="bi bi-trash me-2"></i> Supprimer</button></li>
                                    </ul>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="6" class="text-center py-5 text-muted">Aucun agent trouvé.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="p-4 border-top">
                {{ $agents->links() }}
            </div>
        </div>
    </div>
</div>

{{-- 4. MODAL UNIQUE (AJOUT/MODIF) --}}
<div class="modal fade" id="modalAgent" data-bs-backdrop="static" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header bg-light border-0 p-4">
                <h5 class="fw-bold mb-0" id="modalTitle">Nouvel Agent</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="formAgent" action="{{ route('agents.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div id="methodField"></div>
                
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-md-8">
                            <label class="small fw-bold mb-1">Nom Complet <span class="text-danger">*</span></label>
                            <input type="text" name="nom_complet" class="form-control @error('nom_complet') is-invalid @enderror" value="{{ old('nom_complet') }}" required>
                            @error('nom_complet') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-4">
                            <label class="small fw-bold mb-1">Photo (Max 64 Mo)</label>
                            <input type="file" name="photo" class="form-control @error('photo') is-invalid @enderror">
                            @error('photo') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="small fw-bold mb-1">Email Professionnel</label>
                            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}">
                            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="small fw-bold mb-1">Téléphone <span class="text-danger">*</span></label>
                            <input type="text" name="telephone" class="form-control @error('telephone') is-invalid @enderror" value="{{ old('telephone') }}" required>
                            @error('telephone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="small fw-bold mb-1">Bureau / Salle <span class="text-danger">*</span></label>
                            <select name="salle_id" class="form-select @error('salle_id') is-invalid @enderror" required>
                                <option value="" disabled selected>-- Choisir --</option>
                                @foreach($salles as $salle)
                                    <option value="{{ $salle->id }}">{{ $salle->nom }} (Étage: {{ $salle->etage ?? 'RDC' }})</option>
                                @endforeach
                            </select>
                            @error('salle_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="small fw-bold mb-1">Service <span class="text-danger">*</span></label>
                            <select name="service_id" class="form-select @error('service_id') is-invalid @enderror" required>
                                <option value="" disabled selected>-- Choisir --</option>
                                @foreach($services as $service)
                                    <option value="{{ $service->id }}">{{ $service->nom }}</option>
                                @endforeach
                            </select>
                            @error('service_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="small fw-bold mb-1">Fonction <span class="text-danger">*</span></label>
                            <input type="text" name="fonction" class="form-control @error('fonction') is-invalid @enderror" value="{{ old('fonction') }}" required>
                        </div>
                        <div class="col-md-6 d-flex align-items-end justify-content-center">
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="statut" id="statutActif" value="Actif" checked>
                                <label class="form-check-label text-success fw-bold" for="statutActif">Actif</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="statut" id="statutInactif" value="Inactif">
                                <label class="form-check-label text-danger fw-bold" for="statutInactif">Inactif</label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 p-4 pt-0">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4 fw-bold shadow">ENREGISTRER</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Si des erreurs de validation existent, on réouvre le modal automatiquement
    @if ($errors->any())
        $(document).ready(function() {
            var myModal = new bootstrap.Modal(document.getElementById('modalAgent'));
            myModal.show();
        });
    @endif

    // Animation auto-hide notifications
    document.addEventListener('DOMContentLoaded', function() {
        setTimeout(() => {
            $('.alert').fadeOut(600);
        }, 4000);
    });

    const modalAgent = new bootstrap.Modal(document.getElementById('modalAgent'));
    const form = document.getElementById('formAgent');

    function ouvrirModalAjout() {
        document.getElementById('modalTitle').innerHTML = '<i class="bi bi-person-plus-fill me-2 text-primary"></i>Ajouter un agent';
        form.action = "{{ route('agents.store') }}";
        form.reset();
        document.getElementById('methodField').innerHTML = '';
        modalAgent.show();
    }

    $(document).on('click', '.btn-edit', function() {
        const agent = $(this).data('agent');
        document.getElementById('modalTitle').innerHTML = '<i class="bi bi-pencil-square me-2 text-warning"></i>Modifier le profil';
        form.action = $(this).data('url');
        document.getElementById('methodField').innerHTML = '@method("PUT")';
        
        form.querySelector('[name="nom_complet"]').value = agent.nom_complet;
        form.querySelector('[name="email"]').value = agent.email || '';
        form.querySelector('[name="telephone"]').value = agent.telephone;
        form.querySelector('[name="fonction"]').value = agent.fonction;
        form.querySelector('[name="service_id"]').value = agent.service_id;
        form.querySelector('[name="salle_id"]').value = agent.salle_id;
        
        document.getElementById('statutActif').checked = (agent.statut === 'Actif');
        document.getElementById('statutInactif').checked = (agent.statut === 'Inactif');
        modalAgent.show();
    });

    function voirAgent(agent) {
        Swal.fire({
            title: `<strong>Fiche de l'Agent</strong>`,
            html: `
                <div class="text-start p-3 bg-light rounded-3 border small">
                    <div class="mb-2"><b>Nom:</b> ${agent.nom_complet}</div>
                    <div class="mb-2"><b>Service:</b> ${agent.service ? agent.service.nom : 'N/A'}</div>
                    <div class="mb-2"><b>Bureau:</b> ${agent.salle ? agent.salle.nom : 'N/A'}</div>
                    <div class="mb-2"><b>Contact:</b> ${agent.telephone}</div>
                    <div class="alert alert-warning py-2 mt-3 mb-0" style="font-size: 0.7rem;">
                        <i class="bi bi-clock"></i> Pause : 12h30 - 13h30
                    </div>
                </div>`,
            confirmButtonText: 'Fermer',
            confirmButtonColor: '#28a745'
        });
    }

    function confirmerSuppression(id, nom) {
        Swal.fire({
            title: 'Supprimer ' + nom + ' ?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            confirmButtonText: 'Supprimer'
        }).then((result) => {
            if (result.isConfirmed) {
                fetch(`/administration/agents/${id}`, {
                    method: 'DELETE',
                    headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' }
                }).then(r => r.json()).then(data => {
                    if (data.status === 'success') location.reload();
                    else Swal.fire('Erreur', data.message, 'error');
                });
            }
        });
    }
</script>
@endpush