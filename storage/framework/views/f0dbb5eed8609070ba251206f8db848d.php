<?php $__env->startSection('title', 'Planning des Salles'); ?>

<?php $__env->startSection('contenu'); ?>
<div class="container-fluid py-4">
    
    
    <div class="card border-0 shadow-sm mb-4 rounded-4 bg-white">
        <div class="card-body p-4">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center">
                <div class="d-flex align-items-center mb-3 mb-md-0">
                    
                    <a href="<?php echo e(route('salles.index')); ?>" class="btn btn-light rounded-circle me-3 text-success shadow-sm border border-success-subtle" title="Retour à la Gestion des Salles">
                        <i class="bi bi-arrow-left fs-5"></i>
                    </a>
                    <div>
                        <h4 class="fw-bold text-success mb-1">
                            <i class="bi bi-calendar2-range-fill me-2"></i>Planning des Salles
                        </h4>
                        <p class="text-muted small mb-0 fw-medium">Visualisation des occupations de bureaux</p>
                    </div>
                </div>
                <div class="d-flex gap-2">
                    <a href="<?php echo e(route('salles.index')); ?>" class="btn btn-outline-success rounded-pill px-4 fw-bold d-none d-lg-block shadow-sm">
                        <i class="bi bi-door-open me-2"></i>Gestion des Salles
                    </a>
                    <a href="<?php echo e(route('reservations.create')); ?>" class="btn btn-success rounded-pill px-4 shadow-sm fw-bold">
                        <i class="bi bi-plus-circle me-2"></i>Nouvelle Réservation
                    </a>
                </div>
            </div>
        </div>
    </div>

    
    <div class="card border-0 shadow-lg rounded-4 overflow-hidden bg-white">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr class="text-uppercase small fw-bolder text-success border-bottom border-success-subtle">
                        <th class="ps-4 py-3">#</th>
                        <th class="py-3">Objet / Visiteur</th>
                        <th class="py-3">Salle / Localisation</th>
                        <th class="py-3">Date & Plage Horaire</th>
                        <th class="py-3">Agent Demandeur</th>
                        <th class="py-3 text-center">Statut</th>
                        <th class="text-center pe-4 py-3">Actions</th>
                    </tr>
                </thead>
                <tbody class="border-top-0">
                    <?php $__empty_1 = true; $__currentLoopData = $reservations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $res): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td class="ps-4 fw-bold text-muted small">
                                
                                <?php echo e($reservations->total() - (($reservations->currentPage() - 1) * $reservations->perPage() + $index)); ?>

                            </td>

                            <td>
                                <div class="fw-bold text-dark text-uppercase small mb-1"><?php echo e($res->titre); ?></div>
                                <?php if($res->description): ?>
                                    <div class="text-secondary x-small fst-italic text-truncate" style="max-width: 200px;">
                                        <?php echo e($res->description); ?>

                                    </div>
                                <?php endif; ?>
                            </td>

                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="bg-light-success text-success rounded-3 p-2 me-2">
                                        <i class="bi bi-door-open-fill fs-5"></i>
                                    </div>
                                    <div>
                                        <div class="fw-bold small text-dark"><?php echo e($res->salle->nom ?? 'N/A'); ?></div>
                                        <div class="text-secondary x-small fw-medium">
                                            Étage: <?php echo e((isset($res->salle) && $res->salle->etage == 0) ? 'RDC' : ($res->salle->etage ?? '-')); ?>

                                        </div>
                                    </div>
                                </div>
                            </td>

                            <td>
                                <div class="small text-dark mb-1">
                                    <i class="bi bi-calendar3 me-1 text-success fw-bold"></i>
                                    <span class="fw-bold"><?php echo e(\Carbon\Carbon::parse($res->date_reservation)->format('d/m/Y')); ?></span>
                                </div>
                                <div class="badge bg-white text-success border border-success-subtle small fw-bold px-2 py-1 shadow-sm">
                                    <i class="bi bi-clock me-1"></i>
                                    <?php echo e(\Carbon\Carbon::parse($res->heure_debut)->format('H:i')); ?> - 
                                    <?php echo e(\Carbon\Carbon::parse($res->heure_fin)->format('H:i')); ?>

                                </div>
                            </td>

                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="bg-light rounded-circle p-1 me-2 border border-success-subtle">
                                        <i class="bi bi-person-fill text-success px-1"></i>
                                    </div>
                                    <span class="small fw-bold text-dark"><?php echo e($res->user->name ?? 'Agent'); ?></span>
                                </div>
                            </td>

                            <td class="text-center">
                                <?php
                                    $maintenant = \Carbon\Carbon::now();
                                    $dateStr = \Carbon\Carbon::parse($res->date_reservation)->format('Y-m-d');
                                    $fin = \Carbon\Carbon::parse($dateStr.' '.$res->heure_fin);
                                    $debut = \Carbon\Carbon::parse($dateStr.' '.$res->heure_debut);
                                ?>

                                <?php if($maintenant->between($debut, $fin)): ?>
                                    <span class="badge bg-success text-white rounded-pill px-3 py-2 w-100 shadow-sm status-badge">EN COURS</span>
                                <?php elseif($maintenant->greaterThan($fin)): ?>
                                    <span class="badge bg-secondary text-white rounded-pill px-3 py-2 w-100 opacity-75 status-badge">TERMINÉ</span>
                                <?php else: ?>
                                    <span class="badge border border-success text-success rounded-pill px-3 py-2 w-100 fw-bold status-badge text-uppercase">RÉSERVÉ</span>
                                <?php endif; ?>
                            </td>

                            <td class="text-center pe-4">
                                <div class="d-flex justify-content-center gap-2">
                                    <a href="<?php echo e(route('reservations.show', $res->id)); ?>" class="btn btn-sm btn-outline-success rounded-circle action-icon shadow-sm" title="Détails">
                                        <i class="bi bi-eye-fill"></i>
                                    </a>
                                    <a href="<?php echo e(route('reservations.edit', $res->id)); ?>" class="btn btn-sm btn-outline-dark rounded-circle action-icon shadow-sm" title="Modifier">
                                        <i class="bi bi-pencil-fill"></i>
                                    </a>
                                    <form action="<?php echo e(route('reservations.destroy', $res->id)); ?>" method="POST" class="d-inline">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('DELETE'); ?>
                                        <button type="submit" class="btn btn-sm btn-outline-danger rounded-circle action-icon shadow-sm" title="Annuler" onclick="return confirm('Voulez-vous vraiment annuler cette réservation ?');">
                                            <i class="bi bi-trash-fill"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="7" class="text-center py-5">
                                <div class="py-4">
                                    <i class="bi bi-calendar-x display-4 text-light-success mb-3"></i>
                                    <p class="text-dark fw-bold fs-6">Aucune réservation enregistrée.</p>
                                    <a href="<?php echo e(route('reservations.create')); ?>" class="btn btn-success rounded-pill px-4 shadow">
                                        Créer une réservation
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        
        <?php if($reservations->hasPages()): ?>
            <div class="card-footer bg-white border-top border-light py-3">
                <div class="d-flex justify-content-center">
                    <?php echo e($reservations->links()); ?>

                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<style>
    :root { 
        --fcpb-green: #2d8a42; 
        --fcpb-white: #ffffff;
        --fcpb-light-green: #e9f7ef;
    }
    
    .text-success { color: var(--fcpb-green) !important; }
    .bg-success { background-color: var(--fcpb-green) !important; }
    
    .btn-success { 
        background-color: var(--fcpb-green) !important; 
        border-color: var(--fcpb-green) !important; 
    }
    .btn-success:hover { 
        background-color: #1e5e2d !important; 
        transform: translateY(-1px); 
    }
    
    .btn-outline-success { 
        color: var(--fcpb-green); 
        border-color: var(--fcpb-green); 
    }
    .btn-outline-success:hover { 
        background-color: var(--fcpb-green); 
        color: var(--fcpb-white); 
    }
    
    .bg-light-success { background-color: var(--fcpb-light-green); }
    .text-light-success { color: #badbcc; }
    .border-success-subtle { border-color: #badbcc !important; }
    
    .x-small { font-size: 0.70rem; }
    .status-badge { font-size: 0.65rem; font-weight: 800; letter-spacing: 0.5px; }
    
    .table tbody tr:hover { 
        background-color: #f8fff9; 
        transition: background-color 0.2s; 
    }
    
    .action-icon {
        width: 34px;
        height: 34px;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.2s;
        border-width: 1.5px;
    }
    .action-icon:hover { transform: scale(1.1); }

    .pagination .page-item.active .page-link {
        background-color: var(--fcpb-green);
        border-color: var(--fcpb-green);
    }
    .pagination .page-link {
        color: var(--fcpb-green);
    }
</style>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.principal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\app pro FCPB capchat+authen\FCPB-Gestion-Visiteurs\resources\views/reservations/index.blade.php ENDPATH**/ ?>