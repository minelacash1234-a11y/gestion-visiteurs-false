

<?php $__env->startSection('title', 'Stock des Badges'); ?>

<?php $__env->startSection('contenu'); ?>
<div class="container-fluid py-4">
    <?php if($errors->any()): ?>
        <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-4 mb-4" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>
            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <span><?php echo e($error); ?></span>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    
    <div class="row align-items-center mb-4 g-3">
        <div class="col-md-4">
            <h1 class="h3 mb-0 text-gray-800 fw-bold">🗂️ Stock des Badges</h1>
            <p class="text-muted small mb-0">Inventaire et état du matériel d'identification (FCPB)</p>
        </div>
        <div class="col-md-5">
            <div class="input-group shadow-sm rounded-pill overflow-hidden border-0 bg-white">
                <span class="input-group-text bg-white border-0 ps-3"><i class="bi bi-search text-muted"></i></span>
                <input type="text" id="searchInput" class="form-control border-0 py-2 shadow-none" placeholder="Rechercher un code badge (ex: B-101)...">
            </div>
        </div>
        <div class="col-md-3 text-end d-flex justify-content-end gap-2">
            <button type="button" class="btn btn-outline-danger shadow-sm rounded-pill px-3 fw-bold" data-bs-toggle="modal" data-bs-target="#modalPerteBadge">
                <i class="bi bi-shield-x me-1"></i> Perte
            </button>
            <button type="button" class="btn btn-success shadow-sm rounded-pill px-3 fw-bold" data-bs-toggle="modal" data-bs-target="#modalAddBadge">
                <i class="bi bi-plus-lg me-1"></i> Nouveau
            </button>
        </div>
    </div>

    
    <div class="row mb-4 g-3">
        <?php
            $cards = [
                ['Total Stock', $stats['total'], 'primary', 'bi-box-seam'],
                ['Disponibles', $stats['disponible'], 'success', 'bi-check-circle'],
                ['En cours d\'usage', $stats['occupe'], 'info', 'bi-person-badge'],
                ['Alertes (Perdus/H.S)', $stats['alerte'], 'danger', 'bi-exclamation-triangle']
            ];
        ?>
        <?php $__currentLoopData = $cards; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $card): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-white border-start border-<?php echo e($card[2]); ?> border-4 h-100">
                <div class="small text-muted fw-bold text-uppercase" style="font-size: 0.65rem;">
                    <i class="bi <?php echo e($card[3]); ?> me-1"></i> <?php echo e($card[0]); ?>

                </div>
                <div class="h4 fw-bold mb-0 text-dark"><?php echo e($card[1]); ?></div>
            </div>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>

    
    <div class="card border-0 shadow-sm rounded-4" style="overflow: visible !important;">
        <div class="table-responsive" style="overflow: visible !important;">
            <table class="table table-hover align-middle mb-0" id="badgeTable">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4 border-0 text-uppercase small fw-bold">Code</th>
                        <th class="border-0 text-uppercase small fw-bold">Type</th>
                        <th class="border-0 text-uppercase small fw-bold text-center">Statut</th>
                        <th class="border-0 text-uppercase small fw-bold text-center">Dernière Activité</th>
                        <th class="border-0 text-uppercase small fw-bold text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $badges; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $badge): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr class="badge-row">
                        <td class="ps-4">
                            <span class="fw-bold text-primary badge-code"><?php echo e($badge->code_badge); ?></span>
                        </td>
                        <td>
                            <span class="badge bg-secondary-subtle text-secondary border-0 px-2 small"><?php echo e(ucfirst($badge->type)); ?></span>
                        </td>
                        <td class="text-center">
                            <?php
                                $statusStyle = match(strtolower($badge->statut)) {
                                    'disponible' => ['success', 'DISPONIBLE'],
                                    'occupe'     => ['info', 'OCCUPÉ'],
                                    'perdu'      => ['danger', 'PERDU'],
                                    'defectueux' => ['warning', 'DÉFECTUEUX'],
                                    default      => ['secondary', strtoupper($badge->statut)],
                                };
                            ?>
                            <span class="badge bg-<?php echo e($statusStyle[0]); ?>-subtle text-<?php echo e($statusStyle[0]); ?> border border-<?php echo e($statusStyle[0]); ?> px-3 rounded-pill" style="font-size: 0.75rem;">
                                <?php echo e($statusStyle[1]); ?>

                            </span>
                        </td>
                        <td class="text-center">
                            <span class="text-muted small"><?php echo e($badge->updated_at->format('d/m/Y H:i')); ?></span>
                        </td>
                        <td class="text-end pe-4">
                            <div class="dropdown">
                                
                                <button class="btn btn-link text-muted p-0 shadow-none" type="button" data-bs-toggle="dropdown" data-bs-boundary="viewport" aria-expanded="false">
                                    <i class="bi bi-three-dots-vertical fs-5"></i>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0 animate-slide-in">
                                    <li><h6 class="dropdown-header small fw-bold text-uppercase">Options du badge</h6></li>
                                    
                                    <?php if($badge->statut !== 'disponible' && $badge->statut !== 'occupe'): ?>
                                    <li>
                                        <form action="<?php echo e(route('badges.updateStatut', $badge->id)); ?>" method="POST">
                                            <?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
                                            <input type="hidden" name="statut" value="disponible">
                                            <button type="submit" class="dropdown-item d-flex align-items-center">
                                                <i class="bi bi-check2-circle text-success me-2"></i> Remettre en service
                                            </button>
                                        </form>
                                    </li>
                                    <?php endif; ?>

                                    <?php if($badge->statut === 'disponible'): ?>
                                    <li>
                                        <form action="<?php echo e(route('badges.updateStatut', $badge->id)); ?>" method="POST">
                                            <?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
                                            <input type="hidden" name="statut" value="defectueux">
                                            <button type="submit" class="dropdown-item d-flex align-items-center">
                                                <i class="bi bi-tools text-warning me-2"></i> Marquer Défectueux
                                            </button>
                                        </form>
                                    </li>
                                    <li>
                                        <button type="button" class="dropdown-item d-flex align-items-center text-danger" 
                                                data-bs-toggle="modal" data-bs-target="#modalPerteBadge"
                                                onclick="document.getElementById('perte_badge_id').value = '<?php echo e($badge->id); ?>'">
                                            <i class="bi bi-shield-x me-2"></i> Déclarer Perdu
                                        </button>
                                    </li>
                                    <?php endif; ?>

                                    <li><hr class="dropdown-divider opacity-50"></li>
                                    
                                    <li>
                                        <form action="<?php echo e(route('badges.destroy', $badge->id)); ?>" method="POST" onsubmit="return confirm('Retirer ce badge du stock définitivement ?')">
                                            <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                            <button type="submit" class="dropdown-item text-danger d-flex align-items-center <?php echo e($badge->statut === 'occupe' ? 'disabled' : ''); ?>">
                                                <i class="bi bi-trash3 me-2"></i> Supprimer du stock
                                            </button>
                                        </form>
                                    </li>
                                </ul>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="5" class="text-center py-5 text-muted">
                            <i class="bi bi-inbox fs-2 d-block mb-2"></i> Aucun badge trouvé.
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>


<div class="modal fade" id="modalAddBadge" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <form action="<?php echo e(route('badges.store')); ?>" method="POST" class="modal-content border-0 shadow-lg rounded-4">
            <?php echo csrf_field(); ?>
            <div class="modal-header border-0 bg-light p-4">
                <h5 class="modal-title fw-bold">✨ Nouveau Badge</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="mb-3">
                    <label class="form-label small fw-bold text-uppercase">Code du Badge *</label>
                    <input type="text" name="code_badge" class="form-control rounded-3 border-secondary-subtle py-2 <?php $__errorArgs = ['code_badge'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                           placeholder="Ex: B-101" value="<?php echo e(old('code_badge')); ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-bold text-uppercase">Catégorie</label>
                    <select name="type" class="form-select rounded-3 border-secondary-subtle py-2">
                        <option value="visiteur">Visiteur Standard</option>
                        <option value="prestataire">Prestataire</option>
                        <option value="personnel">Personnel</option>
                    </select>
                </div>
                <div class="mb-1">
                    <label class="form-label small fw-bold text-uppercase text-muted">Note (optionnel)</label>
                    <textarea name="description" class="form-control rounded-3 border-secondary-subtle" rows="2"><?php echo e(old('description')); ?></textarea>
                </div>
            </div>
            <div class="modal-footer border-0 p-4">
                <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Annuler</button>
                <button type="submit" class="btn btn-success rounded-pill px-4 shadow-sm fw-bold">Enregistrer</button>
            </div>
        </form>
    </div>
</div>

<?php echo $__env->make('badges.partials.modal_perte', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

<style>
    /* CRITIQUE : Permet au dropdown de déborder de la table sans scrollbars */
    .table-responsive { overflow: visible !important; }
    .card { overflow: visible !important; }
    
    .animate-slide-in { animation: slideIn 0.2s ease-out forwards; }
    @keyframes slideIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
    
    .dropdown-menu { 
        border-radius: 12px; 
        padding: 8px; 
        min-width: 210px; 
        z-index: 2000 !important; /* Force l'affichage au premier plan */
    }
    
    .dropdown-item { border-radius: 8px; padding: 8px 12px; font-size: 0.85rem; font-weight: 500; }
    .alert { border-radius: 15px; }
</style>

<script>
    document.getElementById('searchInput').addEventListener('keyup', function() {
        let searchTerm = this.value.toLowerCase().trim();
        let rows = document.querySelectorAll('.badge-row');
        rows.forEach(row => {
            let codeCell = row.querySelector('.badge-code');
            if (codeCell) {
                let code = codeCell.textContent.toLowerCase();
                row.style.display = code.includes(searchTerm) ? "" : "none";
            }
        });
    });
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.principal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\app pro FCPB capchat+authen\FCPB-Gestion-Visiteurs\resources\views/badges/index.blade.php ENDPATH**/ ?>