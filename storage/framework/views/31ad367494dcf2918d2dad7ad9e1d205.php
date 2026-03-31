

<?php $__env->startSection('title', 'Analyses de Satisfaction'); ?>

<?php $__env->startSection('contenu'); ?>

<link href="<?php echo e(asset('vendor/select2/css/select2.min.css')); ?>" rel="stylesheet" />

<style>
    /* Gestion de l'impression */
    @media print {
        .btn, .sidebar, .navbar, .no-print, .breadcrumb, .top-header, .alert-hors-service, .filter-section, .select2-container, .card-footer { 
            display: none !important; 
        }
        .card { border: none !important; box-shadow: none !important; }
        .container-fluid { width: 100% !important; padding: 0 !important; }
        .main-content { margin-left: 0 !important; padding: 0 !important; }
        body { background-color: white !important; }
    }
    
    /* Style Select2 */
    .select2-container--default .select2-selection--single {
        height: 50px !important;
        background-color: #ffffff !important;
        border: 2px solid #e9ecef !important;
        border-radius: 10px !important;
        display: flex;
        align-items: center;
        font-size: 1.1rem;
    }
    .select2-container--default .select2-selection--single .select2-selection__rendered {
        color: #198754 !important;
        font-weight: 600;
    }

    /* Cartes de Statistiques */
    .card-stats {
        border-radius: 20px;
        border: none;
        transition: transform 0.3s ease;
        color: white !important;
        box-shadow: 0 8px 15px rgba(0,0,0,0.1);
    }
    .card-stats:hover { transform: translateY(-5px); }
    .card-stats h2 { font-size: 2.3rem; font-weight: 800; }
    .card-stats h6 { font-weight: 700; letter-spacing: 0.5px; color: rgba(255,255,255,0.9); }
    
    .bg-stat-total { background: linear-gradient(135deg, #198754 0%, #145c32 100%); }
    .bg-stat-accueil { background: linear-gradient(135deg, #28a745 0%, #85d011 100%); }
    .bg-stat-rapidite { background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%); }
    .bg-stat-globale { background: linear-gradient(135deg, #134e5e 0%, #71b280 100%); }

    /* Tableau */
    .table thead th {
        background-color: #f8f9fa;
        text-transform: uppercase;
        font-size: 0.85rem;
        font-weight: 700;
        color: #198754; 
        padding: 15px;
        border-bottom: 2px solid #198754;
    }
    .text-agent { color: #198754; font-weight: 700; }
    .text-visiteur { font-weight: 700; color: #212529; }
    .comment-text { color: #495057; font-style: italic; font-size: 0.9rem; }
    .badge-score { font-size: 0.9rem; padding: 8px 15px; }
</style>

<div class="container-fluid py-4">
    
    <div class="d-flex justify-content-between align-items-center mb-4 no-print">
        <div>
            <h2 class="mb-0 text-dark fw-bold">
                <i class="bi bi-graph-up-arrow me-2 text-success"></i>Analyses de Satisfaction
            </h2>
            <p class="text-muted mb-0">Indicateurs de performance basés sur l'agent visité.</p>
        </div>
        <div>
            <button onclick="window.print()" class="btn btn-outline-dark shadow-sm me-2">
                <i class="bi bi-printer me-1"></i> Imprimer
            </button>
            <a href="<?php echo e(route('evaluations.export', ['agent_id' => request('agent_id')])); ?>" class="btn btn-success shadow-sm px-4">
                <i class="bi bi-file-earmark-excel me-1"></i> Exporter Excel
            </a>
        </div>
    </div>

    
    <div class="card shadow-sm border-0 mb-4 filter-section">
        <div class="card-body bg-light rounded-3 border-start border-success border-4">
            <form action="<?php echo e(route('evaluations.index')); ?>" method="GET" id="searchForm" class="row align-items-end g-3">
                <div class="col-md-9">
                    <label class="form-label small fw-bold text-muted text-uppercase">Filtrer par Agent Évalué</label>
                    <select name="agent_id" id="agentSearch" class="form-control">
                        <option value=""></option> 
                        <?php $__currentLoopData = $agents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $agent): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            
                            <option value="<?php echo e($agent->name); ?>" <?php echo e(request('agent_id') == $agent->name ? 'selected' : ''); ?>>
                                <?php echo e(strtoupper($agent->name)); ?>

                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <?php if(request('agent_id')): ?>
                        <a href="<?php echo e(route('evaluations.index')); ?>" class="btn btn-secondary w-100 py-2">
                            <i class="bi bi-arrow-counterclockwise"></i> Réinitialiser
                        </a>
                    <?php else: ?>
                        <button type="submit" class="btn btn-success w-100 py-2 fw-bold">
                            <i class="bi bi-funnel"></i> Appliquer
                        </button>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </div>

    
    <div class="row g-4 mb-5">
        <div class="col-md-3">
            <div class="card card-stats bg-stat-total h-100">
                <div class="card-body text-center py-4">
                    <h6 class="text-uppercase mb-2">Total Avis</h6>
                    <h2 class="mb-0"><?php echo e($stats['total_avis']); ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card card-stats bg-stat-accueil h-100">
                <div class="card-body text-center py-4">
                    <h6 class="text-uppercase mb-2">Moyenne Accueil</h6>
                    <h2 class="mb-0"><?php echo e($stats['avg_accueil']); ?><small class="fs-5">/5</small></h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card card-stats bg-stat-rapidite h-100">
                <div class="card-body text-center py-4">
                    <h6 class="text-uppercase mb-2">Moyenne Rapidité</h6>
                    <h2 class="mb-0"><?php echo e($stats['avg_rapidite']); ?><small class="fs-5">/5</small></h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card card-stats bg-stat-globale h-100">
                <div class="card-body text-center py-4">
                    <h6 class="text-uppercase mb-2">Satisfaction Globale</h6>
                    <h2 class="mb-0"><?php echo e($stats['avg_satisfaction']); ?><small class="fs-5">/5</small></h2>
                </div>
            </div>
        </div>
    </div>

    
    <div class="card shadow-sm border-0 rounded-4 overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th class="ps-4 text-center">Date</th>
                        <th>Visiteur</th>
                        <th>Agent Évalué</th>
                        <th>Détails</th>
                        <th class="text-center">Note</th>
                        <th>Commentaire</th>
                        <th class="text-center no-print">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $evaluations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $evaluation): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td class="ps-4 text-center text-muted small fw-bold">
                                <?php echo e($evaluation->created_at->format('d/m/Y')); ?><br>
                                <span class="fw-normal text-secondary"><?php echo e($evaluation->created_at->format('H:i')); ?></span>
                            </td>
                            <td>
                                <div class="text-visiteur"><?php echo e($evaluation->visite->visiteur->nom_complet ?? '—'); ?></div>
                                <small class="text-success fw-bold"><?php echo e($evaluation->visite->code_visite ?? 'VST-'.$evaluation->visite_id); ?></small>
                            </td>
                            <td>
                                <span class="text-agent text-uppercase fw-bold">
                                    <i class="bi bi-person-badge me-1"></i> 
                                    
                                    <?php echo e($evaluation->visite->agent_visite ?? 'Non précisé'); ?>

                                </span>
                            </td>
                            <td>
                                <div class="small">
                                    <span class="label-detail">Accueil:</span> <span class="fw-bold text-success"><?php echo e($evaluation->accueil); ?>/5</span><br>
                                    <span class="label-detail">Rapidité:</span> <span class="fw-bold text-success"><?php echo e($evaluation->rapidite); ?>/5</span>
                                </div>
                            </td>
                            <td class="text-center">
                                <?php
                                    $score = $evaluation->satisfaction_globale;
                                    $color = $score >= 4 ? 'success' : ($score >= 3 ? 'warning' : 'danger');
                                ?>
                                <span class="badge rounded-pill shadow-sm bg-<?php echo e($color); ?> badge-score">
                                    <?php echo e($score); ?> / 5
                                </span>
                            </td>
                            <td class="comment-text" style="max-width: 250px; overflow-wrap: break-word;">
                                <?php echo e($evaluation->commentaire ?: 'Aucune remarque'); ?>

                            </td>
                            <td class="text-center no-print">
                                <div class="btn-group">
                                    <a href="<?php echo e(route('visites.show', $evaluation->visite_id)); ?>" class="btn btn-sm btn-outline-success">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <form action="<?php echo e(route('evaluations.destroy', $evaluation->id)); ?>" method="POST" onsubmit="return confirm('Supprimer cet avis ?')">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('DELETE'); ?>
                                        <button type="submit" class="btn btn-sm btn-outline-danger ms-1">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">
                                <i class="bi bi-inbox fs-1 d-block mb-3 text-success"></i>
                                <span class="fw-bold">Aucune évaluation enregistrée.</span>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        
        <?php if($evaluations->hasPages()): ?>
        <div class="card-footer bg-white py-3 no-print border-top">
            <div class="d-flex justify-content-center">
                <?php echo e($evaluations->appends(request()->input())->links()); ?>

            </div>
        </div>
        <?php endif; ?>
    </div>
</div>

<script src="<?php echo e(asset('vendor/jquery/jquery.min.js')); ?>"></script>
<script src="<?php echo e(asset('vendor/select2/js/select2.min.js')); ?>"></script>

<script>
    $(document).ready(function() {
        $('#agentSearch').select2({
            placeholder: "🔍 Sélectionner un agent...",
            allowClear: true,
            width: '100%'
        });

        // Soumission automatique lors du changement
        $('#agentSearch').on('change', function () {
            $('#searchForm').submit();
        });
    });
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.principal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\app pro FCPB capchat+authen\FCPB-Gestion-Visiteurs\resources\views/evaluations/index.blade.php ENDPATH**/ ?>