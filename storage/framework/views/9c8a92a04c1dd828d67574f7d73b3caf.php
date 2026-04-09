

<?php $__env->startSection('title', 'Gestion du Personnel - Agents'); ?>

<?php $__env->startPush('styles'); ?>
<link rel="stylesheet" href="<?php echo e(asset('css/select2.min.css')); ?>">
<link rel="stylesheet" href="<?php echo e(asset('css/select2-bootstrap-5-theme.min.css')); ?>">

<style>
    .table-responsive { overflow: visible !important; }
    
    /* Couleurs Entreprise : Vert FCPB (#2d8a42) & Blanc */
    :root {
        --fcpb-green: #2d8a42;
        --fcpb-white: #ffffff;
    }

    .btn-primary { background-color: var(--fcpb-green) !important; border-color: var(--fcpb-green) !important; color: var(--fcpb-white) !important; }
    .btn-primary:hover { background-color: #246d34 !important; }
    .text-primary { color: var(--fcpb-green) !important; }
    .bg-primary-subtle { background-color: rgba(45, 138, 66, 0.1) !important; }

    .select2-container--bootstrap-5 { z-index: 1090 !important; }
    .select2-container--bootstrap-5 .select2-selection {
        border-radius: 50px !important;
        padding-left: 1rem !important;
        min-height: 40px !important;
        border: 1px solid #dee2e6 !important;
        display: flex;
        align-items: center;
    }
    .select2-container--bootstrap-5.select2-container--focus .select2-selection {
        border-color: var(--fcpb-green) !important;
        box-shadow: 0 0 0 0.25rem rgba(45, 138, 66, 0.25) !important;
    }
    .x-small { font-size: 0.75rem; }

    .email-display {
        display: block;
        word-break: break-all;
        color: #6c757d;
        font-size: 0.8rem;
        margin-top: 2px;
        line-height: 1.2;
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid py-4">

    
    <div class="row g-3 mb-4 align-items-center">
        <div class="col-md-6">
            <h4 class="fw-bold text-dark mb-1">
                <i class="bi bi-person-badge-fill me-2 text-primary"></i>Répertoire des Agents
            </h4>
            <p class="text-muted small mb-0">Gestion centralisée du personnel de la FCPB.</p>
        </div>
        <div class="col-md-6 text-md-end">
            <button class="btn btn-primary rounded-pill px-4 shadow-sm" onclick="ouvrirModalAjout()">
                <i class="bi bi-plus-lg me-1"></i> Ajouter un Agent
            </button>
        </div>
    </div>

    
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body">
            <form action="<?php echo e(route('agents.index')); ?>" method="GET" class="row g-2">
                <div class="col-md-9">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0 rounded-start-pill ps-3">
                            <i class="bi bi-search text-success"></i>
                        </span>
                        <input type="text" name="search" class="form-control border-start-0 rounded-end-pill py-2" 
                               placeholder="Rechercher par nom, matricule ou service..." value="<?php echo e(request('search')); ?>">
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-success rounded-pill px-4 flex-grow-1">Filtrer</button>
                        <?php if(request('search')): ?>
                            <a href="<?php echo e(route('agents.index')); ?>" class="btn btn-outline-secondary rounded-pill shadow-sm"><i class="bi bi-x-lg"></i></a>
                        <?php endif; ?>
                    </div>
                </div>
            </form>
        </div>
    </div>

    
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 bg-white p-3">
                <div class="d-flex align-items-center">
                    <div class="bg-primary-subtle text-primary rounded-3 p-3"><i class="bi bi-people-fill fs-4"></i></div>
                    <div class="ms-3">
                        <h6 class="text-muted small mb-0">Total Agents</h6>
                        <h4 class="fw-bold mb-0"><?php echo e($agents->total()); ?></h4>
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
                        <h4 class="fw-bold mb-0"><?php echo e($stats['actifs'] ?? 0); ?></h4>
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
                        <h4 class="fw-bold mb-0"><?php echo e($services->count()); ?></h4>
                    </div>
                </div>
            </div>
        </div>
    </div>

    
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4 py-3 border-0 text-uppercase small fw-bold text-muted">#</th>
                            <th class="border-0 text-uppercase small fw-bold text-muted">Agent</th>
                            <th class="border-0 text-uppercase small fw-bold text-muted">Contact</th>
                            <th class="border-0 text-uppercase small fw-bold text-muted">Service & Bureau</th>
                            <th class="border-0 text-uppercase small fw-bold text-muted">Statut</th>
                            <th class="border-0 text-uppercase small fw-bold text-muted">Disponibilité</th>
                            <th class="pe-4 border-0 text-uppercase small fw-bold text-muted text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $agents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $agent): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td class="ps-4 fw-bold text-muted">
                                <?php echo e(($agents->currentPage() - 1) * $agents->perPage() + $loop->iteration); ?>

                            </td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <img src="<?php echo e($agent->photo ? asset('storage/'.$agent->photo) : 'https://ui-avatars.com/api/?name='.urlencode($agent->name).'&background=2d8a42&color=fff'); ?>" 
                                         class="rounded-circle shadow-sm border" width="40" height="40" style="object-fit: cover;">
                                    <div class="ms-3">
                                        <div class="fw-bold text-dark mb-0 small"><?php echo e($agent->name); ?></div>
                                        <code class="x-small text-primary fw-bold"><?php echo e($agent->matricule ?? 'N/A'); ?></code>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="small fw-semibold text-dark"><i class="bi bi-telephone me-1"></i><?php echo e($agent->telephone); ?></div>
                                <div class="email-display"><?php echo e($agent->email ?? 'Sans email'); ?></div>
                            </td>
                            <td>
                                <div class="mb-1 fw-bold small text-dark"><?php echo e($agent->service->nom ?? 'N/A'); ?></div>
                                <span class="badge bg-light text-dark border fw-normal x-small">
                                    <?php echo e($agent->salle->nom ?? 'Non assigné'); ?>

                                </span>
                            </td>
                            <td>
                                <span class="badge <?php echo e($agent->statut == 'Actif' ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger'); ?> px-3 py-2 rounded-pill x-small">
                                    <?php echo e($agent->statut); ?>

                                </span>
                            </td>
                            <td>
                                <?php if($agent->is_occupied): ?>
                                    <span class="badge bg-danger px-3 py-2 rounded-pill x-small"><i class="bi bi-person-dash me-1"></i>Occupé</span>
                                <?php else: ?>
                                    <span class="badge bg-success px-3 py-2 rounded-pill x-small"><i class="bi bi-person-check me-1"></i>Libre</span>
                                <?php endif; ?>
                            </td>
                            <td class="pe-4 text-end">
                                <div class="dropdown">
                                    <button class="btn btn-light btn-sm rounded-circle border shadow-sm" data-bs-toggle="dropdown">
                                        <i class="bi bi-three-dots-vertical"></i>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end border-0 shadow rounded-3">
                                        <li><a class="dropdown-item py-2" href="javascript:void(0)" onclick='voirAgent(<?php echo json_encode($agent->load(["service", "salle"]), 512) ?>)'><i class="bi bi-eye me-2 text-info"></i> Voir</a></li>
                                        <li><a class="dropdown-item py-2 btn-edit" href="javascript:void(0)" data-agent='<?php echo json_encode($agent, 15, 512) ?>' data-url="<?php echo e(route('agents.update', $agent->id)); ?>"><i class="bi bi-pencil me-2 text-warning"></i> Modifier</a></li>
                                        <li><hr class="dropdown-divider"></li>
                                        <li><button onclick="confirmerSuppression('<?php echo e($agent->id); ?>', '<?php echo e(addslashes($agent->name)); ?>')" class="dropdown-item py-2 text-danger"><i class="bi bi-trash me-2"></i> Supprimer</button></li>
                                    </ul>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr><td colspan="7" class="text-center py-5 text-muted">Aucun agent trouvé.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            <div class="p-4 border-top">
                <?php echo e($agents->appends(request()->input())->links()); ?>

            </div>
        </div>
    </div>
</div>


<div class="modal fade" id="modalAgent" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header bg-light border-0 p-4">
                <h5 class="fw-bold mb-0" id="modalTitle">Nouvel Agent</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="formAgent" enctype="multipart/form-data" method="POST">
                <?php echo csrf_field(); ?>
                <div id="methodField"></div>
                <div class="modal-body p-4">
                    
                    <div id="error-container" class="alert alert-danger border-0 shadow-sm rounded-4 mb-4 p-3 d-none">
                        <div class="d-flex align-items-center">
                            <i class="bi bi-exclamation-octagon-fill fs-4 me-3"></i>
                            <div>
                                <h6 class="mb-1 fw-bold">Erreurs détectées</h6>
                                <ul id="error-list" class="mb-0 small ps-3"></ul>
                            </div>
                        </div>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-7">
                            <label class="small fw-bold mb-1">Nom Complet <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control rounded-pill" placeholder="Ex: OUEDRAOGO Fatoumata" required>
                        </div>
                        <div class="col-md-5">
                            <label class="small fw-bold mb-1">Téléphone <span class="text-danger">*</span></label>
                            <input type="text" name="telephone" class="form-control rounded-pill" placeholder="Ex: 70 00 00 00" required>
                        </div>
                        <div class="col-md-8">
                            <label class="small fw-bold mb-1">Email Professionnel</label>
                            <input type="email" name="email" class="form-control rounded-pill" placeholder="agent@fcpb.bf">
                        </div>
                        <div class="col-md-4">
                            <label class="small fw-bold mb-1">Photo</label>
                            <input type="file" name="photo" class="form-control rounded-pill border-0 bg-light small" accept="image/*">
                        </div>
                        <div class="col-md-6">
                            <label class="small fw-bold mb-1">Bureau / Salle <span class="text-danger">*</span></label>
                            <select name="salle_id" id="salle_id" class="form-select select2-search" required>
                                <option value=""></option>
                                <?php $__currentLoopData = $salles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $salle): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($salle->id); ?>"><?php echo e($salle->nom); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="small fw-bold mb-1">Service <span class="text-danger">*</span></label>
                            <select name="service_id" id="service_id" class="form-select select2-search" required>
                                <option value=""></option>
                                <?php $__currentLoopData = $services; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $service): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($service->id); ?>"><?php echo e($service->nom); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="small fw-bold mb-1">Fonction <span class="text-danger">*</span></label>
                            <input type="text" name="fonction" class="form-control rounded-pill" placeholder="Ex: Analyste" required>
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
                        <div class="col-md-12">
                            <div class="form-check form-switch p-3 bg-light rounded-pill border ms-2">
                                <input class="form-check-input" type="checkbox" name="is_occupied" value="1" id="is_occupied">
                                <label class="form-check-label fw-bold small ms-2" for="is_occupied">Marquer comme actuellement occupé (En réunion/visite)</label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 p-4 pt-0">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" id="btnSubmitAgent" class="btn btn-primary rounded-pill px-4 fw-bold shadow">ENREGISTRER</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script src="<?php echo e(asset('js/select2.min.js')); ?>"></script>
<script src="<?php echo e(asset('js/sweetalert2.all.min.js')); ?>"></script>

<script>
    const modalAgentElement = document.getElementById('modalAgent');
    const bModalAgent = new bootstrap.Modal(modalAgentElement);
    const agentForm = document.getElementById('formAgent');

    $(document).ready(function() {
        const Toast = Swal.mixin({
            toast: true, position: 'bottom-end', showConfirmButton: false, timer: 4000, timerProgressBar: true
        });

        <?php if(session('success')): ?> 
            Toast.fire({ icon: 'success', title: "<?php echo e(session('success')); ?>" }); 
        <?php endif; ?>

        $('.select2-search').select2({
            theme: 'bootstrap-5',
            dropdownParent: $('#modalAgent'),
            width: '100%',
            placeholder: "-- Sélectionner --",
            allowClear: true
        });

        $('#formAgent').on('submit', function(e) {
            e.preventDefault();
            let formData = new FormData(this);
            formData.set('is_occupied', $('#is_occupied').is(':checked') ? 1 : 0);
            
            let submitBtn = $('#btnSubmitAgent');
            submitBtn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-2"></span>Enregistrement...');
            
            $.ajax({
                url: this.action,
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) { window.location.reload(); },
                error: function(xhr) {
                    submitBtn.prop('disabled', false).html('ENREGISTRER');
                    if (xhr.status === 422) {
                        let errors = xhr.responseJSON.errors;
                        $('#error-container').removeClass('d-none');
                        $('#error-list').empty();
                        $.each(errors, function(key, value) {
                            $('#error-list').append('<li>' + value[0] + '</li>');
                        });
                    }
                }
            });
        });
    });

    function ouvrirModalAjout() {
        document.getElementById('modalTitle').innerHTML = '<i class="bi bi-person-plus-fill me-2 text-primary"></i>Ajouter un agent';
        agentForm.action = "<?php echo e(route('agents.store')); ?>";
        agentForm.reset();
        document.getElementById('methodField').innerHTML = '';
        $('#is_occupied').prop('checked', false);
        $('.select2-search').val(null).trigger('change');
        bModalAgent.show();
    }

    $(document).on('click', '.btn-edit', function() {
        const agent = $(this).data('agent');
        document.getElementById('modalTitle').innerHTML = '<i class="bi bi-pencil-square me-2 text-warning"></i>Modifier l\'agent';
        agentForm.action = $(this).data('url');
        document.getElementById('methodField').innerHTML = '<input type="hidden" name="_method" value="PUT">';
        
        agentForm.querySelector('[name="name"]').value = agent.name;
        agentForm.querySelector('[name="email"]').value = agent.email || '';
        agentForm.querySelector('[name="telephone"]').value = agent.telephone;
        agentForm.querySelector('[name="fonction"]').value = agent.fonction;
        
        $('#service_id').val(agent.service_id).trigger('change');
        $('#salle_id').val(agent.salle_id).trigger('change');
        $('#is_occupied').prop('checked', agent.is_occupied == 1);
        
        document.getElementById('statutActif').checked = (agent.statut === 'Actif');
        document.getElementById('statutInactif').checked = (agent.statut === 'Inactif');
        bModalAgent.show();
    });

    function voirAgent(agent) {
        Swal.fire({
            title: `<span style="color:#2d8a42">Fiche Agent</span>`,
            html: `
                <div class="text-start p-3 bg-light rounded-3 border small">
                    <div class="mb-2"><b>Nom:</b> ${agent.name}</div>
                    <div class="mb-2"><b>Matricule:</b> <code class="text-primary">${agent.matricule || 'N/A'}</code></div>
                    <div class="mb-2"><b>Service:</b> ${agent.service ? agent.service.nom : 'N/A'}</div>
                    <div class="mb-2"><b>Bureau:</b> ${agent.salle ? agent.salle.nom : 'N/A'}</div>
                    <div class="mb-2"><b>État:</b> ${agent.is_occupied ? '<span class="text-danger">En occupation</span>' : '<span class="text-success">Disponible</span>'}</div>
                    <hr>
                    <div class="alert alert-warning py-2 mb-0 x-small border-0 shadow-sm">
                        <i class="bi bi-clock-fill me-1"></i> <b>Horaires FCPB :</b><br>
                        Pause : 12h30 - 13h30<br>
                        Service : 08h00 - 16h00 (Lun-Ven)<br>
                        <b>Fermé Samedi et Dimanche.</b>
                    </div>
                </div>`,
            confirmButtonText: 'Fermer',
            confirmButtonColor: '#2d8a42'
        });
    }

    function confirmerSuppression(id, nom) {
        Swal.fire({
            title: 'Supprimer ' + nom + ' ?',
            text: "Cette action est irréversible.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            confirmButtonText: 'Supprimer',
            cancelButtonText: 'Annuler'
        }).then((result) => {
            if (result.isConfirmed) {
                let formDel = document.createElement('form');
                formDel.action = `<?php echo e(url('administration/agents')); ?>/${id}`;
                formDel.method = 'POST';
                formDel.innerHTML = `<input type="hidden" name="_token" value="<?php echo e(csrf_token()); ?>"><input type="hidden" name="_method" value="DELETE">`;
                document.body.appendChild(formDel);
                formDel.submit();
            }
        });
    }
</script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.principal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\actu 2\FCPB-Gestion-Visiteurs\resources\views/administration/agents/index.blade.php ENDPATH**/ ?>