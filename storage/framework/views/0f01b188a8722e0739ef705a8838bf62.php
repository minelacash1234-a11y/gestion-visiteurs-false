<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    
    <title><?php echo e($appSettings['app_name'] ?? 'FCPB'); ?> - <?php echo $__env->yieldContent('title', 'Système de Gestion'); ?></title>

    <link rel="stylesheet" href="<?php echo e(asset('css/bootstrap.min.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('css/select2.min.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('css/select2-bootstrap-5-theme.min.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('css/theme.min.css')); ?>">
    <link rel="stylesheet" href="<?php echo e(asset('css/bootstrap-icons.css')); ?>">
    
    <link rel="stylesheet" href="<?php echo e(asset('css/custom_fcpb.css')); ?>">
    
    <style>
        :root { 
            --sidebar-width: 260px; 
            /* Couleurs FCPB strictes */
            --fcpb-green: <?php echo e($appSettings['primary_color'] ?? '#008751'); ?>; 
            --fcpb-green-dark: <?php echo e($appSettings['secondary_color'] ?? '#006837'); ?>; 
            --fcpb-light: #f4f7fe; 
            --fcpb-white: #ffffff;
            --fcpb-warning: #ffc107;
            --fcpb-shadow: rgba(0, 135, 81, 0.25);
        }
        
        body { 
            margin: 0; padding: 0; min-height: 100vh;
            font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            background-color: var(--fcpb-light);
            background-image: linear-gradient(rgba(255, 255, 255, 0.94), rgba(255, 255, 255, 0.94)), url('<?php echo e(asset("img/batiment_fcpb.jpg")); ?>');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
        }

        /* --- SUPPRESSION TOTALE DU BLEU (SELECT2 & BOOTSTRAP) --- */

        /* 1. Select2 : Bordures et Focus */
        .select2-container--bootstrap-5.select2-container--focus .select2-selection,
        .select2-container--bootstrap-5.select2-container--open .select2-selection {
            border-color: var(--fcpb-green) !important;
            box-shadow: 0 0 0 0.25rem var(--fcpb-shadow) !important;
        }

        /* 2. Select2 : Éléments survolés dans la liste (Correction spécifique pour le bleu) */
        .select2-container--bootstrap-5 .select2-dropdown .select2-results__options .select2-results__option--highlighted,
        .select2-container--bootstrap-5 .select2-results__option--highlighted.select2-results__option--selectable {
            background-color: var(--fcpb-green) !important;
            color: white !important;
        }

        /* Correction pour l'élément sélectionné qui reste bleu parfois */
        .select2-container--bootstrap-5 .select2-results__option[aria-selected=true] {
            background-color: var(--fcpb-shadow) !important;
            color: var(--fcpb-green-dark) !important;
        }

        /* 3. Select2 : Champ de recherche interne */
        .select2-container--bootstrap-5 .select2-search__field:focus {
            border-color: var(--fcpb-green) !important;
            box-shadow: 0 0 0 0.25rem var(--fcpb-shadow) !important;
            outline: none !important;
        }

        /* 4. Boutons Primaires & Success (Surcharge Bootstrap) */
        .btn-primary, .btn-success {
            background-color: var(--fcpb-green) !important;
            border-color: var(--fcpb-green) !important;
            color: white !important;
        }
        .btn-primary:hover, .btn-primary:active, .btn-primary:focus,
        .btn-success:hover, .btn-success:active, .btn-success:focus {
            background-color: var(--fcpb-green-dark) !important;
            border-color: var(--fcpb-green-dark) !important;
            box-shadow: 0 0 0 0.25rem var(--fcpb-shadow) !important;
        }

        /* 5. Inputs standards (Focus hors Select2) */
        .form-control:focus, .form-select:focus {
            border-color: var(--fcpb-green) !important;
            box-shadow: 0 0 0 0.25rem var(--fcpb-shadow) !important;
        }

        /* --- STRUCTURE & NAVIGATION --- */
        .select2-container { z-index: 2051 !important; }

        .sidebar { 
            width: var(--sidebar-width); height: 100vh; position: fixed; 
            left: 0; top: 0; background: var(--fcpb-green); color: var(--fcpb-white); 
            transition: transform 0.3s ease; z-index: 1050; 
            border-right: 1px solid rgba(255,255,255,0.1);
            overflow-y: auto; display: flex; flex-direction: column;
        }
        
        .sidebar-header { padding: 1.5rem; text-align: center; border-bottom: 1px solid rgba(255,255,255,0.1); }
        
        .nav-link { 
            color: rgba(255,255,255,0.9) !important; padding: 0.7rem 1.5rem; 
            display: flex; align-items: center; border-radius: 10px; 
            margin: 0.1rem 1rem; transition: all 0.2s; border: none; text-decoration: none;
        }
        
        .nav-link i { font-size: 1.1rem; margin-right: 12px; }
        .nav-link:hover, .nav-link.active { background: var(--fcpb-white) !important; color: var(--fcpb-green) !important; }
        .nav-link.active { box-shadow: 0 4px 10px rgba(0,0,0,0.1); font-weight: 600; }

        .sidebar-label {
            padding: 1.2rem 1.5rem 0.4rem; font-size: 0.7rem;
            text-transform: uppercase; letter-spacing: 1.2px;
            font-weight: 800; color: rgba(255,255,255,0.6);
        }

        .main-content { 
            margin-left: var(--sidebar-width); padding: 2rem; 
            transition: margin 0.3s ease; min-height: 100vh;
            display: flex; flex-direction: column;
        }
        
        .top-header { 
            display: flex; justify-content: space-between; align-items: center; 
            margin-bottom: 2rem; background: rgba(255, 255, 255, 0.95); 
            backdrop-filter: blur(10px); padding: 0.8rem 2rem; 
            border-radius: 15px; box-shadow: 0 4px 20px rgba(0,0,0,0.08); 
            border: 1px solid rgba(255,255,255,0.3);
        }

        .avatar-circle { 
            background-color: var(--fcpb-green); color: white; 
            width: 38px; height: 38px; display: flex; align-items: center; 
            justify-content: center; border-radius: 50%; font-weight: bold; 
            border: 2px solid var(--fcpb-green-dark); overflow: hidden; 
        }

        .text-success { color: var(--fcpb-green) !important; }

        .alert-hors-service {
            background: #fff3cd; color: #856404; border: 1px solid #ffeeba;
            border-radius: 12px; padding: 15px 20px; margin-bottom: 25px;
            display: flex; align-items: center; font-weight: 600;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        }

        .footer-dynamic {
            margin-top: auto; padding: 2rem 0; text-align: center;
            font-size: 0.85rem; color: #6c757d;
        }

        @media (max-width: 992px) { 
            .sidebar { transform: translateX(-100%); } 
            .main-content { margin-left: 0; padding: 1rem; } 
            .sidebar.show { transform: translateX(0); } 
        }
    </style>
    <?php echo $__env->yieldPushContent('styles'); ?>
</head>
<body>

<?php if(auth()->guard()->check()): ?>
    <nav class="sidebar shadow" id="sidebar">
        <div class="sidebar-header">
            <?php 
                $logoPath = isset($appSettings['logo']) ? asset('storage/' . $appSettings['logo']) : asset('img/logo-fcpb.png');
            ?>
            <img src="<?php echo e($logoPath); ?>" onerror="this.src='<?php echo e(asset('img/logo-fcpb.png')); ?>'" alt="Logo" class="bg-white rounded-circle p-1 mb-2 shadow-sm" width="60" height="60" style="object-fit: contain;">
            
            <h5 class="fw-bold mb-0 text-white"><?php echo e($appSettings['app_name'] ?? 'FCPB'); ?></h5>
            <small class="opacity-75 text-white small"><?php echo e($appSettings['app_slogan'] ?? 'Coopérative au service de ses membres'); ?></small>
        </div>

        <div class="nav flex-column mt-2 flex-grow-1">
            <div class="sidebar-label">1. Principal</div>
            <a href="<?php echo e(route('tableau_de_bord.index')); ?>" class="nav-link <?php echo e(request()->routeIs('tableau_de_bord.*') ? 'active' : ''); ?>">
                <i class="bi bi-grid-1x2"></i> <span>Tableau de Bord</span>
            </a>
            
            <a href="<?php echo e(route('visites.scan-mode')); ?>" class="nav-link <?php echo e(request()->routeIs('visites.scan-mode') ? 'active' : ''); ?>" style="background: rgba(255,255,255,0.1); border: 1px dashed rgba(255,255,255,0.3);">
                <i class="bi bi-qr-code-scan text-warning"></i> <span class="text-warning fw-bold">SCANNER SORTIE</span>
            </a>

            <a href="<?php echo e(route('visiteurs.index')); ?>" class="nav-link <?php echo e(request()->routeIs('visiteurs.*') ? 'active' : ''); ?>">
                <i class="bi bi-people"></i> <span>Visiteurs</span>
            </a>
            <a href="<?php echo e(route('visites.index')); ?>" class="nav-link <?php echo e(request()->routeIs('visites.*') && !request()->routeIs('visites.scan-mode') ? 'active' : ''); ?>">
                <i class="bi bi-card-checklist"></i> <span>Visites</span>
            </a>
            <a href="<?php echo e(route('rendez_vous.index')); ?>" class="nav-link <?php echo e(request()->routeIs('rendez_vous.*') ? 'active' : ''); ?>">
                <i class="bi bi-calendar-event"></i> <span>Rendez-vous</span>
            </a>

            <div class="sidebar-label">2. Personnel & Lieux</div>
            <a href="<?php echo e(route('agents.index')); ?>" class="nav-link <?php echo e(request()->routeIs('agents.*') ? 'active' : ''); ?>">
                <i class="bi bi-person-badge"></i> <span>Personnel (Agents)</span>
            </a>
            <a href="<?php echo e(route('salles.index')); ?>" class="nav-link <?php echo e(request()->routeIs('salles.*') ? 'active' : ''); ?>">
                <i class="bi bi-building"></i> <span>Salles & Bureaux</span>
            </a>
            <a href="<?php echo e(route('badges.index')); ?>" class="nav-link <?php echo e(request()->routeIs('badges.*') ? 'active' : ''); ?>">
                <i class="bi bi-vignette"></i> <span>Stock Badges</span>
            </a>

            <div class="sidebar-label">3. Sûreté & Analyses</div>
            <a href="<?php echo e(route('rapports.index')); ?>" class="nav-link <?php echo e(request()->routeIs('rapports.*') ? 'active' : ''); ?>">
                <i class="bi bi-file-earmark-bar-graph"></i> <span>Rapports</span>
            </a>
            <a href="<?php echo e(route('evaluations.index')); ?>" class="nav-link <?php echo e(request()->routeIs('evaluations.*') ? 'active' : ''); ?>">
                <i class="bi bi-star-fill text-warning"></i> <span>Avis & Satisfaction</span>
            </a>
            <a href="<?php echo e(route('alertes.index')); ?>" class="nav-link <?php echo e(request()->routeIs('alertes.*') ? 'active' : ''); ?>">
                <i class="bi bi-exclamation-octagon"></i> 
                <span>Alertes</span>
                <?php if(($alertes_count ?? 0) > 0): ?>
                    <span class="badge rounded-pill bg-danger ms-auto"><?php echo e($alertes_count); ?></span>
                <?php endif; ?>
            </a>

            <?php if(auth()->user()->role === 'admin'): ?>
                <div class="sidebar-label">4. Administration</div>
                <a href="<?php echo e(route('admin.utilisateurs.index')); ?>" class="nav-link <?php echo e(request()->routeIs('admin.utilisateurs.*') ? 'active' : ''); ?>">
                    <i class="bi bi-person-gear"></i> <span>Utilisateurs</span>
                </a>
                <a href="<?php echo e(route('admin.audit.index')); ?>" class="nav-link <?php echo e(request()->routeIs('admin.audit.*') ? 'active' : ''); ?>">
                    <i class="bi bi-shield-check"></i> <span>Audit & Logs</span>
                </a>
                <a href="<?php echo e(route('admin.parametres.index')); ?>" class="nav-link <?php echo e(request()->routeIs('admin.parametres.*') ? 'active' : ''); ?>">
                    <i class="bi bi-gear-wide-connected"></i> <span>Paramètres</span>
                </a>

                <div class="sidebar-label">5. Organisation</div>
                <a href="<?php echo e(route('entites.index')); ?>" class="nav-link <?php echo e(request()->routeIs('entites.*') ? 'active' : ''); ?>">
                    <i class="bi bi-diagram-3"></i> <span>Entités</span>
                </a>
                <a href="<?php echo e(route('directions.index')); ?>" class="nav-link <?php echo e(request()->routeIs('directions.*') ? 'active' : ''); ?>">
                    <i class="bi bi-signpost-split"></i> <span>Directions</span>
                </a>
                <a href="<?php echo e(route('services.index')); ?>" class="nav-link <?php echo e(request()->routeIs('services.*') ? 'active' : ''); ?>">
                    <i class="bi bi-briefcase"></i> <span>Services</span>
                </a>
            <?php endif; ?>
        </div>

        <div class="logout-section mt-auto border-top border-white-50 p-2">
            <form action="<?php echo e(route('logout')); ?>" id="logout-form" method="POST">
                <?php echo csrf_field(); ?>
                <button type="submit" class="nav-link border-0 bg-transparent w-100 text-start text-white">
                    <i class="bi bi-box-arrow-left"></i> <span>Déconnexion</span>
                </button>
            </form>
        </div>
    </nav>

    <div class="main-content">
        <header class="top-header">
            <div class="d-flex align-items-center">
                <button class="btn btn-light d-lg-none me-3" id="btnToggleSidebar">
                    <i class="bi bi-list fs-4"></i>
                </button>
                <h5 class="fw-bold mb-0 text-success"><?php echo $__env->yieldContent('title'); ?></h5>
            </div>
            
            <div class="d-flex align-items-center">
                <div class="me-4 d-none d-md-block text-end">
                    <div class="fw-bold small text-dark"><?php echo e(now('Africa/Ouagadougou')->translatedFormat('d F Y')); ?></div>
                    <div class="text-muted small" id="liveClock"><?php echo e(now('Africa/Ouagadougou')->format('H:i:s')); ?></div>
                </div>

                <div class="d-flex align-items-center bg-white p-1 rounded-pill px-3 shadow-sm border border-success">
                    <div class="avatar-circle me-2">
                        <?php if(auth()->user()->photo): ?>
                            <img src="<?php echo e(asset('storage/' . auth()->user()->photo)); ?>" alt="Profil" width="100%" height="100%" style="object-fit: cover;">
                        <?php else: ?>
                            <span class="text-white"><?php echo e(strtoupper(substr(auth()->user()->name, 0, 1))); ?></span>
                        <?php endif; ?>
                    </div>
                    <div class="d-flex flex-column">
                        <span class="fw-semibold small"><?php echo e(auth()->user()->name); ?></span>
                        <small class="text-success fw-bold" style="font-size: 0.65rem;"><?php echo e(strtoupper(auth()->user()->role)); ?></small>
                    </div>
                </div>
            </div>
        </header>

        <?php
            $tz = 'Africa/Ouagadougou';
            $now = now($tz);
            $openTime = $appSettings['start_hour'] ?? '08:00';
            $closeTime = $appSettings['end_hour'] ?? '16:00';
            $pauseStart = $appSettings['pause_start'] ?? '12:30';
            $pauseEnd = $appSettings['pause_end'] ?? '13:30';
            $blockWeekend = $appSettings['block_weekend'] ?? '1';

            $toMin = function($timeStr) {
                $parts = explode(':', $timeStr);
                return (intval($parts[0]) * 60) + intval($parts[1] ?? 0);
            };

            $nowMinutes = ($now->hour * 60) + $now->minute;
            $minOpen = $toMin($openTime);
            $minClose = $toMin($closeTime);
            $minPs = $toMin($pauseStart);
            $minPe = $toMin($pauseEnd);
            $jourSemaine = $now->dayOfWeek; 

            $isFermeture = ($nowMinutes < $minOpen || $nowMinutes >= $minClose);
            $isPause = ($nowMinutes >= $minPs && $nowMinutes < $minPe);
            $isWeekend = ($blockWeekend == '1' && ($jourSemaine == 0 || $jourSemaine == 6));
        ?>

        <?php if($isPause || $isFermeture || $isWeekend): ?>
            <div class="alert-hors-service">
                <i class="bi bi-clock-history me-3 fs-4 text-warning"></i>
                <div>
                    <strong>Accès Restreint :</strong> 
                    <?php if($isWeekend): ?> Fermé aujourd'hui (Week-end).
                    <?php elseif($isPause): ?> Pause déjeuner (<?php echo e($pauseStart); ?> - <?php echo e($pauseEnd); ?>).
                    <?php else: ?> Bureau fermé (Ouvert de <?php echo e($openTime); ?> à <?php echo e($closeTime); ?>).
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>

        <?php if(session('success')): ?>
            <div id="auto-close-alert" class="alert alert-success alert-dismissible fade show rounded-4 shadow-sm border-0 mb-4 bg-success text-white" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i> <?php echo e(session('success')); ?>

                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <main class="flex-grow-1">
            <?php echo $__env->yieldContent('contenu'); ?>
            <?php echo $__env->yieldContent('content'); ?>
        </main>

        <footer class="footer-dynamic">
            <div class="container-fluid">
                <span><?php echo e($appSettings['footer_text'] ?? '© ' . date('Y') . ' FCPB - Tous droits réservés'); ?></span>
            </div>
        </footer>
    </div>
<?php endif; ?>

<?php if(auth()->guard()->guest()): ?>
    <div class="container py-5">
        <?php echo $__env->yieldContent('contenu'); ?>
        <?php echo $__env->yieldContent('content'); ?>
    </div>
<?php endif; ?>

<script src="<?php echo e(asset('js/jquery-3.7.1.min.js')); ?>"></script>
<script src="<?php echo e(asset('js/bootstrap.bundle.min.js')); ?>"></script>
<script src="<?php echo e(asset('js/sweetalert2@11.js')); ?>"></script>
<script src="<?php echo e(asset('js/select2.min.js')); ?>"></script>

<script>
    $(document).ready(function() {
        setInterval(function() {
            const now = new Date();
            $('#liveClock').text(now.toLocaleTimeString('fr-FR', { hour12: false }));
        }, 1000);

        $('#btnToggleSidebar').on('click', function() {
            $('#sidebar').toggleClass('show');
        });

        setTimeout(function() {
            $("#auto-close-alert").fadeOut('slow');
        }, 5000);

        function initSelect2() {
            $('.select2, .select2-search, #agentSearch').each(function() {
                const modalParent = $(this).closest('.modal');
                $(this).select2({
                    theme: 'bootstrap-5',
                    width: '100%',
                    placeholder: $(this).attr('placeholder') || "-- Sélectionner --",
                    allowClear: true,
                    dropdownParent: modalParent.length ? modalParent : $(document.body)
                });
            });
        }

        initSelect2();

        $(document).on('shown.bs.modal', function () {
            initSelect2();
        });

        $(document).on('select2:open', () => {
            const searchField = document.querySelector('.select2-search__field');
            if(searchField) searchField.focus();
        });
    });
</script>

<?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html><?php /**PATH D:\app pro FCPB capchat+authen\FCPB-Gestion-Visiteurs\resources\views/layouts/principal.blade.php ENDPATH**/ ?>