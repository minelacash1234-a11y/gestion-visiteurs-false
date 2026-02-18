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
            <p class="text-muted small mb-0">Gestion centralisée du personnel, des services et des accès.</p>
        </div>
        <div class="col-md-6 text-md-end">
            <button class="btn btn-primary rounded-pill px-4 shadow-sm" onclick="ouvrirModalAjout()">
                <i class="bi bi-plus-lg me-1"></i> Ajouter un Agent
            </button>
        </div>
    </div>

    {{-- Affichage des alertes de succès ou d'erreur --}}
    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm rounded-4 mb-4">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger border-0 shadow-sm rounded-4 mb-4">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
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
    <div class="card border-0 shadow-sm rounded-4">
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
                            {{-- Numérotation commençant à 1 [cite: 2026-01-31] --}}
                            <td class="ps-4 fw-bold text-muted">{{ ($agents->currentPage() - 1) * $agents->perPage() + $loop->iteration }}</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="position-relative">
                                        @php
                                            $photoUrl = ($agent->photo && Storage::disk('public')->exists($agent->photo)) 
                                                ? asset('storage/' . $agent->photo) 
                                                : "https://ui-avatars.com/api/?name=" . urlencode($agent->nom_complet) . "&background=2d8a42&color=fff";
                                        @endphp
                                        <img src="{{ $photoUrl }}" class="rounded-circle object-fit-cover shadow-sm border" width="45" height="45" alt="Avatar">
                                        <span class="position-absolute bottom-0 end-0 p-1 {{ $agent->statut == 'Actif' ? 'bg-success' : 'bg-danger' }} border border-white rounded-circle"></span>
                                    </div>
                                    <div class="ms-3">
                                        <div class="fw-bold text-dark mb-0">{{ $agent->nom_complet }}</div>
                                        <code class="small text-primary fw-bold">{{ $agent->matricule ?? 'N/A' }}</code>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="small fw-semibold">{{ $agent->telephone }}</div>
                                <div class="small text-muted text-lowercase">{{ $agent->email ?? 'Sans email' }}</div>
                            </td>
                            <td>
                                <div class="mb-1 fw-bold small text-dark">{{ $agent->service->nom ?? 'Indépendant' }}</div>
                                @if($agent->service)
                                    <span class="text-muted small">
                                        <i class="bi bi-geo-alt"></i> Étage {{ $agent->service->etage }}
                                    </span>
                                @endif
                            </td>
                            <td>
                                <span class="badge {{ $agent->statut == 'Actif' ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger' }} px-3 py-2 rounded-pill">
                                    ● {{ $agent->statut }}
                                </span>
                            </td>
                            <td class="pe-4 text-end">
                                <div class="dropdown">
                                    <button class="btn btn-light btn-sm rounded-circle" data-bs-toggle="dropdown">
                                        <i class="bi bi-three-dots-vertical"></i>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end border-0 shadow-sm rounded-3">
                                        <li>
                                            <a class="dropdown-item small" href="javascript:void(0)" onclick='voirAgent(@json($agent->load('service')))'>
                                                <i class="bi bi-eye me-2 text-info"></i> Voir la fiche
                                            </a>
                                        </li>
                                        <li>
                                            <a class="dropdown-item small btn-edit" href="javascript:void(0)" 
                                               data-agent='@json($agent)'
                                               data-url="{{ route('agents.update', $agent->id) }}">
                                                <i class="bi bi-pencil me-2 text-warning"></i> Modifier
                                            </a>
                                        </li>
                                        <li><hr class="dropdown-divider"></li>
                                        <li>
                                            <button onclick="confirmerSuppression('{{ $agent->id }}', '{{ addslashes($agent->nom_complet) }}')" class="dropdown-item small text-danger">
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
                                <i class="bi bi-people fs-1 text-muted d-block mb-2"></i>
                                <span class="text-muted">Aucun agent enregistré dans le répertoire.</span>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="p-3">
                {{ $agents->links() }}
            </div>
        </div>
    </div>
</div>

{{-- 4. MODAL UNIQUE (AJOUT/MODIF) --}}
<div class="modal fade" id="modalAgent" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-0 p-4 pb-0">
                <h5 class="fw-bold mb-0" id="modalTitle">Nouvel Agent</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="formAgent" action="{{ route('agents.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div id="methodField"></div>
                
                <div class="modal-body p-4">
                    <h6 class="text-primary fw-bold small text-uppercase mb-3 border-bottom pb-2">1. État Civil & Photo</h6>
                    <div class="row g-3 mb-4">
                        <div class="col-md-8">
                            <label class="small fw-bold mb-1">Nom Complet *</label>
                            <input type="text" name="nom_complet" class="form-control border-0 bg-light" required>
                        </div>
                        <div class="col-md-4">
                            <label class="small fw-bold mb-1">Photo</label>
                            <input type="file" name="photo" class="form-control border-0 bg-light" accept="image/*">
                        </div>
                        <div class="col-md-6">
                            <label class="small fw-bold mb-1">Email (pour notifications)</label>
                            <input type="email" name="email" class="form-control border-0 bg-light">
                        </div>
                        <div class="col-md-6">
                            <label class="small fw-bold mb-1">Téléphone *</label>
                            <input type="text" name="telephone" class="form-control border-0 bg-light" required>
                        </div>
                    </div>

                    <h6 class="text-primary fw-bold small text-uppercase mb-3 border-bottom pb-2">2. Affectation & Service</h6>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="small fw-bold mb-1">Service d'affectation *</label>
                            <select name="service_id" class="form-select border-0 bg-light" required>
                                <option value="" disabled selected>-- Choisir le service --</option>
                                @foreach($services as $service)
                                    <option value="{{ $service->id }}">{{ $service->nom }} (Étage {{ $service->etage }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="small fw-bold mb-1">Fonction Précise *</label>
                            <input type="text" name="fonction" class="form-control border-0 bg-light" required placeholder="Ex: Chef Comptable...">
                        </div>
                        <div class="col-md-6">
                            <label class="small fw-bold mb-1">Rôle / Accès *</label>
                            <select name="role" class="form-select border-0 bg-light" required>
                                <option value="Agent standard">Agent standard</option>
                                <option value="Chef de Service">Chef de Service</option>
                                <option value="Réceptionniste">Réceptionniste</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="small fw-bold mb-1">Statut du compte</label>
                            <select name="statut" class="form-select border-0 bg-light">
                                <option value="Actif">Actif</option>
                                <option value="Inactif">Inactif / Suspendu</option>
                            </select>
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
    const modalElement = document.getElementById('modalAgent');
    const modalAgent = new bootstrap.Modal(modalElement);
    const form = document.getElementById('formAgent');

    function ouvrirModalAjout() {
        document.getElementById('modalTitle').innerHTML = '<i class="bi bi-person-plus-fill me-2 text-primary"></i>Nouvel Agent';
        form.action = "{{ route('agents.store') }}";
        form.reset();
        document.getElementById('methodField').innerHTML = '';
        modalAgent.show();
    }

    $(document).on('click', '.btn-edit', function() {
        const agent = $(this).data('agent');
        const url = $(this).data('url');

        document.getElementById('modalTitle').innerHTML = '<i class="bi bi-pencil-square me-2 text-warning"></i>Modifier l\'agent';
        form.action = url;
        document.getElementById('methodField').innerHTML = '@method("PUT")';

        form.querySelector('[name="nom_complet"]').value = agent.nom_complet;
        form.querySelector('[name="email"]').value = agent.email || '';
        form.querySelector('[name="telephone"]').value = agent.telephone;
        form.querySelector('[name="fonction"]').value = agent.fonction;
        form.querySelector('[name="service_id"]').value = agent.service_id;
        form.querySelector('[name="role"]').value = agent.role || 'Agent standard';
        form.querySelector('[name="statut"]').value = agent.statut;

        modalAgent.show();
    });

    function voirAgent(agent) {
        const photoUrl = agent.photo 
            ? `/storage/${agent.photo}` 
            : `https://ui-avatars.com/api/?name=${encodeURIComponent(agent.nom_complet)}&background=2d8a42&color=fff`;

        Swal.fire({
            title: `<strong>Fiche Agent</strong>`,
            html: `
                <div class="text-center mb-3">
                    <img src="${photoUrl}" class="rounded-circle shadow-sm border" style="width: 90px; height: 90px; object-fit: cover;">
                    <h5 class="mt-2 mb-0"><strong>${agent.nom_complet}</strong></h5>
                    <code class="text-primary fw-bold">${agent.matricule || 'Génération auto...'}</code>
                </div>
                <div class="text-start small p-3 bg-light rounded shadow-sm">
                    <p class="mb-2"><i class="bi bi-building me-2 text-muted"></i><b>Service:</b> ${agent.service ? agent.service.nom : 'Non défini'}</p>
                    <p class="mb-2"><i class="bi bi-telephone me-2 text-muted"></i><b>Contact:</b> ${agent.telephone}</p>
                    <p class="mb-2"><i class="bi bi-envelope me-2 text-muted"></i><b>Email:</b> ${agent.email || 'N/A'}</p>
                    <p class="mb-0"><i class="bi bi-geo-alt me-2 text-muted"></i><b>Localisation:</b> ${agent.service ? 'Étage ' + agent.service.etage : 'N/A'}</p>
                    <hr>
                    <div class="alert alert-warning py-2 mb-0 border-0 shadow-none" style="font-size: 0.75rem;">
                        <i class="bi bi-clock-history me-1"></i>
                        <b>Disponibilité :</b> Pas de rendez-vous entre 12h30-13h30 & après 16h00. Samedis et dimanches non-ouvrables.
                    </div>
                </div>
            `,
            confirmButtonText: 'Fermer',
            confirmButtonColor: '#0d6efd'
        });
    }

    function confirmerSuppression(id, nom) {
        Swal.fire({
            title: 'Supprimer ' + nom + ' ?',
            text: "Cette action est irréversible et pourrait échouer si l'agent a des visites liées.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            confirmButtonText: 'Oui, supprimer',
            cancelButtonText: 'Annuler'
        }).then((result) => {
            if (result.isConfirmed) {
                // Utilisation de Fetch pour une suppression propre en AJAX avec gestion d'erreur
                fetch(`/administration/agents/${id}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.status === 'success') {
                        Swal.fire('Supprimé !', data.message, 'success').then(() => location.reload());
                    } else {
                        Swal.fire('Erreur', data.message, 'error');
                    }
                })
                .catch(() => Swal.fire('Erreur', 'Impossible de joindre le serveur.', 'error'));
            }
        });
    }
</script>
@endpush