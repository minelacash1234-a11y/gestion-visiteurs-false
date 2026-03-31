

<?php $__env->startSection('title', 'Évaluation de votre visite - FCPB'); ?>

<?php $__env->startSection('contenu'); ?>
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-6 col-md-8">
            
            <?php if(session('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show rounded-4 mb-4 shadow-sm" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i> <?php echo e(session('error')); ?>

                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <div class="card shadow-lg border-0 rounded-4">
                <div class="card-header bg-success text-white text-center py-4 rounded-top-4">
                    <div class="mb-2">
                        <i class="bi bi-patch-check-fill fs-1"></i>
                    </div>
                    <h3 class="fw-bold mb-0">VOTRE AVIS COMPTE</h3>
                    <p class="mb-0 opacity-75">Aidez-nous à améliorer la qualité de notre accueil</p>
                </div>

                <div class="card-body p-4 p-md-5">
                    
                    <div class="alert alert-light border-start border-success border-4 mb-4 shadow-sm">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0">
                                <i class="bi bi-person-badge fs-2 text-success"></i>
                            </div>
                            <div class="ms-3">
                                <h6 class="mb-0 fw-bold"><?php echo e($visite->agent_visite ?? 'Agent non spécifié'); ?></h6>
                                <small class="text-muted">
                                    <?php echo e($visite->service_visite ?? 'Service FCPB'); ?> • 
                                    Visite du <?php echo e($visite->created_at ? $visite->created_at->format('d/m/Y') : now()->format('d/m/Y')); ?>

                                </small>
                            </div>
                        </div>
                    </div>

                    <form action="<?php echo e(route('evaluations.store')); ?>" method="POST">
                        <?php echo csrf_field(); ?>
                        
                        <input type="hidden" name="visite_id" value="<?php echo e($visite->id); ?>">

                        
                        <div class="mb-5 text-center">
                            <label class="form-label d-block fw-bold fs-5 mb-3 text-dark">
                                <span class="text-success">1.</span> Comment jugez-vous l'accueil ?
                            </label>
                            <div class="rating-group d-flex justify-content-between px-2">
                                <?php for($i = 1; $i <= 5; $i++): ?>
                                    <div class="rating-item">
                                        <input type="radio" class="btn-check" name="accueil" id="acc_<?php echo e($i); ?>" value="<?php echo e($i); ?>" <?php echo e(old('accueil') == $i ? 'checked' : ''); ?> required>
                                        <label class="btn btn-outline-success rounded-circle p-0 d-flex align-items-center justify-content-center shadow-sm" for="acc_<?php echo e($i); ?>" style="width: 50px; height: 50px;">
                                            <span class="fs-5 fw-bold"><?php echo e($i); ?></span>
                                        </label>
                                    </div>
                                <?php endfor; ?>
                            </div>
                        </div>

                        
                        <div class="mb-5 text-center">
                            <label class="form-label d-block fw-bold fs-5 mb-3 text-dark">
                                <span class="text-success">2.</span> Rapidité de traitement ?
                            </label>
                            <div class="rating-group d-flex justify-content-between px-2">
                                <?php for($i = 1; $i <= 5; $i++): ?>
                                    <div class="rating-item">
                                        <input type="radio" class="btn-check" name="rapidite" id="rap_<?php echo e($i); ?>" value="<?php echo e($i); ?>" <?php echo e(old('rapidite') == $i ? 'checked' : ''); ?> required>
                                        <label class="btn btn-outline-success rounded-circle p-0 d-flex align-items-center justify-content-center shadow-sm" for="rap_<?php echo e($i); ?>" style="width: 50px; height: 50px;">
                                            <span class="fs-5 fw-bold"><?php echo e($i); ?></span>
                                        </label>
                                    </div>
                                <?php endfor; ?>
                            </div>
                        </div>

                        
                        <div class="mb-5 text-center">
                            <label class="form-label d-block fw-bold fs-5 mb-3 text-dark">
                                <span class="text-success">3.</span> Satisfaction générale ?
                            </label>
                            <div class="rating-group d-flex justify-content-center flex-wrap gap-2">
                                <?php for($i = 1; $i <= 5; $i++): ?>
                                    <div class="rating-item">
                                        <input type="radio" class="btn-check" name="satisfaction_globale" id="sat_<?php echo e($i); ?>" value="<?php echo e($i); ?>" <?php echo e(old('satisfaction_globale') == $i ? 'checked' : ''); ?> required>
                                        <label class="btn btn-outline-success btn-lg px-4 py-2 shadow-sm rounded-pill" for="sat_<?php echo e($i); ?>">
                                            <i class="bi bi-star-fill small"></i> <?php echo e($i); ?>

                                        </label>
                                    </div>
                                <?php endfor; ?>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold text-dark">Avez-vous des suggestions d'amélioration ?</label>
                            <textarea name="commentaire" class="form-control rounded-3 border-success-subtle shadow-sm" rows="3" placeholder="Votre message ici (Optionnel)..."><?php echo e(old('commentaire')); ?></textarea>
                            <?php $__errorArgs = ['commentaire'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <small class="text-danger"><?php echo e($message); ?></small> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        <button type="submit" class="btn btn-success w-100 btn-lg rounded-pill py-3 fw-bold shadow-sm transition-all hover-lift">
                            VALIDER MON AVIS <i class="bi bi-send-fill ms-2"></i>
                        </button>
                    </form>
                </div>
            </div>

            <div class="text-center mt-4">
                <a href="<?php echo e(route('visites.index')); ?>" class="text-muted text-decoration-none small">
                    <i class="bi bi-arrow-left"></i> Retourner sans évaluer
                </a>
            </div>
        </div>
    </div>
</div>

<style>
    .btn-outline-success:hover {
        background-color: #2d8a42 !important; /* Vert FCPB */
        color: white !important;
        transform: scale(1.1);
    }
    .btn-check:checked + .btn-outline-success {
        background-color: #2d8a42 !important;
        color: white !important;
        box-shadow: 0 0 15px rgba(45, 138, 66, 0.4) !important;
        transform: scale(1.15);
        border-width: 2px;
    }
    .hover-lift:hover {
        transform: translateY(-2px);
    }
    .transition-all {
        transition: all 0.2s ease-in-out;
    }
    @media (max-width: 576px) {
        .rating-group { gap: 5px !important; }
        .rating-item label { width: 45px !important; height: 45px !important; padding: 0 !important; }
    }
</style>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.principal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\app pro FCPB capchat+authen\FCPB-Gestion-Visiteurs\resources\views/evaluations/create.blade.php ENDPATH**/ ?>