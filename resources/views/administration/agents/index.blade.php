@extends('layouts.principal')

@section('title', 'Gestion du Personnel - Agents')

@section('contenu')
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

    {{-- 2. BLOC STATISTIQUES --}}
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 bg-white p-3">
                <div class="d-flex align-items-center">
                    <div class="bg-primary-subtle text-primary rounded-3 p-3"><i class="bi bi-people-fill fs-4"></i></div>
                    <div class="ms-3">
                        <h6 class="text-muted small mb-0">Total Agents</h6>
                        <h4 class="fw-bold mb-0">{{ $stats['total'] ?? 0 }}</h4>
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
                        <h6 class="text-muted small mb-0">Services FCPB</h6>
                        <h4 class="fw-bold mb-0">9</h4>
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
                            <th class="ps-4 py-3 border-0 text-uppercase small fw-bold text-muted">Agent & Matricule</th>
                            <th class="border-0 text-uppercase small fw-bold text-muted">Contact / Email</th>
                            <th class="border-0 text-uppercase small fw-bold text-muted">Bureau (Salle)</th>
                            <th class="border-0 text-uppercase small fw-bold text-muted">Service & Statut</th>
                            <th class="pe-4 border-0 text-uppercase small fw-bold text-muted text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($agents as $agent)
                        <tr>
                            <td class="ps-4">
                                <div class="d-flex align-items-center">
                                    <div class="position-relative">
                                        @php
                                            $photoPath = ($agent->photo && Storage::disk('public')->exists($agent->photo)) 
                                                ? asset('storage/' . $agent->photo) 
                                                : "https://ui-avatars.com/api/?name=" . urlencode($agent->nom_complet) . "&background=random";
                                        @endphp
                                        <img src="{{ $photoPath }}" class="rounded-circle object-fit-cover shadow-sm border" width="45" height="45" alt="Avatar">
                                        <span class="position-absolute bottom-0 end-0 p-1 {{ $agent->statut == 'Actif' ? 'bg-success' : 'bg-danger' }} border border-white rounded-circle"></span>
                                    </div>
                                    <div class="ms-3">
                                        <div class="fw-bold text-dark mb-0">{{ $agent->nom_complet }}</div>
                                        <code class="small text-primary fw-bold">{{ $agent->matricule }}</code>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="small fw-semibold">{{ $agent->telephone }}</div>
                                <div class="small text-muted text-lowercase">{{ $agent->email ?? 'Sans email' }}</div>
                            </td>
                            <td>
                                @if($agent->salle)
                                    <span class="badge bg-info-subtle text-info border-0 px-3 py-2">
                                        <i class="bi bi-door-open me-1"></i> {{ $agent->salle->nom }}
                                    </span>
                                @else
                                    <span class="text-danger small fst-italic">Non assigné</span>
                                @endif
                            </td>
                            <td>
                                <div class="mb-1">
                                    <span class="badge bg-light text-dark border rounded-pill px-2">
                                        {{ $agent->role ?? 'Non défini' }}
                                    </span>
                                </div>
                                <small class="fw-bold {{ $agent->statut == 'Actif' ? 'text-success' : 'text-danger' }}">
                                    ● {{ $agent->statut }}
                                </small>
                            </td>
                            <td class="pe-4 text-end">
                                <div class="dropdown">
                                    <button class="btn btn-light btn-sm rounded-circle" data-bs-toggle="dropdown">
                                        <i class="bi bi-three-dots-vertical"></i>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end border-0 shadow-sm rounded-3">
                                        <li>
                                            <a class="dropdown-item small" href="javascript:void(0)" onclick="voirAgent({{ json_encode($agent->load('salle')) }})">
                                                <i class="bi bi-eye me-2 text-info"></i> Voir
                                            </a>
                                        </li>
                                        <li>
                                            <a class="dropdown-item small btn-edit" href="javascript:void(0)" 
                                               data-agent="{{ json_encode($agent) }}"
                                               data-url="{{ route('agents.update', $agent->id) }}">
                                                <i class="bi bi-pencil me-2 text-warning"></i> Modifier
                                            </a>
                                        </li>
                                        <li>
                                            <a class="dropdown-item small" href="{{ route('agents.imprimerBadge', $agent->id) }}" target="_blank">
                                                <i class="bi bi-qr-code me-2 text-primary"></i> Imprimer Badge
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
                            <td colspan="5" class="text-center py-5">
                                <i class="bi bi-people fs-1 text-muted d-block mb-2"></i>
                                <span class="text-muted">Aucun agent enregistré.</span>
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
                <h5 class="fw-bold mb-0" id="modalTitle"><i class="bi bi-person-plus-fill me-2 text-primary"></i>Nouvel Agent</h5>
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
                            <label class="small fw-bold mb-1">Email</label>
                            <input type="email" name="email" class="form-control border-0 bg-light">
                        </div>
                        <div class="col-md-6">
                            <label class="small fw-bold mb-1">Téléphone *</label>
                            <input type="text" name="telephone" class="form-control border-0 bg-light" required>
                        </div>
                    </div>

                    <h6 class="text-primary fw-bold small text-uppercase mb-3 border-bottom pb-2">2. Affectation & Rôle</h6>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="small fw-bold mb-1">Bureau (Salle) *</label>
                            <select name="salle_id" class="form-select border-0 bg-light" required>
                                <option value="" disabled selected>-- Choisir --</option>
                                @foreach($salles as $salle)
                                    <option value="{{ $salle->id }}">{{ $salle->nom }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="small fw-bold mb-1">Fonction *</label>
                            <input type="text" name="fonction" class="form-control border-0 bg-light" required placeholder="Ex: PDG, Comptable...">
                        </div>
                        <div class="col-md-6">
                            <label class="small fw-bold mb-1">Service / Rôle Système *</label>
                            <select name="role" class="form-select border-0 bg-light" required>
                                <option value="" selected disabled>-- Choisir le service --</option>
                              
                                <option value="Comptabilité">Comptabilité</option>
                                <option value="Secrétariat">Secrétariat</option>
                                <option value="Marketing">Marketing</option>
                                <option value="Communication">Communication</option>
                                <option value="Audit">Audit</option>
                                <option value="Commercial">Commercial</option>
                                <option value="Programmation informatique">Programmation informatique</option>
                                <option value="Réseaux informatique">Réseaux informatique</option>
                            </select>
                        </div>              
                        <div class="col-md-6">
                            <label class="small fw-bold mb-1">Statut</label>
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
    const modalAgentElement = document.getElementById('modalAgent');
    const modalAgent = new bootstrap.Modal(modalAgentElement);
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
        form.querySelector('[name="salle_id"]').value = agent.salle_id;
        form.querySelector('[name="role"]').value = agent.role || '';
        form.querySelector('[name="statut"]').value = agent.statut;

        modalAgent.show();
    });

    function voirAgent(agent) {
        const photoUrl = agent.photo ? `/storage/${agent.photo}` : `https://ui-avatars.com/api/?name=${encodeURIComponent(agent.nom_complet)}&background=2d8a42&color=fff`;

        Swal.fire({
            title: `<strong>Détails de l'Agent</strong>`,
            html: `
                <div class="text-center mb-3">
                    <img src="${photoUrl}" 
                         class="rounded-circle shadow-sm border" 
                         style="width: 100px; height: 100px; object-fit: cover;" 
                         onerror="this.src='https://ui-avatars.com/api/?name=${encodeURIComponent(agent.nom_complet)}'"
                         alt="Photo">
                    <h4 class="mt-2 mb-0"><strong>${agent.nom_complet}</strong></h4>
                </div>
                <div class="text-start small">
                    <hr>
                    <p class="mb-2"><b>Matricule:</b> <code class="text-primary">${agent.matricule}</code></p>
                    <p class="mb-2"><b>Service:</b> ${agent.role || 'Non défini'}</p>
                    <p class="mb-2"><b>Fonction:</b> ${agent.fonction}</p>
                    <p class="mb-2"><b>Bureau:</b> ${agent.salle ? agent.salle.nom : 'Non défini'}</p>
                    <p class="mb-2"><b>Contact:</b> ${agent.telephone} / ${agent.email || 'N/A'}</p>
                    <p class="mb-2"><b>Statut:</b> <span class="badge ${agent.statut === 'Actif' ? 'bg-success' : 'bg-danger'}">${agent.statut}</span></p>
                    <hr>
                    <div class="p-2 bg-light rounded text-muted">
                        <i class="bi bi-clock-history me-1"></i>
                        <small><b>Note :</b> Personne n'est disponible entre 12h30-13h30, après 16h00, et les weekends.</small>
                    </div>
                </div>
            `,
            showCloseButton: true,
            confirmButtonText: 'Fermer',
            confirmButtonColor: '#1a7d32'
        });
    }

    function confirmerSuppression(id, nom) {
        Swal.fire({
            title: 'Supprimer ' + nom + ' ?',
            text: "Cette action est irréversible.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            confirmButtonText: 'Oui, supprimer',
            cancelButtonText: 'Annuler'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: "{{ url('administration/agents') }}/" + id,
                    type: 'POST',
                    data: { 
                        _method: 'DELETE', 
                        _token: '{{ csrf_token() }}' 
                    },
                    success: function(response) { 
                        Swal.fire('Supprimé !', 'L\'agent a été retiré.', 'success').then(() => location.reload());
                    },
                    error: function(xhr) {
                        const msg = xhr.responseJSON ? xhr.responseJSON.message : 'Impossible de supprimer cet agent.';
                        Swal.fire('Erreur', msg, 'error');
                    }
                });
            }
        });
    }
</script>
@endpush