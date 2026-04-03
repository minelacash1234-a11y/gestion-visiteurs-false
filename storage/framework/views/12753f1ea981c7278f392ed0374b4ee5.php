<?php $__env->startSection('title', 'Gestion des Salles'); ?>

<?php $__env->startSection('contenu'); ?>
<div class="container-fluid py-4">

    
    <div id="notification-area">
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
            <div class="card border-0 shadow-sm text-white h-100" style="background: linear-gradient(135deg, #084298, #0d6efd); border-radius: 15px;">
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
            <div class="card border-0 shadow-sm text-white h-100" style="background: linear-gradient(135deg, #0a7e3d, #086331); border-radius: 15px;">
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
            <div class="card border-0 shadow-sm text-white h-100" style="background: linear-gradient(135deg, #dc3545, #b02a37); border-radius: 15px;">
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
            <div class="card border-0 shadow-sm text-white h-100" style="background: linear-gradient(135deg, #4b5563, #1f2937); border-radius: 15px;">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <h6 class="small text-uppercase opacity-75 mb-1">Maintenance</h6>
                        <h2 class="fw-bold mb-0"><?php echo e($stats['maintenance'] ?? 0); ?></h2>
                    </div>
                    <i class="bi bi-shield-lock fs-2 opacity-50"></i>
                </div>
            </div>
        </div>
    </div>

    
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-header bg-white py-3 border-0">
            <div class="row align-items-center g-3">
                <div class="col-md-4">
                    <h5 class="fw-bold m-0 text-dark">Planning & Disponibilité</h5>
                </div>
                <div class="col-md-4">
                    <form action="<?php echo e(route('salles.index')); ?>" method="GET" class="input-group input-group-sm border rounded-pill px-2 bg-light">
                        <span class="input-group-text bg-transparent border-0"><i class="bi bi-search text-muted"></i></span>
                        <input type="text" name="search" class="form-control bg-transparent border-0 shadow-none text-dark" 
                               placeholder="Rechercher une salle..." value="<?php echo e(request('search')); ?>">
                    </form>
                </div>
                <div class="col-md-4 text-md-end text-center">
                    <a href="<?php echo e(route('reservations.index')); ?>" class="btn btn-outline-fcpb btn-sm rounded-pill px-3 shadow-sm me-2 fw-bold">
                        <i class="bi bi-calendar-event me-1"></i> Réservations
                    </a>
                    <button class="btn btn-fcpb btn-sm rounded-pill px-3 shadow-sm fw-bold" data-bs-toggle="modal" data-bs-target="#modalAddSalle">
                        <i class="bi bi-plus-lg me-1"></i> Nouvelle Salle
                    </button>
                </div>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr class="small text-uppercase text-muted">
                        <th class="ps-4 text-center">N°</th> 
                        <th>Salle / Type</th>
                        <th>Localisation</th>
                        <th class="text-center">VISITEURS</th>
                        <th class="text-center">PROCHAIN RDV</th>
                        <th class="text-center">STATUT ACTUEL</th>
                        <th class="text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody class="text-dark">
                    <?php $__empty_1 = true; $__currentLoopData = $salles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $salle): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td class="ps-4 fw-bold text-muted text-center">
                            <?php echo e($salles->total() - (($salles->currentPage() - 1) * $salles->perPage() + $loop->index)); ?>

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
                            <?php $nbVisiteurs = $salle->visites->whereNull('heure_sortie')->count(); ?>
                            <span class="badge <?php echo e($nbVisiteurs >= $salle->capacite_max ? 'bg-danger' : 'bg-light text-muted'); ?> rounded-pill">
                                <i class="bi bi-people-fill me-1"></i> <?php echo e($nbVisiteurs); ?> / <?php echo e($salle->capacite_max); ?>

                            </span>
                        </td>
                        <td class="text-center">
                            <?php
                                $resaAuj = $salle->reservations
                                            ->where('date_reservation', now()->toDateString())
                                            ->where('heure_fin', '>=', now()->format('H:i:s'))
                                            ->sortBy('heure_debut')
                                            ->first();
                            ?>
                            <?php if($resaAuj): ?>
                                <div class="d-flex flex-column align-items-center">
                                    <span class="badge bg-primary text-white rounded-pill px-3 shadow-sm">
                                        <i class="bi bi-clock-history me-1"></i> <?php echo e(\Carbon\Carbon::parse($resaAuj->heure_debut)->format('H:i')); ?>

                                    </span>
                                    <small class="text-dark fw-bold mt-1" style="font-size: 0.75rem;"><?php echo e(Str::limit($resaAuj->titre, 15)); ?></small>
                                </div>
                            <?php else: ?>
                                <span class="text-muted small opacity-50 fst-italic">Aucun RDV</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-center">
                            <?php
                                $statusRaw = trim($salle->statut);
                                $statusKey = Str::ucfirst($statusRaw);
                                $heureActuelle = now()->format('H:i:s');
                                $enCours = $salle->reservations
                                            ->where('date_reservation', now()->toDateString())
                                            ->where('heure_debut', '<=', $heureActuelle)
                                            ->where('heure_fin', '>=', $heureActuelle)
                                            ->isNotEmpty();
                                
                                if($nbVisiteurs >= $salle->capacite_max && !in_array($statusKey, ['Maintenance', 'Sécurité'])) {
                                    $statusConfig = ['bg' => 'bg-danger animate-pulse', 'icon' => 'bi-dash-circle-fill', 'label' => 'OCCUPÉE (Pleine)', 'title' => 'Capacité maximale atteinte'];
                                } elseif($enCours && $statusKey == 'Libre') {
                                    $statusConfig = ['bg' => 'bg-warning text-dark', 'icon' => 'bi-calendar2-event', 'label' => 'RÉSERVÉE', 'title' => 'Réservation en cours'];
                                } else {
                                    $config = [
                                        'Libre'       => ['bg' => 'bg-fcpb', 'icon' => 'bi-check-circle-fill', 'label' => 'LIBRE', 'title' => 'Salle disponible'],
                                        'Occupée'     => ['bg' => 'bg-danger', 'icon' => 'bi-dash-circle-fill', 'label' => 'OCCUPÉE', 'title' => 'Occupée manuellement'],
                                        'Partielle'   => ['bg' => 'bg-info text-white', 'icon' => 'bi-pie-chart-fill', 'label' => 'PARTIELLE', 'title' => 'Occupation partielle'],
                                        'Maintenance' => ['bg' => 'bg-warning text-dark', 'icon' => 'bi-tools', 'label' => 'MAINTENANCE', 'title' => $salle->commentaire_technique ?? 'En entretien'],
                                        'Sécurité'    => ['bg' => 'bg-dark', 'icon' => 'bi-shield-lock-fill', 'label' => 'SÉCURITÉ', 'title' => $salle->commentaire_technique ?? 'Accès restreint'],
                                    ];
                                    $statusConfig = $config[$statusKey] ?? [
                                        'bg' => 'bg-secondary', 
                                        'icon' => 'bi-question-circle', 
                                        'label' => 'INCONNU', 
                                        'title' => 'Statut : ' . $statusRaw
                                    ];
                                }
                            ?>

                            <span class="badge <?php echo e($statusConfig['bg']); ?> w-100 py-2 rounded-pill shadow-sm"
                                  data-bs-toggle="tooltip" title="<?php echo e($statusConfig['title']); ?>" style="cursor: help;">
                                <i class="bi <?php echo e($statusConfig['icon']); ?> me-1"></i> <?php echo e($statusConfig['label']); ?>

                            </span>
                        </td>
                        <td class="text-end pe-4">
                            <div class="btn-group gap-2">
                                <button class="btn btn-outline-fcpb-alt btn-sm rounded-circle shadow-sm" title="Modifier" data-bs-toggle="modal" data-bs-target="#modalEditSalle<?php echo e($salle->id); ?>">
                                    <i class="bi bi-pencil-square"></i>
                                </button>
                                <a href="<?php echo e(route('salles.show', $salle->id)); ?>" class="btn btn-outline-fcpb btn-sm rounded-circle shadow-sm" title="Détails & Audit">
                                    <i class="bi bi-shield-check"></i>
                                </a>
                                <form action="<?php echo e(route('salles.destroy', $salle->id)); ?>" method="POST" class="d-inline">
                                    <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                    <button type="submit" class="btn btn-outline-danger btn-sm rounded-circle shadow-sm" onclick="return confirm('Supprimer définitivement cette salle ?')">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>

                    
                    <div class="modal fade" id="modalEditSalle<?php echo e($salle->id); ?>" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered modal-lg">
                            <div class="modal-content border-0 shadow-lg" style="border-radius: 15px;">
                                <div class="modal-header bg-fcpb py-3 border-0 text-white">
                                    <h5 class="fw-bold mb-0"><i class="bi bi-pencil-fill me-2"></i>Modifier : <?php echo e($salle->nom); ?></h5>
                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                </div>
                                <form action="<?php echo e(route('salles.update', $salle->id)); ?>" method="POST">
                                    <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
                                    <div class="modal-body p-4 text-start">
                                        <div class="row g-4">
                                            <div class="col-md-7 border-end">
                                                <h6 class="fw-bold text-muted mb-3 small text-uppercase"><i class="bi bi-info-circle me-1"></i> Informations</h6>
                                                <div class="row g-3">
                                                    <div class="col-12">
                                                        <label class="form-label small fw-bold">Nom du Bureau / Salle</label>
                                                        <input type="text" name="nom" class="form-control shadow-none border-fcpb-light" value="<?php echo e($salle->nom); ?>" required>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label class="form-label small fw-bold">Type</label>
                                                        <select name="type" class="form-select shadow-none">
                                                            <option value="Réunion" <?php echo e($salle->type == 'Réunion' ? 'selected' : ''); ?>>Réunion</option>
                                                            <option value="Conférence" <?php echo e($salle->type == 'Conférence' ? 'selected' : ''); ?>>Conférence</option>
                                                            <option value="Bureau" <?php echo e($salle->type == 'Bureau' ? 'selected' : ''); ?>>Bureau</option>
                                                            <option value="Sécurité" <?php echo e($salle->type == 'Sécurité' ? 'selected' : ''); ?>>Sécurité</option>
                                                        </select>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label class="form-label small fw-bold">Bâtiment</label>
                                                        <input type="text" name="batiment" class="form-control shadow-none" value="<?php echo e($salle->batiment); ?>" required>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label class="form-label small fw-bold">Étage</label>
                                                        <select name="etage" class="form-select shadow-none">
                                                            <?php for($i=0; $i<=5; $i++): ?> 
                                                                <option value="<?php echo e($i); ?>" <?php echo e($salle->etage == $i ? 'selected' : ''); ?>><?php echo e($i == 0 ? 'RDC' : $i.'e étage'); ?></option> 
                                                            <?php endfor; ?>
                                                        </select>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <label class="form-label small fw-bold">Cap.</label>
                                                        <input type="number" name="capacite" class="form-control shadow-none" value="<?php echo e($salle->capacite); ?>" min="1">
                                                    </div>
                                                    <div class="col-md-3">
                                                        <label class="form-label small fw-bold">Max</label>
                                                        <input type="number" name="capacite_max" class="form-control shadow-none" value="<?php echo e($salle->capacite_max); ?>" min="1">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-5">
                                                <h6 class="fw-bold text-muted mb-3 small text-uppercase"><i class="bi bi-gear-fill me-1"></i> État & Statut</h6>
                                                <div class="row g-3">
                                                    <div class="col-12">
                                                        <label class="form-label small fw-bold text-primary">STATUT MANUEL</label>
                                                        <select name="statut" class="form-select border-primary shadow-none fw-bold">
                                                            <option value="Libre" <?php echo e($salle->statut == 'Libre' ? 'selected' : ''); ?>>🟢 Libre (Auto)</option>
                                                            <option value="Occupée" <?php echo e($salle->statut == 'Occupée' ? 'selected' : ''); ?>>🔴 Occupée (Forcé)</option>
                                                            <option value="Partielle" <?php echo e($salle->statut == 'Partielle' ? 'selected' : ''); ?>>🔵 Partielle</option>
                                                            <option value="Maintenance" <?php echo e($salle->statut == 'Maintenance' ? 'selected' : ''); ?>>⚠️ Maintenance</option>
                                                            <option value="Sécurité" <?php echo e($salle->statut == 'Sécurité' ? 'selected' : ''); ?>>🔒 Sécurité</option>
                                                        </select>
                                                    </div>
                                                    <div class="col-12">
                                                        <label class="form-label small fw-bold">Note / Commentaire</label>
                                                        <textarea name="commentaire_technique" class="form-control shadow-none" rows="4"><?php echo e($salle->commentaire_technique); ?></textarea>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="modal-footer border-0 bg-light" style="border-radius: 0 0 15px 15px;">
                                        <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Annuler</button>
                                        <button type="submit" class="btn btn-fcpb rounded-pill px-4 fw-bold shadow-sm">Mettre à jour</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted fw-bold">Aucune salle ne correspond à votre recherche.</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <div class="card-footer bg-white border-0 py-3 d-flex justify-content-center">
            <?php echo e($salles->links()); ?>

        </div>
    </div>
</div>


<div class="modal fade" id="modalAddSalle" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 15px;">
            <div class="modal-header bg-fcpb py-3 border-0 text-white">
                <h5 class="fw-bold mb-0"><i class="bi bi-plus-circle-fill me-2"></i>Nouvelle Salle</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="<?php echo e(route('salles.store')); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label small fw-bold">Nom du Bureau / Salle</label>
                            <input type="text" name="nom" class="form-control shadow-none" placeholder="Ex: Bureau 101" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Type</label>
                            <select name="type" class="form-select shadow-none">
                                <option value="Réunion">Réunion</option>
                                <option value="Conférence">Conférence</option>
                                <option value="Bureau">Bureau</option>
                                <option value="Sécurité">Sécurité</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Bâtiment</label>
                            <input type="text" name="batiment" class="form-control shadow-none" placeholder="A" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Étage</label>
                            <select name="etage" class="form-select shadow-none">
                                <?php for($i=0; $i<=5; $i++): ?> 
                                    <option value="<?php echo e($i); ?>"><?php echo e($i == 0 ? 'RDC' : $i.'e étage'); ?></option> 
                                <?php endfor; ?>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-bold">Capacité</label>
                            <input type="number" name="capacite" class="form-control shadow-none" value="1" min="1" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-bold">Max</label>
                            <input type="number" name="capacite_max" class="form-control shadow-none" value="1" min="1" required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Fermer</button>
                    <button type="submit" class="btn btn-fcpb rounded-pill px-4 fw-bold shadow-sm">Enregistrer</button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    :root { --fcpb-green: #0a7e3d; --fcpb-green-dark: #086331; }
    .btn-fcpb { background-color: var(--fcpb-green) !important; color: white !important; }
    .btn-fcpb:hover { background-color: var(--fcpb-green-dark) !important; transform: translateY(-1px); }
    .btn-outline-fcpb { color: var(--fcpb-green) !important; border-color: var(--fcpb-green) !important; }
    .btn-outline-fcpb-alt { color: #f59e0b !important; border-color: #f59e0b !important; }
    .badge-fcpb-soft { background-color: rgba(10, 126, 61, 0.1); color: var(--fcpb-green); border: 1px solid var(--fcpb-green); }
    .bg-fcpb { background-color: var(--fcpb-green) !important; }
    .text-fcpb { color: var(--fcpb-green) !important; }
    .border-fcpb-light { border-color: rgba(10, 126, 61, 0.2) !important; }
    .animate-pulse { animation: pulse 2s infinite; }
    @keyframes pulse { 0% { opacity: 1; } 50% { opacity: 0.6; } 100% { opacity: 1; } }
</style>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.principal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\app pro FCPB capchat+authen\FCPB-Gestion-Visiteurs\resources\views/gestion/salles/index.blade.php ENDPATH**/ ?>