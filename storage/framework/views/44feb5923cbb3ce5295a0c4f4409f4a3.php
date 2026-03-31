

<?php $__env->startSection('contenu'); ?>
<div class="container-fluid py-4" style="background: #f4f7fa; min-height: 100vh;">
    
    
   

    <?php if(session('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-4 mb-4" role="alert">
            <div class="d-flex align-items-center">
                <i class="bi bi-exclamation-triangle-fill me-2 fs-5"></i>
                <div><?php echo e(session('error')); ?></div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 text-white h-100" style="background: linear-gradient(135deg, #084298, #0d6efd);">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-uppercase small opacity-75 mb-1">Total Visiteurs</h6>
                            <h2 class="fw-bold mb-0 display-6"><?php echo e(number_format($stats['total'] ?? 0)); ?></h2>
                        </div>
                        <div class="stat-icon-container">
                            <i class="bi bi-people-fill"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 text-white h-100" style="background: linear-gradient(135deg, #0f5132, #198754);">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-uppercase small opacity-75 mb-1">Inscrits (Aujourd'hui)</h6>
                            <h2 class="fw-bold mb-0 display-6"><?php echo e(number_format($stats['aujourdhui'] ?? 0)); ?></h2>
                        </div>
                        <div class="stat-icon-container">
                            <i class="bi bi-person-plus-fill"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 text-white h-100" style="background: linear-gradient(135deg, #f59e0b, #fbbf24);">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-uppercase small opacity-75 mb-1">Organisations</h6>
                            <h2 class="fw-bold mb-0 display-6"><?php echo e(number_format($stats['entreprises'] ?? 0)); ?></h2>
                        </div>
                        <div class="stat-icon-container">
                            <i class="bi bi-building-fill"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="card-header bg-white border-0 p-4">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                <h4 class="fw-bold mb-0 text-dark">Répertoire des Visiteurs</h4>
                <div class="d-flex gap-2">
                   <a href="<?php echo e(route('visites.index')); ?>" class="btn btn-outline-dark rounded-pill px-4 bg-white shadow-sm fw-bold custom-btn-journal">
                        <i class="bi bi-shield-ruled me-2"></i>Journal
                    </a>
                    <a href="<?php echo e(route('visiteurs.create')); ?>" class="btn btn-primary rounded-pill px-4 shadow-sm">
                        <i class="bi bi-plus-lg me-2"></i>Nouveau visiteur
                    </a>
                </div>
            </div>
        </div>

        
        <div class="p-4 bg-light border-top border-bottom">
            <form action="<?php echo e(route('visiteurs.index')); ?>" method="GET" class="row g-2 align-items-center">
                <div class="col-md-5">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-0 shadow-sm rounded-start-pill ps-3"><i class="bi bi-search text-muted"></i></span>
                        <input type="text" name="search" value="<?php echo e(request('search')); ?>" class="form-control border-0 shadow-sm rounded-end-pill py-2" placeholder="Nom, N° de pièce...">
                    </div>
                </div>
                <div class="col-md-3">
                    <select name="type" class="form-select border-0 shadow-sm rounded-pill py-2">
                        <option value="">Tous les types</option>
                        <option value="externe" <?php echo e(request('type') == 'externe' ? 'selected' : ''); ?>>Externe</option>
                        <option value="prestataire" <?php echo e(request('type') == 'prestataire' ? 'selected' : ''); ?>>Prestataire</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-dark w-100 rounded-pill fw-bold py-2 shadow-sm">Filtrer</button>
                </div>
                <div class="col-md-2">
                    <a href="<?php echo e(route('visiteurs.index')); ?>" class="btn btn-white w-100 rounded-pill border bg-white py-2">Effacer</a>
                </div>
            </form>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light text-muted small text-uppercase">
                    <tr>
                        <th class="ps-4">N°</th>
                        <th>Photo</th>
                        <th>Identité</th>
                        <th>Contacts</th>
                        <th>Entreprise</th>
                        <th>Statut</th>
                        <th class="text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $visiteurs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $visiteur): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td class="ps-4 fw-bold text-muted">
                            <?php echo e(($visiteurs->total() - ($visiteurs->firstItem() - 1)) - $loop->index); ?>

                        </td>
                        <td>
                            <?php if($visiteur->photo): ?>
                                <img src="<?php echo e(asset('storage/' . $visiteur->photo)); ?>" class="rounded-circle shadow-sm" width="45" height="45" style="object-fit: cover; border: 2px solid #fff;">
                            <?php else: ?>
                                <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold text-muted shadow-sm bg-secondary-subtle" style="width: 45px; height: 45px; font-size: 0.8rem; border: 2px solid #fff;">
                                    <?php echo e(strtoupper(substr($visiteur->nom, 0, 1) . substr($visiteur->prenom, 0, 1))); ?>

                                </div>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div class="fw-bold text-dark"><?php echo e(strtoupper($visiteur->nom)); ?> <?php echo e($visiteur->prenom); ?></div>
                            <div class="small text-primary fw-medium"><?php echo e($visiteur->type_piece); ?> : <?php echo e($visiteur->numero_piece); ?></div>
                        </td>
                        <td>
                            <div class="small fw-bold"><i class="bi bi-telephone-fill me-1 opacity-50"></i><?php echo e($visiteur->telephone); ?></div>
                            <div class="text-muted small"><?php echo e($visiteur->email ?? 'Sans email'); ?></div>
                        </td>
                        <td>
                            <div class="small fw-bold text-dark"><?php echo e($visiteur->entreprise ?? 'N/A'); ?></div>
                            <div class="text-muted small"><?php echo e($visiteur->fonction ?? 'N/A'); ?></div>
                        </td>
                        <td>
                            <?php $estActif = ($visiteur->statut === 'actif'); ?>
                            <span class="badge <?php echo e($estActif ? 'statut-actif' : 'statut-bloque'); ?> px-3 py-2 rounded-pill shadow-sm">
                                <i class="bi <?php echo e($estActif ? 'bi-check-circle' : 'bi-slash-circle'); ?> me-1"></i>
                                <?php echo e($estActif ? 'Actif' : 'Bloqué'); ?>

                            </span>
                        </td>
                        <td class="text-end pe-4">
                            <div class="d-flex justify-content-end gap-2">
                                <a href="<?php echo e(route('visiteurs.show', $visiteur->id)); ?>" class="btn btn-light btn-sm rounded-circle action-btn" title="Voir">
                                    <i class="bi bi-eye text-primary"></i>
                                </a>
                                
                                <form action="<?php echo e(route('visiteurs.toggle-block', $visiteur->id)); ?>" method="POST" class="d-inline">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('PATCH'); ?>
                                    <button type="submit" class="btn btn-light btn-sm rounded-circle action-btn" 
                                            onclick="return confirm('Changer le statut de <?php echo e($visiteur->prenom); ?> ?')"
                                            title="<?php echo e($estActif ? 'Bloquer' : 'Activer'); ?>">
                                        <i class="bi <?php echo e($estActif ? 'bi-shield-slash text-danger' : 'bi-shield-check text-success'); ?>"></i>
                                    </button>
                                </form>

                                <a href="<?php echo e(route('visiteurs.edit', $visiteur->id)); ?>" class="btn btn-light btn-sm rounded-circle action-btn" title="Modifier">
                                    <i class="bi bi-pencil-square text-warning"></i>
                                </a>
                                
                                <form action="<?php echo e(route('visiteurs.destroy', $visiteur->id)); ?>" method="POST" class="d-inline">
                                    <?php echo csrf_field(); ?> 
                                    <?php echo method_field('DELETE'); ?>
                                    <button type="submit" class="btn btn-light btn-sm rounded-circle action-btn" 
                                            onclick="return confirm('Supprimer définitivement ce visiteur ?')">
                                        <i class="bi bi-trash text-danger"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">
                            <i class="bi bi-inbox display-4 d-block mb-3 opacity-25"></i>
                            Aucun visiteur trouvé.
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        
        <div class="card-footer bg-white border-0 p-4 border-top">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-3">
                <div class="text-muted small order-2 order-md-1">
                    Affichage de <b><?php echo e($visiteurs->firstItem() ?? 0); ?></b> à <b><?php echo e($visiteurs->lastItem() ?? 0); ?></b> sur <b><?php echo e($visiteurs->total()); ?></b> résultats
                </div>
                <div class="order-1 order-md-2">
                    <?php echo e($visiteurs->appends(request()->query())->links('pagination::bootstrap-5')); ?>

                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* CORRECTION LISIBILITÉ BOUTON JOURNAL */
.custom-btn-journal:hover {
    background-color: #212529 !important; /* Fond sombre au survol */
    color: #ffffff !important;           /* Texte blanc au survol */
    border-color: #212529 !important;
}

/* Statut Styles */
.statut-actif { background-color: #d1e7dd; color: #0f5132; border: 1px solid #badbcc; }
.statut-bloque { background-color: #f8d7da; color: #842029; border: 1px solid #f5c2c7; }

/* Stats Icon */
.stat-icon-container { font-size: 2.5rem; opacity: 0.3; transition: all 0.3s ease; }
.card:hover .stat-icon-container { transform: scale(1.1) rotate(5deg); opacity: 0.6; }

/* Boutons d'action */
.action-btn { 
    width: 36px; height: 36px; display: inline-flex; align-items: center; justify-content: center; 
    transition: all 0.2s ease; background: #fff; border: 1px solid #eee !important;
    box-shadow: 0 .125rem .25rem rgba(0,0,0,.075);
}
.action-btn:hover { transform: translateY(-2px); background-color: #f8f9fa !important; border-color: #ddd !important; }

/* Pagination Fix */
.pagination { margin-bottom: 0; }
.page-item.active .page-link { background-color: #0d6efd; border-color: #0d6efd; }
</style>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.principal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\app pro FCPB capchat+authen\FCPB-Gestion-Visiteurs\resources\views/visiteurs/index.blade.php ENDPATH**/ ?>