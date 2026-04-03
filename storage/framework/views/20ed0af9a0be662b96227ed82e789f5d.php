<?php $__env->startSection('title', 'Journal des Visites'); ?>

<?php $__env->startSection('contenu'); ?>
<div class="container-fluid py-4">

    
    <?php
        $maintenant = now();
        $heure = $maintenant->format('H:i');
        $jour = $maintenant->dayOfWeek; // 6 = Samedi, 0 = Dimanche
        
        // Configuration selon vos règles métier
        $estEnPause = ($heure >= '12:30' && $heure < '13:30');
        $estFerme = ($heure >= '16:00' || $heure < '08:00');
        $estWeekend = ($jour == 6 || $jour == 0);
        $accesRestreint = ($estEnPause || $estFerme || $estWeekend);
    ?>

    
    <div class="row g-3 mb-4 text-white">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm bg-success bg-gradient h-100" style="border-radius: 15px;">
                <div class="card-body d-flex align-items-center justify-content-between p-4">
                    <div>
                        <h6 class="small text-uppercase opacity-75 mb-1 fw-bold">1. Visites Jour</h6>
                        <h2 class="fw-bold mb-0"><?php echo e($stats['visites_jour'] ?? 0); ?></h2>
                    </div>
                    <div class="bg-white bg-opacity-25 rounded-circle p-3">
                        <i class="bi bi-people fs-3"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm bg-primary bg-gradient h-100" style="border-radius: 15px;">
                <div class="card-body d-flex align-items-center justify-content-between p-4">
                    <div>
                        <h6 class="small text-uppercase opacity-75 mb-1 fw-bold">2. En cours</h6>
                        <h2 class="fw-bold mb-0"><?php echo e($stats['en_cours'] ?? 0); ?></h2>
                    </div>
                    <div class="bg-white bg-opacity-25 rounded-circle p-3">
                        <i class="bi bi-clock-history fs-3"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm bg-secondary bg-gradient h-100" style="border-radius: 15px;">
                <div class="card-body d-flex align-items-center justify-content-between p-4">
                    <div>
                        <h6 class="small text-uppercase opacity-75 mb-1 fw-bold">3. Terminées</h6>
                        <h2 class="fw-bold mb-0"><?php echo e($stats['terminees'] ?? 0); ?></h2>
                    </div>
                    <div class="bg-white bg-opacity-25 rounded-circle p-3">
                        <i class="bi bi-check2-circle fs-3"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-header bg-white py-3 border-0">
            <div class="row align-items-center g-3">
                <div class="col-md-3">
                    <h5 class="fw-bold m-0 text-dark">Journal des Visites</h5>
                </div>
                
                <div class="col-md-5">
                    <div class="input-group border rounded-pill px-3 bg-light">
                        <span class="input-group-text bg-transparent border-0"><i class="bi bi-search text-dark"></i></span>
                        <input type="text" id="searchInput" class="form-control bg-transparent border-0 py-2 text-dark fw-medium" 
                               placeholder="Rechercher par nom, code ou badge..." onkeyup="filterVisites()">
                    </div>
                </div>

                <div class="col-md-4 text-md-end">
                    <div class="d-flex gap-2 justify-content-md-end">
                        <a href="<?php echo e(route('visites.index')); ?>" class="btn btn-outline-secondary rounded-pill px-3 shadow-sm fw-bold">
                            <i class="bi bi-arrow-clockwise me-1"></i> Actualiser
                        </a>
                        
                        
                        <a href="<?php echo e($accesRestreint ? '#' : route('visites.create')); ?>" 
                           id="btnNouvelleVisite"
                           class="btn btn-fcpb rounded-pill px-3 shadow-sm fw-bold <?php echo e($accesRestreint ? 'opacity-75' : ''); ?>"
                           onclick="return verifierAcces(event, <?php echo e($estEnPause ? 'true' : 'false'); ?>, <?php echo e($estFerme ? 'true' : 'false'); ?>, <?php echo e($estWeekend ? 'true' : 'false'); ?>)">
                             <i class="bi bi-plus-lg me-1"></i> Nouvelle Visite
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="table-responsive" style="overflow: visible;">
            <table class="table table-hover align-middle mb-0" id="visitesTable">
                <thead class="table-light">
                    <tr class="small text-uppercase text-dark fw-bold">
                        <th class="ps-4">Code / Badge</th>
                        <th>Visiteur</th>
                        <th>Agent / Service</th>
                        <th>Horaires</th>
                        <th class="text-center">Statut</th>
                        <th class="text-center">Durée</th>
                        <th class="text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $visites; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr class="visite-row border-bottom">
                        <td class="ps-4">
                            <div class="fw-bold text-success"><?php echo e($v->code_visite); ?></div>
                            <small class="badge bg-light text-muted border">ID: <?php echo e($v->numero_badge); ?></small>
                        </td>
                        <td>
                            <div class="fw-bold text-dark"><?php echo e(strtoupper($v->visiteur->nom)); ?> <?php echo e($v->visiteur->prenom); ?></div>
                            <small class="text-secondary fw-bold"><?php echo e($v->visiteur->societe ?? 'Particulier'); ?></small>
                        </td>
                        <td>
                            <div class="fw-bold text-dark"><?php echo e($v->agent_visite); ?></div>
                            <span class="badge bg-light text-dark border border-secondary-subtle small fw-bold"><?php echo e($v->service_visite); ?></span>
                        </td>
                        <td>
                            <div class="text-success small fw-bold mb-1">
                                <i class="bi bi-box-arrow-in-right me-1"></i>
                                <?php echo e($v->heure_entree ? $v->heure_entree->format('H:i') : '--:--'); ?>

                            </div>
                            <div class="text-danger small fw-bold">
                                <i class="bi bi-box-arrow-right me-1"></i>
                                <?php echo e($v->heure_sortie ? $v->heure_sortie->format('H:i') : '--:--'); ?>

                            </div>
                        </td>
                        
                        <td class="text-center">
                            <?php if($v->statut == 'en_cours'): ?> 
                                <span class="badge rounded-pill bg-success text-white px-3 py-2 shadow-sm fw-bold">
                                    <i class="bi bi-circle-fill me-1 small pulse-dot"></i> EN COURS
                                </span>
                            <?php else: ?> 
                                <span class="badge rounded-pill bg-light text-dark border border-dark-subtle px-3 py-2 fw-bold">
                                    <i class="bi bi-check-circle-fill me-1 text-secondary"></i> Terminée
                                </span>
                            <?php endif; ?>
                        </td>

                        <td class="text-center">
                            <?php if($v->statut == 'en_cours'): ?>
                                <div class="live-counter" data-start="<?php echo e($v->heure_entree->format('Y-m-d H:i:s')); ?>">
                                    <div class="d-inline-flex align-items-center justify-content-center py-2 px-3 rounded-pill bg-danger text-white shadow" style="min-width: 120px;">
                                        <i class="bi bi-stopwatch-fill me-2 pulse-dot"></i>
                                        <span class="timer-display fw-bold">0s</span>
                                    </div>
                                </div>
                            <?php else: ?>
                                <div class="d-inline-flex align-items-center justify-content-center py-2 px-3 rounded-pill shadow-sm" 
                                     style="min-width: 120px; background-color: #d1e3ff; color: #001d3d; font-weight: 800; border: 2px solid #001d3d;">
                                    <i class="bi bi-clock-history me-2"></i>
                                    <span><?php echo e($v->duree_formatee); ?></span>
                                </div>
                            <?php endif; ?>
                        </td>

                        <td class="text-end pe-4">
                            <div class="dropdown">
                                <button class="btn btn-white btn-sm rounded-circle shadow-sm border border-dark-subtle" data-bs-toggle="dropdown">
                                    <i class="bi bi-three-dots-vertical text-dark"></i>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0">
                                    <li><a class="dropdown-item fw-bold py-2" href="<?php echo e(route('visites.show', $v->id)); ?>"><i class="bi bi-eye me-2 text-success"></i> Détails</a></li>
                                    
                                    <?php if($v->statut === 'en_cours'): ?>
                                        <li><hr class="dropdown-divider"></li>
                                        <li>
                                            <form action="<?php echo e(route('visites.scan.process')); ?>" method="POST">
                                                <?php echo csrf_field(); ?>
                                                <input type="hidden" name="code_visite" value="<?php echo e($v->code_visite); ?>">
                                                <button type="submit" class="dropdown-item text-danger fw-bold py-2">
                                                    <i class="bi bi-door-closed me-2"></i> Marquer Sortie
                                                </button>
                                            </form>
                                        </li>
                                    <?php endif; ?>
                                </ul>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="7" class="text-center py-5 text-dark">
                            <i class="bi bi-inbox fs-1 d-block mb-2 opacity-50"></i>
                            <span class="fw-bold">Aucune visite enregistrée aujourd'hui.</span>
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        
        <?php if(method_exists($visites, 'hasPages') && $visites->hasPages()): ?>
        <div class="card-footer bg-white border-0 p-3">
            <?php echo e($visites->links()); ?>

        </div>
        <?php endif; ?>
    </div>
</div>

<style>
    /* Global fixes */
    .dropdown-menu { z-index: 9999 !important; }
    .text-dark { color: #1a1d20 !important; }
    .fw-bold { font-weight: 700 !important; }
    .pulse-dot { animation: pulse-opacity 1.5s infinite; }
    @keyframes pulse-opacity { 0%, 100% { opacity: 1; } 50% { opacity: 0.3; } }
    .visite-row:hover { background-color: #f8f9fa !important; }
    .timer-display { font-variant-numeric: tabular-nums; }

    /* CHARTE FCPB : Vert et Blanc */
    .btn-fcpb {
        background-color: #28a745 !important; /* Vert FCPB */
        border-color: #28a745 !important;
        color: #ffffff !important;
        transition: all 0.3s ease;
    }

    /* Correction Couleur au Survol : Reste Vert */
    .btn-fcpb:hover {
        background-color: #218838 !important; /* Vert légèrement plus foncé */
        border-color: #1e7e34 !important;
        color: #ffffff !important;
        opacity: 1 !important;
        box-shadow: 0 4px 12px rgba(40, 167, 69, 0.4) !important;
    }

    /* État quand le bouton est bloqué par les horaires */
    #btnNouvelleVisite[href="#"] { 
        cursor: not-allowed !important; 
    }
    
    #btnNouvelleVisite[href="#"]:hover {
        background-color: #28a745 !important;
        opacity: 0.7 !important; 
        color: #ffffff !important;
    }
</style>

<script>
/**
 * Fonction de vérification d'accès interactive basée sur les horaires
 */
function verifierAcces(event, pause, ferme, weekend) {
    if (pause || ferme || weekend) {
        event.preventDefault();
        
        let message = "";
        if (pause) message = "Le système est en pause déjeuner (12h30 - 13h30).";
        else if (ferme) message = "L'établissement est fermé (Fermeture à 16h00, réouverture à 08h00).";
        else if (weekend) message = "Le service est fermé durant le week-end.";

        alert("⚠️ ACCÈS RESTREINT\n\n" + message + "\n\nL'enregistrement de nouvelles visites est actuellement suspendu.");
        return false;
    }
    return true;
}

/**
 * Filtre instantané des lignes du tableau
 */
function filterVisites() {
    let input = document.getElementById("searchInput").value.toLowerCase();
    let rows = document.querySelectorAll(".visite-row");
    rows.forEach(row => {
        row.style.display = row.innerText.toLowerCase().includes(input) ? "" : "none";
    });
}

/**
 * Mise à jour en temps réel des compteurs de durée
 */
function updateTimers() {
    document.querySelectorAll('.live-counter').forEach(counter => {
        let startTime = counter.dataset.start;
        if (!startTime) return;

        let start = new Date(startTime.replace(/-/g, "/")).getTime();
        let now = new Date().getTime();
        let diff = Math.floor((now - start) / 1000);

        if (diff < 0) diff = 0;

        let h = Math.floor(diff / 3600);
        let m = Math.floor((diff % 3600) / 60);
        let s = diff % 60;

        let display = (h > 0 ? h + "h " : "") + (m > 0 ? m + "m " : "") + s + "s";
        let displayElement = counter.querySelector('.timer-display');
        if (displayElement) displayElement.innerText = display;
    });
}

setInterval(updateTimers, 1000);
document.addEventListener('DOMContentLoaded', updateTimers);
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.principal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\app pro FCPB capchat+authen\FCPB-Gestion-Visiteurs\resources\views/visites/index.blade.php ENDPATH**/ ?>