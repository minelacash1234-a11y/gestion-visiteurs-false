<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>FCPB - @yield('title', 'Système de Gestion')</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    {{-- FontAwesome indispensable pour les icônes de tes boutons de décision --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@sweetalert2/theme-bootstrap-4/bootstrap-4.css">
    
    <style>
        :root { 
            --sidebar-width: 260px; 
            --fcpb-green: #2d8a42; 
            --fcpb-green-dark: #1e5e2d; 
            --fcpb-light: #f4f7fe; 
        }
        
        body { 
            margin: 0; padding: 0; min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: var(--fcpb-light);
            background-image: linear-gradient(rgba(255, 255, 255, 0.8), rgba(255, 255, 255, 0.8)), url('{{ asset("img/batiment_fcpb.jpg") }}');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
        }

        /* Sidebar */
        .sidebar { 
            width: var(--sidebar-width); height: 100vh; position: fixed; 
            left: 0; top: 0; background: var(--fcpb-green); color: white; 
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
        .nav-link:hover, .nav-link.active { background: rgba(255,255,255,0.2) !important; color: white !important; }
        .nav-link.active { box-shadow: 0 4px 10px rgba(0,0,0,0.1); font-weight: 600; background: rgba(0,0,0,0.15) !important; }

        .sidebar-label {
            padding: 1.2rem 1.5rem 0.4rem; font-size: 0.7rem;
            text-transform: uppercase; letter-spacing: 1.2px;
            font-weight: 800; color: rgba(255,255,255,0.6);
        }

        /* Content Area */
        .main-content { 
            margin-left: var(--sidebar-width); padding: 2rem; 
            transition: margin 0.3s ease; min-height: 100vh;
        }
        
        .top-header { 
            display: flex; justify-content: space-between; align-items: center; 
            margin-bottom: 2rem; background: rgba(255, 255, 255, 0.95); 
            backdrop-filter: blur(10px); padding: 0.8rem 2rem; 
            border-radius: 15px; box-shadow: 0 4px 20px rgba(0,0,0,0.08); 
            border: 1px solid rgba(255,255,255,0.3);
        }

        .logout-section { margin-top: auto; border-top: 1px solid rgba(255,255,255,0.1); padding: 1rem 0; }
        .avatar-circle { background-color: var(--fcpb-green-dark); color: white; width: 38px; height: 38px; display: flex; align-items: center; justify-content: center; border-radius: 50%; font-weight: bold; border: 2px solid white; }

        @media (max-width: 992px) { 
            .sidebar { transform: translateX(-100%); } 
            .main-content { margin-left: 0; padding: 1rem; } 
            .sidebar.show { transform: translateX(0); } 
        }
    </style>
    @stack('styles')
</head>
<body>

@auth
    {{-- Sidebar et Header pour utilisateurs connectés --}}
    <nav class="sidebar shadow" id="sidebar">
        <div class="sidebar-header">
            <img src="{{ asset('img/logo-fcpb.png') }}" alt="Logo FCPB" class="bg-white rounded-circle p-1 mb-2 shadow-sm" width="60">
            <h5 class="fw-bold mb-0 text-white">FCPB</h5>
            <small class="opacity-75">Gestion Visiteurs</small>
        </div>

        <div class="nav flex-column mt-2 flex-grow-1">
            <div class="sidebar-label">1. Principal</div>
            <a href="{{ route('tableau_de_bord.index') }}" class="nav-link {{ request()->routeIs('tableau_de_bord.*') ? 'active' : '' }}">
                <i class="bi bi-grid-1x2"></i> <span>Tableau de Bord</span>
            </a>
            <a href="{{ route('visiteurs.index') }}" class="nav-link {{ request()->routeIs('visiteurs.*') ? 'active' : '' }}">
                <i class="bi bi-people"></i> <span>Visiteurs</span>
            </a>
            <a href="{{ route('visites.index') }}" class="nav-link {{ request()->routeIs('visites.*') ? 'active' : '' }}">
                <i class="bi bi-card-checklist"></i> <span>Visites</span>
            </a>
            <a href="{{ route('rendez_vous.index') }}" class="nav-link {{ request()->routeIs('rendez_vous.*') ? 'active' : '' }}">
                <i class="bi bi-calendar-event"></i> <span>Rendez-vous</span>
            </a>

            <div class="sidebar-label">2. Personnel & Lieux</div>
            <a href="{{ route('agents.index') }}" class="nav-link {{ request()->routeIs('agents.*') ? 'active' : '' }}">
                <i class="bi bi-person-badge"></i> <span>Personnel (Agents)</span>
            </a>
            {{-- CORRECTION ICI : locaux.index remplacé par salles.index --}}
            <a href="{{ route('salles.index') }}" class="nav-link {{ request()->routeIs('salles.*') ? 'active' : '' }}">
                <i class="bi bi-building"></i> <span>Salles & Bureaux</span>
            </a>
            <a href="{{ route('badges.index') }}" class="nav-link {{ request()->routeIs('badges.*') ? 'active' : '' }}">
                <i class="bi bi-person-vcard"></i> <span>Stock Badges</span>
            </a>

            <div class="sidebar-label">3. Sûreté & Analyses</div>
            <a href="{{ route('rapports.index') }}" class="nav-link {{ request()->routeIs('rapports.*') ? 'active' : '' }}">
                <i class="bi bi-file-earmark-bar-graph"></i> <span>Rapports</span>
            </a>
            <a href="{{ route('alertes.index') }}" class="nav-link {{ request()->routeIs('alertes.*') ? 'active' : '' }}">
                <i class="bi bi-exclamation-triangle"></i> <span>Alertes</span>
            </a>

            @if(auth()->user()->role === 'admin')
                <div class="sidebar-label">4. Administration</div>
                <a href="{{ route('utilisateurs.index') }}" class="nav-link {{ request()->routeIs('utilisateurs.*') ? 'active' : '' }}">
                    <i class="bi bi-person-gear"></i> <span>Utilisateurs</span>
                </a>
            @endif
        </div>

        <div class="logout-section mt-auto">
            <form action="{{ route('logout') }}" id="logout-form" method="POST">
                @csrf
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
                <h5 class="fw-bold mb-0">@yield('title')</h5>
            </div>
            
            <div class="d-flex align-items-center bg-white p-1 rounded-pill px-3 shadow-sm border">
                <div class="avatar-circle me-2">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>
                <div class="d-flex flex-column">
                    <span class="fw-semibold small leading-none">{{ auth()->user()->name }}</span>
                    <small class="text-muted" style="font-size: 0.65rem;">{{ strtoupper(auth()->user()->role) }}</small>
                </div>
            </div>
        </header>

        <main>
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show shadow-sm border-0 mb-4" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            {{-- Support des deux noms de section pour éviter les pages blanches --}}
            @yield('contenu')
            @yield('content')
        </main>
    </div>
@endauth

@guest
    {{-- Vue pour les agents externes (Lien Email) --}}
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-8 text-center mb-4">
                <img src="{{ asset('img/logo-fcpb.png') }}" width="80" class="mb-3">
                <h4 class="fw-bold">FCPB - Système Sécurisé</h4>
            </div>
            
            <div class="col-md-10">
                @yield('content')
                @yield('contenu') 
            </div>
        </div>
    </div>
@endguest

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
{{-- Chargement de Bootstrap JS impératif pour les onglets --}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
    $(document).ready(function() {
        // Toggle Sidebar Mobile
        $('#btnToggleSidebar').on('click', function() {
            $('#sidebar').toggleClass('show');
        });

        // Fermer la sidebar si on clique en dehors
        $(document).on('click', function(e) {
            if ($(window).width() <= 992) {
                if (!$(e.target).closest('#sidebar, #btnToggleSidebar').length) {
                    $('#sidebar').removeClass('show');
                }
            }
        });

        // Initialisation Select2
        $('.select2').select2({
            theme: 'bootstrap-5',
            width: '100%'
        });
    });
</script>

@stack('scripts')
</body>
</html>