

<?php $__env->startSection('title', 'Paramètres Système'); ?>

<?php $__env->startSection('contenu'); ?>
<div class="container-fluid py-4 px-4">
    <div class="row mb-4">
        <div class="col-12 text-center text-lg-start">
            <h4 class="fw-bold text-dark mb-1">Configuration du Système</h4>
            <p class="text-muted small">Gérez l'identité de l'institution, les règles de sécurité et les flux visiteurs.</p>
        </div>
    </div>

    <div class="row">
        
        <div class="col-lg-3 mb-4">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden sticky-top" style="top: 20px;">
                <div class="list-group list-group-flush shadow-none" id="v-pills-tab" role="tablist">
                    <?php $__currentLoopData = $settingsGrouped; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $group => $items): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php
                            $groupIcon = match($group) {
                                'identity'      => 'bi-building-gear',
                                'security'      => 'bi-shield-lock',
                                'flux'          => 'bi-person-walking',
                                'badge'         => 'bi-qr-code-scan',
                                'apparence'     => 'bi-palette',
                                'communication' => 'bi-envelope-at',
                                default         => 'bi-gear'
                            };

                            $groupLabel = match($group) {
                                'identity'  => 'Identité',
                                'security'  => 'Sécurité & Horaires',
                                'apparence' => 'Apparence',
                                'flux'      => 'Flux Visites',
                                'badge'     => 'Gestion Badges',
                                default     => ucwords(str_replace('_', ' ', $group))
                            };
                        ?>
                        <button class="list-group-item list-group-item-action p-3 d-flex align-items-center border-0 <?php echo e($loop->first ? 'active' : ''); ?>" 
                                id="tab-<?php echo e($group); ?>-btn" 
                                data-bs-toggle="pill" 
                                data-bs-target="#tab-<?php echo e($group); ?>" 
                                type="button" role="tab">
                            <i class="bi <?php echo e($groupIcon); ?> fs-5 me-3"></i>
                            <span class="fw-semibold"><?php echo e($groupLabel); ?></span>
                        </button>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
        </div>

        
        <div class="col-lg-9">
            <form action="<?php echo e(route('admin.parametres.update')); ?>" method="POST" enctype="multipart/form-data" id="settingsForm">
                <?php echo csrf_field(); ?>
                <?php echo method_field('PATCH'); ?>

                <div class="tab-content" id="v-pills-tabContent">
                    <?php $__currentLoopData = $settingsGrouped; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $group => $settings): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="tab-pane fade <?php echo e($loop->first ? 'show active' : ''); ?>" id="tab-<?php echo e($group); ?>" role="tabpanel">
                            
                            <input type="hidden" name="group_submitted_<?php echo e($group); ?>" value="1">

                            <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
                                <div class="d-flex align-items-center mb-4">
                                    <div class="bg-primary bg-opacity-10 p-2 rounded-3 me-3">
                                        <i class="bi <?php echo e($groupIcon); ?> text-primary fs-4"></i>
                                    </div>
                                    <h5 class="fw-bold mb-0">Réglages <?php echo e($groupLabel); ?></h5>
                                </div>

                                <div class="row g-4">
                                    <?php $__currentLoopData = $settings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $setting): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <div class="col-md-<?php echo e(in_array($setting->type, ['image', 'textarea']) ? '12' : '6'); ?>">
                                            <label class="form-label fw-bold text-dark small mb-1">
                                                <?php echo e($setting->label ?? ucwords(str_replace('_', ' ', $setting->key))); ?>

                                            </label>
                                            
                                            <?php if(in_array($setting->type, ['boolean', 'bool'])): ?>
                                                <div class="form-check form-switch p-0 ms-4 mt-2">
                                                    <input type="hidden" name="<?php echo e($setting->key); ?>" value="0">
                                                    <input class="form-check-input shadow-none" type="checkbox" 
                                                           name="<?php echo e($setting->key); ?>" value="1" 
                                                           <?php echo e(\App\Models\Setting::get($setting->key) == '1' ? 'checked' : ''); ?>>
                                                    <label class="form-check-label text-muted small ms-2">Activer cette option</label>
                                                </div>

                                            <?php elseif($setting->type === 'image'): ?>
                                                <div class="d-flex align-items-center mt-2 p-3 border rounded-3 bg-light bg-opacity-50">
                                                    <?php $currentImg = \App\Models\Setting::get($setting->key); ?>
                                                    <img src="<?php echo e($currentImg ? asset('storage/' . $currentImg) : asset('img/logo-fcpb.png')); ?>" 
                                                         class="rounded shadow-sm me-4 border bg-white" 
                                                         style="height: 60px; width: 60px; object-fit: contain;"
                                                         id="preview-<?php echo e($setting->key); ?>">
                                                    <div class="flex-grow-1">
                                                        <input type="file" name="<?php echo e($setting->key); ?>" class="form-control form-control-sm shadow-none" 
                                                               onchange="previewImage(this, 'preview-<?php echo e($setting->key); ?>')">
                                                    </div>
                                                </div>

                                            <?php elseif($setting->type === 'color' || str_contains($setting->key, 'color')): ?>
                                                <input type="color" name="<?php echo e($setting->key); ?>" 
                                                       class="form-control form-control-color shadow-none border-0" 
                                                       value="<?php echo e(\App\Models\Setting::get($setting->key, '#2d8a42')); ?>">

                                            <?php elseif($setting->type === 'time' || str_contains($setting->key, 'hour') || str_contains($setting->key, 'pause')): ?>
                                                <?php 
                                                    $rawTime = \App\Models\Setting::get($setting->key);
                                                    $formattedTime = !empty($rawTime) ? \Carbon\Carbon::parse($rawTime)->format('H:i') : '';
                                                ?>
                                                <input type="time" name="<?php echo e($setting->key); ?>" class="form-control shadow-none" 
                                                       value="<?php echo e($formattedTime); ?>">

                                            <?php else: ?>
                                                <input type="text" name="<?php echo e($setting->key); ?>" class="form-control shadow-none" 
                                                       value="<?php echo e(\App\Models\Setting::get($setting->key)); ?>">
                                            <?php endif; ?>
                                            
                                            <?php if($setting->description): ?>
                                                <div class="form-text small text-muted"><?php echo e($setting->description); ?></div>
                                            <?php endif; ?>
                                        </div>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>

                <div class="card border-0 shadow-sm rounded-4 p-3 bg-white sticky-bottom mb-5">
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="text-muted small">FCPB - Gestionnaire de Paramètres v1.0</span>
                        <button type="submit" class="btn btn-primary px-5 rounded-pill fw-bold shadow-sm">
                            <i class="bi bi-save me-2"></i>Mettre à jour le système
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<?php $pCol = \App\Models\Setting::get('primary_color', '#2d8a42'); ?>
<style>
    :root { --primary-color: <?php echo e($pCol); ?>; }
    .list-group-item.active { background-color: var(--primary-color) !important; border-color: var(--primary-color) !important; }
    .btn-primary { background-color: var(--primary-color) !important; border-color: var(--primary-color) !important; }
    .text-primary { color: var(--primary-color) !important; }
    .bg-primary { background-color: var(--primary-color) !important; }
    .form-control-color { width: 100%; height: 45px; cursor: pointer; border-radius: 8px; }
    .sticky-bottom { position: sticky; bottom: 20px; z-index: 1000; }
    .form-check-input:checked { background-color: var(--primary-color) !important; border-color: var(--primary-color) !important; }
</style>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    function previewImage(input, previewId) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById(previewId).setAttribute('src', e.target.result);
            }
            reader.readAsDataURL(input.files[0]);
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        <?php if(session('success')): ?>
            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'success',
                title: "<?php echo e(session('success')); ?>",
                showConfirmButton: false,
                timer: 4000,
                timerProgressBar: true
            });
        <?php endif; ?>

        <?php if(session('error')): ?>
            Swal.fire({
                icon: 'error',
                title: 'Erreur technique',
                text: "<?php echo e(session('error')); ?>",
                confirmButtonColor: '<?php echo e($pCol); ?>'
            });
        <?php endif; ?>

        const colorInput = document.querySelector('input[name="primary_color"]');
        if(colorInput) {
            colorInput.addEventListener('input', function() {
                document.documentElement.style.setProperty('--primary-color', this.value);
            });
        }
    });
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.principal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\app pro FCPB capchat+authen\FCPB-Gestion-Visiteurs\resources\views/admin/parametres/index.blade.php ENDPATH**/ ?>