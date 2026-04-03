<?php $__env->startSection('title', 'Programmer une Réunion'); ?>

<?php $__env->startSection('contenu'); ?>
<div class="container-fluid py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card border-0 shadow-lg rounded-4">
                
                <div class="card-header bg-white border-bottom py-3">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <h5 class="fw-bold mb-0 text-success">
                                <i class="bi bi-calendar-plus me-2"></i>Nouvelle Réservation
                            </h5>
                            <p class="text-muted small mb-0">Gestion libre du planning institutionnel</p>
                        </div>
                        <i class="bi bi-shield-lock fs-4 text-success opacity-25"></i>
                    </div>
                </div>

                <div class="card-body p-4">
                    
                    <?php if($errors->any()): ?>
                        <div class="alert alert-danger border-0 shadow-sm mb-4 rounded-3">
                            <ul class="mb-0">
                                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <li><i class="bi bi-exclamation-triangle-fill me-2"></i><?php echo e($error); ?></li>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <form action="<?php echo e(route('reservations.store')); ?>" method="POST" id="reservationForm">
                        <?php echo csrf_field(); ?>

                        <div class="row g-3">
                            
                            <div class="col-12">
                                <label class="form-label fw-bold">Salle de Réunion / Bureau</label>
                                <select name="salle_id" class="form-select rounded-pill shadow-sm" required>
                                    <option value="" selected disabled>Choisir la salle cible...</option>
                                    <?php $__currentLoopData = $salles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $salle): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($salle->id); ?>" <?php echo e(old('salle_id') == $salle->id ? 'selected' : ''); ?>>
                                            <?php echo e($salle->nom); ?> — Bât. <?php echo e($salle->batiment); ?> (<?php echo e($salle->etage == 0 ? 'RDC' : $salle->etage . 'e étage'); ?>)
                                        </option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </div>

                            
                            <div class="col-12">
                                <label class="form-label fw-bold">Objet du rendez-vous / Nom du Visiteur</label>
                                <input type="text" name="nom_visiteur" class="form-control rounded-pill shadow-sm" 
                                       placeholder="Ex: AUDIENCE DG ou RÉUNION DE SERVICE" value="<?php echo e(old('nom_visiteur')); ?>" required>
                            </div>

                            
                            <div class="col-md-4">
                                <label class="form-label fw-bold">Date</label>
                                <input type="date" name="date_reservation" id="date_reservation" class="form-control rounded-pill shadow-sm" 
                                       value="<?php echo e(old('date_reservation')); ?>" required>
                            </div>

                            
                            <div class="col-md-4">
                                <label class="form-label fw-bold">Heure Début</label>
                                <input type="time" name="heure_debut" id="heure_debut" class="form-control rounded-pill shadow-sm" 
                                       value="<?php echo e(old('heure_debut', '08:00')); ?>" required>
                            </div>

                            
                            <div class="col-md-4">
                                <label class="form-label fw-bold">Heure Fin</label>
                                <input type="time" name="heure_fin" id="heure_fin" class="form-control rounded-pill shadow-sm" 
                                       value="<?php echo e(old('heure_fin', '16:00')); ?>" required>
                            </div>

                            
                            <div class="col-12">
                                <label class="form-label fw-bold">Description / Contexte (Optionnel)</label>
                                <textarea name="description" class="form-control rounded-4 shadow-sm" rows="3" placeholder="Précisez ici les besoins spécifiques..."><?php echo e(old('description')); ?></textarea>
                            </div>
                        </div>

                        
                        <div class="alert bg-light text-success border-0 rounded-4 mt-4 small">
                            <i class="bi bi-info-circle-fill me-2"></i>
                            Rappel : Les réservations sont possibles **tous les jours de la semaine**, de 08h00 à 16h00.
                        </div>

                        <div class="d-flex justify-content-between align-items-center mt-4">
                            <a href="<?php echo e(route('reservations.index')); ?>" class="btn btn-light rounded-pill px-4 border text-muted">
                                <i class="bi bi-arrow-left me-2"></i>Retour
                            </a>
                            <button type="submit" class="btn btn-success rounded-pill px-5 shadow fw-bold">
                                <i class="bi bi-check-lg me-2"></i>Valider la Réservation
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('reservationForm');

    form.addEventListener('submit', function(e) {
        const debut = document.getElementById('heure_debut').value;
        const fin = document.getElementById('heure_fin').value;

        // Validation chronologique simple
        if (debut && fin && debut >= fin) {
            e.preventDefault();
            alert("🚫 L'heure de fin doit être strictement après l'heure de début.");
            return;
        }
    });
});
</script>

<style>
    .text-success { color: #198754 !important; }
    .btn-success { background-color: #198754 !important; border-color: #198754 !important; }
    .btn-success:hover { background-color: #146c43 !important; }
    .form-control:focus, .form-select:focus {
        border-color: #198754;
        box-shadow: 0 0 0 0.25rem rgba(25, 135, 84, 0.25);
    }
</style>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.principal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\app pro FCPB capchat+authen\FCPB-Gestion-Visiteurs\resources\views/reservations/create.blade.php ENDPATH**/ ?>