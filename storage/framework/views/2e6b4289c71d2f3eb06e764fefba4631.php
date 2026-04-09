<?php $__env->startSection('title', 'Gestion des Salles'); ?>

<?php $__env->startSection('contenu'); ?>
<div class="container-fluid py-4">

    
    <div id="notification-area">
        <?php if(session('success')): ?>
            <div class="alert alert-success border-0 shadow-sm rounded-4 alert-dismissible fade show" role="alert">
                <div class="d-flex align-items-center">
                    <i class="bi bi-check-circle-fill fs-4 me-3"></i>
                    <div><?php echo e(session('success')); ?></div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
        <?php if($errors->any()): ?>
            <div class="alert alert-danger border-0 shadow-sm rounded-4 alert-dismissible fade show" role="alert">
                <div class="d-flex align-items-center">
                    <i class="bi bi-exclamation-octagon-fill fs-4 me-3"></i>
                    <div>
                        <strong class="d-block">Attention : Erreur de saisie</strong>
                        <ul class="mb-0 small">
                            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <li><?php echo e($error); ?></li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ul>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
    </div>

    
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm text-white h-100 card-stat-blue">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <h6 class="small text-uppercase opacity-75 mb-1">Total Salles</h6>
                        <h2 class="fw-bold mb-0"><?php echo e($stats['total'] ?? 0); ?></h2>
                    </div>
                    <i class="bi bi-door-closed fs-2 opacity-50"></i>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm text-white h-100 card-stat-green">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <h6 class="small text-uppercase opacity-75 mb-1">Disponibles</h6>
                        <h2 class="fw-bold mb-0"><?php echo e($stats['libres'] ?? 0); ?></h2>
                    </div>
                    <i class="bi bi-check-circle fs-2 opacity-50"></i>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm text-white h-100 card-stat-red">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <h6 class="small text-uppercase opacity-75 mb-1">Occupées</h6>
                        <h2 class="fw-bold mb-0"><?php echo e($stats['occupees'] ?? 0); ?></h2>
                    </div>
                    <i class="bi bi-person-walking fs-2 opacity-50"></i>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm text-white h-100 card-stat-dark">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <h6 class="small text-uppercase opacity-75 mb-1">Maintenance</h6>
                        <h2 class="fw-bold mb-0"><?php echo e($stats['maintenance'] ?? 0); ?></h2>
                    </div>
                    <i class="bi bi-tools fs-2 opacity-50"></i>
                </div>
            </div>
        </div>
    </div>

    
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-header bg-white py-3 border-0 rounded-top-4">
            <div class="row align-items-center g-3">
                <div class="col-md-4">
                    <h5 class="fw-bold m-0 text-fcpb">Gestion du Patrimoine Salles</h5>
                </div>
                <div class="col-md-3">
                    <form action="<?php echo e(route('salles.index')); ?>" method="GET" class="input-group input-group-sm border rounded-pill px-2 bg-light">
                        <span class="input-group-text bg-transparent border-0"><i class="bi bi-search text-muted"></i></span>
                        <input type="text" name="search" class="form-control bg-transparent border-0 shadow-none text-dark" 
                               placeholder="Rechercher..." value="<?php echo e(request('search')); ?>">
                    </form>
                </div>
                <div class="col-md-5 text-md-end text-center">
                    <div class="d-flex justify-content-md-end justify-content-center gap-2">
                        <a href="<?php echo e(route('reservations.create')); ?>" class="btn btn-outline-fcpb btn-sm rounded-pill px-3 fw-bold shadow-sm">
                            <i class="bi bi-calendar-event me-1"></i> Réserver
                        </a>
                        <button class="btn btn-fcpb btn-sm rounded-pill px-3 shadow-sm fw-bold" data-bs-toggle="modal" data-bs-target="#modalAddSalle">
                            <i class="bi bi-plus-lg me-1"></i> Nouvelle Salle
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr class="small text-uppercase text-muted">
                        <th class="ps-4 text-center" style="width: 50px;">N°</th> 
                        <th>Salle / Type</th>
                        <th>Localisation</th>
                        <th class="text-center">OCCUPATION</th>
                        <th class="text-center">STATUT RÉEL</th>
                        <th class="text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody class="text-dark">
                    <?php $__empty_1 = true; $__currentLoopData = $salles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $salle): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td class="ps-4 fw-bold text-muted text-center">
                                <?php echo e(($salles->currentPage() - 1) * $salles->perPage() + $loop->iteration); ?>

                            </td>
                            <td>
                                <div class="fw-bold text-dark"><?php echo e($salle->nom); ?></div>
                                <span class="badge badge-fcpb-soft small px-2 rounded-pill border"><?php echo e(strtoupper($salle->type)); ?></span>
                            </td>
                            <td>
                                <div class="small fw-bold">Bât. <?php echo e($salle->batiment); ?></div>
                                <span class="badge bg-light text-dark border fw-normal">
                                    <i class="bi bi-geo-alt me-1 text-fcpb"></i><?php echo e($salle->etage == 0 ? 'RDC' : $salle->etage . 'e étage'); ?>

                                </span>
                            </td>
                            <td class="text-center">
                                <?php if($salle->type === 'Bureau'): ?>
                                    <span class="badge bg-light text-dark border rounded-pill">
                                        <i class="bi bi-person-badge me-1 text-fcpb"></i> 
                                        <strong class="<?php echo e($salle->nombre_agents_occupes >= $salle->nombre_personnel_total && ($salle->nombre_personnel_total ?? 0) > 0 ? 'text-danger' : 'text-success'); ?>">
                                            <?php echo e($salle->nombre_agents_occupes ?? 0); ?> / <?php echo e($salle->nombre_personnel_total ?? 0); ?>

                                        </strong>
                                    </span>
                                <?php else: ?>
                                    <span class="badge bg-light text-muted border rounded-pill">
                                        <i class="bi bi-people-fill me-1"></i> <?php echo e($salle->places_occupees ?? 0); ?> / <?php echo e($salle->capacite); ?>

                                    </span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <?php
                                    $statusLabel = $salle->statut_reel ?? 'Libre';
                                    $config = [
                                        'Libre'       => ['bg' => 'bg-fcpb', 'icon' => 'bi-check-circle-fill'],
                                        'Occupée'     => ['bg' => 'bg-danger', 'icon' => 'bi-dash-circle-fill'],
                                        'Partielle'   => ['bg' => 'bg-info text-white', 'icon' => 'bi-people'],
                                        'Maintenance' => ['bg' => 'bg-warning text-dark', 'icon' => 'bi-tools'],
                                        'Sécurité'    => ['bg' => 'bg-dark', 'icon' => 'bi-shield-lock-fill'],
                                    ];
                                    $st = $config[$statusLabel] ?? ['bg' => 'bg-secondary', 'icon' => 'bi-question-circle'];
                                ?>
                                <span class="badge <?php echo e($st['bg']); ?> w-75 py-2 rounded-pill shadow-sm">
                                    <i class="bi <?php echo e($st['icon']); ?> me-1"></i> <?php echo e(strtoupper($statusLabel)); ?>

                                </span>
                            </td>
                            <td class="text-end pe-4">
                                <div class="btn-group gap-2">
                                    <a href="<?php echo e(route('salles.show', $salle->id)); ?>" class="btn btn-outline-secondary btn-sm rounded-circle" title="Voir les détails">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <button class="btn btn-outline-warning btn-sm rounded-circle" data-bs-toggle="modal" data-bs-target="#modalEditSalle<?php echo e($salle->id); ?>" title="Modifier">
                                        <i class="bi bi-pencil-square"></i>
                                    </button>
                                    <form action="<?php echo e(route('salles.destroy', $salle->id)); ?>" method="POST" class="d-inline">
                                        <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                        <button type="submit" class="btn btn-outline-danger btn-sm rounded-circle" onclick="return confirm('Confirmer la suppression de la salle ?')" title="Supprimer">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>

                        
                        <div class="modal fade" id="modalEditSalle<?php echo e($salle->id); ?>" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content border-0 shadow-lg rounded-4">
                                    <div class="modal-header bg-fcpb py-3 border-0 text-white rounded-top-4">
                                        <h5 class="fw-bold mb-0"><i class="bi bi-pencil-fill me-2"></i>Modifier : <?php echo e($salle->nom); ?></h5>
                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                    </div>
                                    <form action="<?php echo e(route('salles.update', $salle->id)); ?>" method="POST">
                                        <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
                                        <div class="modal-body p-4 text-start">
                                            <div class="row g-3">
                                                <div class="col-12">
                                                    <label class="form-label small fw-bold">Nom de la salle</label>
                                                    <input type="text" name="nom" class="form-control" value="<?php echo e($salle->nom); ?>" required>
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label small fw-bold">Type</label>
                                                    <select name="type" class="form-select" onchange="toggleFields(this, 'edit', <?php echo e($salle->id); ?>)">
                                                        <option value="Bureau" <?php echo e($salle->type == 'Bureau' ? 'selected' : ''); ?>>Bureau</option>
                                                        <option value="Réunion" <?php echo e($salle->type == 'Réunion' ? 'selected' : ''); ?>>Réunion</option>
                                                        <option value="Conférence" <?php echo e($salle->type == 'Conférence' ? 'selected' : ''); ?>>Conférence</option>
                                                        <option value="Sécurité" <?php echo e($salle->type == 'Sécurité' ? 'selected' : ''); ?>>Sécurité</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label small fw-bold">Bâtiment</label>
                                                    <input type="text" name="batiment" class="form-control" value="<?php echo e($salle->batiment); ?>" required>
                                                </div>
                                                <div class="col-12">
                                                    <label class="form-label small fw-bold">Étage (0 pour RDC)</label>
                                                    <input type="number" name="etage" class="form-control" value="<?php echo e($salle->etage); ?>" required>
                                                </div>

                                                <div class="col-12" id="edit-personnel-<?php echo e($salle->id); ?>" style="display: <?php echo e($salle->type == 'Bureau' ? 'block' : 'none'); ?>;">
                                                    <div class="alert alert-info border-0 small py-2 mb-0">
                                                        <i class="bi bi-info-circle me-2"></i>Pour un bureau, la capacité est liée au nombre d'agents affectés.
                                                    </div>
                                                </div>

                                                <div class="col-12" id="edit-capacite-<?php echo e($salle->id); ?>" style="display: <?php echo e($salle->type != 'Bureau' ? 'block' : 'none'); ?>;">
                                                    <label class="form-label small fw-bold text-fcpb">Capacité d'accueil</label>
                                                    <input type="number" name="capacite" class="form-control border-fcpb" value="<?php echo e($salle->capacite); ?>">
                                                </div>

                                                <div class="col-12">
                                                    <label class="form-label small fw-bold">Mode de gestion</label>
                                                    <select name="statut" class="form-select fw-bold">
                                                        <option value="Auto" <?php echo e($salle->statut == 'Auto' ? 'selected' : ''); ?>>⚙️ Automatique</option>
                                                        <option value="Maintenance" <?php echo e($salle->statut == 'Maintenance' ? 'selected' : ''); ?>>⚠️ Maintenance</option>
                                                        <option value="Sécurité" <?php echo e($salle->statut == 'Sécurité' ? 'selected' : ''); ?>>🔒 Sécurité</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="modal-footer border-0 bg-light rounded-bottom-4">
                                            <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Annuler</button>
                                            <button type="submit" class="btn btn-fcpb rounded-pill px-4 fw-bold shadow-sm">Mettre à jour</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted fw-bold">
                                <i class="bi bi-search fs-2 d-block mb-2"></i>
                                Aucune salle trouvée.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <div class="card-footer bg-white border-0 py-3 d-flex justify-content-center">
            <?php echo e($salles->appends(request()->input())->links()); ?>

        </div>
    </div>
</div>


<div class="modal fade" id="modalAddSalle" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header bg-fcpb py-3 border-0 text-white rounded-top-4">
                <h5 class="fw-bold mb-0"><i class="bi bi-plus-circle-fill me-2"></i>Nouvelle Salle</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="<?php echo e(route('salles.store')); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label small fw-bold">Nom de la salle / Bureau</label>
                            <input type="text" name="nom" class="form-control" placeholder="Ex: Salle de Conférence A" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Type</label>
                            <select name="type" class="form-select" id="add-type-select" onchange="toggleFields(this, 'add')">
                                <option value="Bureau" selected>Bureau</option>
                                <option value="Réunion">Réunion</option>
                                <option value="Conférence">Conférence</option>
                                <option value="Sécurité">Sécurité</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Bâtiment</label>
                            <input type="text" name="batiment" class="form-control" placeholder="Siège" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-bold">Étage (0 = RDC)</label>
                            <input type="number" name="etage" class="form-control" value="0" required>
                        </div>

                        <div class="col-12" id="add-field-personnel">
                             <div class="alert alert-success border-0 small py-2">
                                <i class="bi bi-info-circle-fill me-2"></i>Les bureaux sont limités par le nombre de places physiques des agents.
                            </div>
                        </div>
                        <div class="col-12" id="add-field-capacite" style="display: none;">
                            <label class="form-label small fw-bold text-fcpb">Capacité d'accueil</label>
                            <input type="number" name="capacite" class="form-control border-fcpb" value="10">
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 rounded-bottom-4 bg-light">
                    <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Fermer</button>
                    <button type="submit" class="btn btn-fcpb rounded-pill px-4 fw-bold shadow-sm">Créer la salle</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
/**
 * Alterne l'affichage des champs entre Bureau (Automatique) et Autres (Capacité manuelle)
 */
function toggleFields(selectElement, mode, id = null) {
    const type = selectElement.value;
    let divPersonnel, divCapacite;

    if (mode === 'add') {
        divPersonnel = document.getElementById('add-field-personnel');
        divCapacite = document.getElementById('add-field-capacite');
    } else {
        divPersonnel = document.getElementById(`edit-personnel-${id}`);
        divCapacite = document.getElementById(`edit-capacite-${id}`);
    }

    if (divPersonnel && divCapacite) {
        if (type === 'Bureau') {
            divPersonnel.style.display = 'block';
            divCapacite.style.display = 'none';
        } else {
            divPersonnel.style.display = 'none';
            divCapacite.style.display = 'block';
        }
    }
}
</script>

<style>
    :root { 
        --fcpb-green: #0a7e3d; 
        --fcpb-green-dark: #086331; 
        --fcpb-white: #ffffff;
    }

    /* Style général FCPB */
    .btn-fcpb { background-color: var(--fcpb-green) !important; color: var(--fcpb-white) !important; border: none; }
    .btn-fcpb:hover { background-color: var(--fcpb-green-dark) !important; transform: translateY(-1px); }
    
    .btn-outline-fcpb { border: 1.5px solid var(--fcpb-green); color: var(--fcpb-green); background: white; }
    .btn-outline-fcpb:hover { background-color: var(--fcpb-green); color: white; }

    .border-fcpb { border-color: var(--fcpb-green) !important; }
    .badge-fcpb-soft { background-color: rgba(10, 126, 61, 0.1); color: var(--fcpb-green); border: 1px solid var(--fcpb-green); }
    .bg-fcpb { background-color: var(--fcpb-green) !important; color: white !important; }
    .text-fcpb { color: var(--fcpb-green) !important; }
    
    /* Cartes Stats */
    .card-stat-blue { background: linear-gradient(135deg, #084298, #0d6efd); }
    .card-stat-green { background: linear-gradient(135deg, #0a7e3d, #146c43); }
    .card-stat-red { background: linear-gradient(135deg, #dc3545, #b02a37); }
    .card-stat-dark { background: linear-gradient(135deg, #4b5563, #1f2937); }
    
    /* UI Table */
    .table-hover tbody tr:hover { background-color: rgba(10, 126, 61, 0.03); }
    .pagination .page-link { color: var(--fcpb-green); }
    .pagination .active .page-link { background-color: var(--fcpb-green); border-color: var(--fcpb-green); }
    
    .form-control:focus, .form-select:focus { 
        border-color: var(--fcpb-green); 
        box-shadow: 0 0 0 0.25rem rgba(10, 126, 61, 0.2); 
    }

    .rounded-4 { border-radius: 1rem !important; }
</style>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.principal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\actu 2\FCPB-Gestion-Visiteurs\resources\views/gestion/salles/index.blade.php ENDPATH**/ ?>