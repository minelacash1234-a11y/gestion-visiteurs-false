@extends('layouts.principal')

@section('title', 'Gestion du Personnel - Agents')

@section('content')
<div class="container-fluid py-4">

    {{-- 1. EN-TÊTE & ACTIONS --}}
    <div class="row g-3 mb-4 align-items-center">
        <div class="col-md-6">
            <h4 class="fw-bold text-dark mb-1">
                <i class="bi bi-person-badge-fill me-2 text-primary"></i>Répertoire des Agents
            </h4>
            <p class="text-muted small mb-0">Gestion centralisée du personnel, des services et des accès sécurisés.</p>
        </div>
        <div class="col-md-6 text-md-end">
            <button class="btn btn-primary rounded-pill px-4 shadow-sm" onclick="ouvrirModalAjout()">
                <i class="bi bi-plus-lg me-1"></i> Ajouter un Agent
            </button>
        </div>
    </div>

    {{-- Alertes avec Auto-fermeture (JS en bas) --}}
    @if(session('success'))
        <div id="alert-success" class="alert alert-success border-0 shadow-sm rounded-4 mb-4 d-flex align-items-center alert-dismissible fade show">
            <i class="bi bi-check-circle-fill me-2"></i>
            <div>{{ session('success') }}</div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if ($errors->any())
        <div id="alert-error" class="alert alert-danger border-0 shadow-sm rounded-4 mb-4 alert-dismissible fade show">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li><i class="bi bi-exclamation-triangle-fill me-2"></i>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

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
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4 py-3 border-0 text-uppercase small fw-bold text-muted">#</th>
                            <th class="border-0 text-uppercase small fw-bold text-muted">Agent & Matricule</th>
                            <th class="border-0 text-uppercase small fw-bold text-muted">Contact / Email</th>
                            <th class="border-0 text-uppercase small fw-bold text-muted">Service & Localisation</th>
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
                                                : "https://ui-avatars.com/api/?name=" . urlencode($agent->nom_complet) . "&background=0d6efd&color=fff";
                                        @endphp
                                        <img src="{{ $photoUrl }}" class="rounded-circle object-fit-cover shadow-sm border" width="45" height="45" alt="Avatar">
                                        <span class="position-absolute bottom-0 end-0 p-1 {{ $agent->statut == 'Actif' ? 'bg-success' : 'bg-danger' }} border border-white rounded-circle shadow-sm"></span>
                                    </div>
                                    <div class="ms-3">
                                        <div class="fw-bold text-dark mb-0">{{ $agent->nom_complet }}</div>
                                        <code class="small text-primary fw-bold">{{ $agent->matricule ?? 'NON GÉNÉRÉ' }}</code>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="small fw-semibold text-dark"><i class="bi bi-telephone me-1 text-muted"></i>{{ $agent->telephone }}</div>
                                <div class="small text-muted"><i class="bi bi-envelope me-1"></i>{{ $agent->email ?? 'N/A' }}</div>
                            </td>
                            <td>
                                <div class="mb-1 fw-bold small text-dark">{{ $agent->service->nom ?? 'Service non défini' }}</div>
                                <div class="d-flex gap-1 flex-wrap">
                                    <span class="badge bg-info-subtle text-info border border-info-subtle fw-normal small">
                                        <i class="bi bi-layers me-1"></i>Étage {{ $agent->etage_nom }}
                                    </span>
                                    <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle fw-normal small">
                                        <i class="bi bi-door-closed me-1"></i>Bureau: {{ $agent->salle->nom ?? 'Non affecté' }}
                                    </span>
                                </div>
                            </td>
                            <td>
                                <span class="badge {{ $agent->statut == 'Actif' ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger' }} px-3 py-2 rounded-pill">
                                    ● {{ $agent->statut }}
                                </span>
                            </td>
                            <td class="pe-4 text-end">
                                <div class="dropdown">
                                    <button class="btn btn-light btn-sm rounded-circle border shadow-sm" data-bs-toggle="dropdown">
                                        <i class="bi bi-three-dots-vertical"></i>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end border-0 shadow rounded-3">
                                        <li>
                                            <a class="dropdown-item small py-2" href="javascript:void(0)" onclick='voirAgent(@json($agent->load(["service", "salle"])))'>
                                                <i class="bi bi-eye me-2 text-info"></i> Voir la fiche
                                            </a>
                                        </li>
                                        <li>
                                            <a class="dropdown-item small py-2 btn-edit" href="javascript:void(0)" 
                                               data-agent='@json($agent)'
                                               data-url="{{ route('agents.update', $agent->id) }}">
                                                <i class="bi bi-pencil me-2 text-warning"></i> Modifier
                                            </a>
                                        </li>
                                        <li><hr class="dropdown-divider"></li>
                                        <li>
                                            <button onclick="confirmerSuppression('{{ $agent->id }}', '{{ addslashes($agent->nom_complet) }}')" class="dropdown-item small py-2 text-danger">
                                                <i class="bi bi-trash me-2"></i> Supprimer
                                            </button>
                                        </li>
                                    </ul>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <div class="py-4">
                                    <i class="bi bi-person-x fs-1 text-muted"></i>
                                    <p class="text-muted mt-2">Aucun agent trouvé dans la base.</p>
                                </div>
                            </td>
                        </tr>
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
<div class="modal fade" id="modalAgent" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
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
                    <div class="row g-4">
                        <div class="col-12">
                            <h6 class="text-primary fw-bold small text-uppercase mb-3"><i class="bi bi-info-circle me-2"></i>Informations Personnelles</h6>
                            <div class="row g-3">
                                <div class="col-md-8">
                                    <label class="small fw-bold mb-1">Nom Complet <span class="text-danger">*</span></label>
                                    <input type="text" name="nom_complet" class="form-control border-1 shadow-none" required placeholder="Ex: Jean ZONGO">
                                </div>
                                <div class="col-md-4">
                                    <label class="small fw-bold mb-1">Photo de profil</label>
                                    <input type="file" name="photo" class="form-control border-1 shadow-none" accept="image/*">
                                </div>
                                <div class="col-md-6">
                                    <label class="small fw-bold mb-1">Email Professionnel</label>
                                    <input type="email" name="email" class="form-control border-1 shadow-none" placeholder="agent@fcpb.bf">
                                </div>
                                <div class="col-md-6">
                                    <label class="small fw-bold mb-1">Téléphone <span class="text-danger">*</span></label>
                                    <input type="text" name="telephone" class="form-control border-1 shadow-none" required placeholder="+226 XX XX XX XX">
                                </div>
                            </div>
                        </div>

                        <div class="col-12">
                            <h6 class="text-primary fw-bold small text-uppercase mb-3 mt-2"><i class="bi bi-geo-alt-fill me-2"></i>Affectation & Emplacement</h6>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="small fw-bold mb-1">Bureau / Salle <span class="text-danger">*</span></label>
                                    <select name="salle_id" id="select_salle" class="form-select border-1 shadow-none" required>
                                        <option value="" disabled selected>-- Choisir le bureau --</option>
                                        @foreach($salles as $salle)
                                            <option value="{{ $salle->id }}">
                                                {{ $salle->nom }} (Étage: {{ $salle->etage ?? 'RDC' }})
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-6">
                                    <label class="small fw-bold mb-1">Service d'affectation <span class="text-danger">*</span></label>
                                    <select name="service_id" id="select_service" class="form-select border-1 shadow-none" required>
                                        <option value="" disabled selected>-- Choisir le service --</option>
                                        @foreach($services as $service)
                                            <option value="{{ $service->id }}">
                                                Service {{ $service->nom }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-6">
                                    <label class="small fw-bold mb-1">Fonction Précise <span class="text-danger">*</span></label>
                                    <input type="text" name="fonction" class="form-control border-1 shadow-none" required placeholder="Ex: Analyste financier">
                                </div>

                                <div class="col-md-6 d-flex align-items-end justify-content-end">
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="statut" id="statutActif" value="Actif" checked>
                                        <label class="form-check-label small fw-bold text-success" for="statutActif">Actif</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="statut" id="statutInactif" value="Inactif">
                                        <label class="form-check-label small fw-bold text-danger" for="statutInactif">Inactif</label>
                                    </div>
                                </div>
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
    // --- 1. GESTION DES NOTIFICATIONS (AUTO-HIDE) ---
    document.addEventListener('DOMContentLoaded', function() {
        // Liste des alertes à faire disparaître
        const alerts = document.querySelectorAll('.alert-success, .alert-danger');
        
        alerts.forEach(function(alert) {
            setTimeout(function() {
                // Animation de sortie en fondu
                alert.style.transition = "opacity 0.6s ease, transform 0.6s ease";
                alert.style.opacity = "0";
                alert.style.transform = "translateY(-20px)";
                
                // Suppression définitive du DOM après l'animation
                setTimeout(() => {
                    const bsAlert = new bootstrap.Alert(alert);
                    bsAlert.close();
                }, 600);
            }, 4000); // 4 secondes de visibilité
        });
    });

    // --- 2. GESTION DU MODAL ET FORMULAIRE ---
    const modalElement = document.getElementById('modalAgent');
    const modalAgent = new bootstrap.Modal(modalElement);
    const form = document.getElementById('formAgent');

    function ouvrirModalAjout() {
        document.getElementById('modalTitle').innerHTML = '<i class="bi bi-person-plus-fill me-2 text-primary"></i>Ajouter un nouvel agent';
        form.action = "{{ route('agents.store') }}";
        form.reset();
        document.getElementById('methodField').innerHTML = '';
        modalAgent.show();
    }

    $(document).on('click', '.btn-edit', function() {
        const agent = $(this).data('agent');
        const url = $(this).data('url');

        document.getElementById('modalTitle').innerHTML = '<i class="bi bi-pencil-square me-2 text-warning"></i>Modifier le profil';
        form.action = url;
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

    // --- 3. FICHE AGENT (AVEC RAPPEL HORAIRES) ---
    function voirAgent(agent) {
        const etage = (agent.salle && agent.salle.etage) ? agent.salle.etage : 'RDC';
        const photoUrl = agent.photo 
            ? `/storage/${agent.photo}` 
            : `https://ui-avatars.com/api/?name=${encodeURIComponent(agent.nom_complet)}&background=0d6efd&color=fff`;

        Swal.fire({
            title: `<strong>Fiche de l'Agent</strong>`,
            html: `
                <div class="text-center mb-3">
                    <img src="${photoUrl}" class="rounded-circle shadow border" style="width: 90px; height: 90px; object-fit: cover;">
                    <h5 class="mt-3 mb-0 text-dark fw-bold">${agent.nom_complet}</h5>
                    <code class="text-primary fw-bold d-block mt-1">${agent.matricule || 'N/A'}</code>
                </div>
                <div class="text-start p-3 bg-light rounded-3 border small">
                    <div class="mb-2"><i class="bi bi-briefcase me-2 text-primary"></i><b>Service:</b> ${agent.service ? agent.service.nom : 'Non défini'}</div>
                    <div class="mb-2"><i class="bi bi-layers me-2 text-primary"></i><b>Étage:</b> ${etage}</div>
                    <div class="mb-2"><i class="bi bi-door-closed me-2 text-primary"></i><b>Bureau:</b> ${agent.salle ? agent.salle.nom : 'Non affecté'}</div>
                    <div class="mb-2"><i class="bi bi-telephone me-2 text-primary"></i><b>Contact:</b> ${agent.telephone}</div>
                    <div class="mb-2"><i class="bi bi-envelope me-2 text-primary"></i><b>Email:</b> ${agent.email || 'N/A'}</div>
                    
                    <div class="alert alert-warning py-2 mt-3 mb-0 border-0 shadow-none" style="font-size: 0.75rem;">
                        <i class="bi bi-clock-fill me-2"></i>
                        <b>Disponibilité Professionnelle :</b><br>
                        • Lun-Ven : 08h00 - 12h30 | 13h30 - 16h00<br>
                        • Sam-Dim : Aucun rendez-vous possible.
                    </div>
                </div>
            `,
            confirmButtonText: 'Fermer',
            confirmButtonColor: '#0d6efd'
        });
    }

    // --- 4. SUPPRESSION ---
    function confirmerSuppression(id, nom) {
        Swal.fire({
            title: 'Supprimer ' + nom + ' ?',
            text: "Attention : Cette action est irréversible.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            confirmButtonText: 'Oui, supprimer',
            cancelButtonText: 'Annuler'
        }).then((result) => {
            if (result.isConfirmed) {
                fetch(`/administration/agents/${id}`, {
                    method: 'DELETE',
                    headers: { 
                        'X-CSRF-TOKEN': '{{ csrf_token() }}', 
                        'Accept': 'application/json' 
                    }
                })
                .then(r => r.json())
                .then(data => {
                    if (data.status === 'success') {
                        Swal.fire('Supprimé !', data.message, 'success').then(() => location.reload());
                    } else {
                        Swal.fire('Erreur', data.message, 'error');
                    }
                });
            }
        });
    }
</script>
@endpush