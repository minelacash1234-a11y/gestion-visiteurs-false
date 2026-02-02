<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>FCPB - @yield('title', 'Système de Gestion')</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" />
    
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
            background-image: url('{{ asset("img/batiment_fcpb.jpg") }}');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
        }

        body::before {
            content: ""; position: fixed; top: 0; left: 0; right: 0; bottom: 0;
            background: rgba(255, 255, 255, 0.3); 
            backdrop-filter: blur(6px); -webkit-backdrop-filter: blur(6px);
            z-index: -1;
        }

        .sidebar { 
            width: var(--sidebar-width); height: 100vh; position: fixed; 
            left: 0; top: 0; background: var(--fcpb-green); color: white; 
            transition: transform 0.3s ease; z-index: 1050; 
            border-right: 1px solid rgba(255,255,255,0.1);
            overflow-y: auto;
        }
        
        .sidebar-header { padding: 1.5rem; text-align: center; border-bottom: 1px solid rgba(255,255,255,0.1); }
        
        .nav-link { 
            color: rgba(255,255,255,0.9) !important; padding: 0.7rem 1.5rem; 
            display: flex; align-items: center; border-radius: 10px; 
            margin: 0.1rem 1rem; transition: all 0.2s; border: none; 
        }
        
        .nav-link i { font-size: 1.1rem; margin-right: 12px; color: white; }
        
        .nav-link:hover, .nav-link.active { 
            background: rgba(255,255,255,0.2) !important; color: white !important; 
        }
        
        .nav-link.active { box-shadow: 0 4px 10px rgba(0,0,0,0.1); font-weight: 600; }

        .sidebar-label {
            padding: 1.2rem 1.5rem 0.4rem;
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 1.2px;
            font-weight: 800;
            color: rgba(255,255,255,0.5);
        }

        .main-content { 
            margin-left: var(--sidebar-width); padding: 2rem; 
            transition: margin 0.3s ease; min-height: 100vh;
        }
        
        .top-header { 
            display: flex; justify-content: space-between; align-items: center; 
            margin-bottom: 2rem; background: rgba(255, 255, 255, 0.85); 
            backdrop-filter: blur(10px); padding: 0.8rem 2rem; 
            border-radius: 15px; box-shadow: 0 4px 20px rgba(0,0,0,0.08); 
            border: 1px solid rgba(255,255,255,0.3);
        }

        .logout-section { margin-top: auto; border-top: 1px solid rgba(255,255,255,0.1); padding: 0.8rem 0; }
        .avatar-circle { background-color: var(--fcpb-green); color: white; width: 38px; height: 38px; display: flex; align-items: center; justify-content: center; border-radius: 50%; font-weight: bold; }

        .select2-container--open { z-index: 9999 !important; }

        @media (max-width: 992px) { .sidebar { transform: translateX(-100%); } .main-content { margin-left: 0; } .sidebar.show { transform: translateX(0); } }
    </style>
    @stack('styles')
</head>
<body>

@auth
    <nav class="sidebar d-flex flex-column">
        <div class="sidebar-header">
            <img src="{{ asset('img/logo-fcpb.png') }}" alt="Logo FCPB" class="bg-white rounded-circle p-1 mb-2 shadow-sm" width="60">
            <h5 class="fw-bold mb-0 text-white">FCPB</h5>
            <small class="opacity-75">Gestion Visiteurs</small>
        </div>

        <div class="nav flex-column mt-2 flex-grow-1">
            <div class="sidebar-label">Principal</div>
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

            <div class="sidebar-label">Sûreté & Analyses</div>
            <a href="{{ route('rapports.journalier') }}" class="nav-link {{ request()->routeIs('rapports.*') ? 'active' : '' }}">
                <i class="bi bi-file-earmark-bar-graph"></i> <span>Rapports</span>
            </a>
            <a href="{{ route('alertes.index') }}" class="nav-link {{ request()->routeIs('alertes.*') ? 'active' : '' }}">
                <i class="bi bi-exclamation-triangle-fill text-warning"></i> <span>Alertes</span>
            </a>

            <div class="sidebar-label">Logistique</div>
            <a href="{{ route('badges.index') }}" class="nav-link {{ request()->routeIs('badges.*') ? 'active' : '' }}">
                <i class="bi bi-key"></i> <span>Stock Badges</span>
            </a>
            <a href="{{ route('salles.index') }}" class="nav-link {{ request()->routeIs('salles.*') ? 'active' : '' }}">
                <i class="bi bi-building"></i> <span>Salles & Bureaux</span>
            </a>

            @if(auth()->user()->role === 'admin')
                <div class="sidebar-label">Administration</div>
                <a href="{{ route('utilisateurs.index') }}" class="nav-link {{ request()->routeIs('utilisateurs.*') ? 'active' : '' }}">
                    <i class="bi bi-person-gear"></i> <span>Utilisateurs</span>
                </a>
                <a href="{{ route('journaux.index') }}" class="nav-link {{ request()->routeIs('journaux.*') ? 'active' : '' }}">
                    <i class="bi bi-journal-text"></i> <span>Audit & Logs</span>
                </a>
                <a href="{{ route('parametres.index') }}" class="nav-link {{ request()->routeIs('parametres.*') ? 'active' : '' }}">
                    <i class="bi bi-sliders"></i> <span>Paramètres</span>
                </a>
            @endif
        </div>

        <div class="logout-section">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="nav-link border-0 bg-transparent w-100 text-start text-white">
                    <i class="bi bi-box-arrow-left"></i> <span>Déconnexion</span>
                </button>
            </form>
        </div>
    </nav>

    <div class="main-content">
        <header class="top-header">
            <div>
                <h5 class="fw-bold mb-0">@yield('title', 'Tableau de Bord')</h5>
                <span class="text-muted small">Session : {{ auth()->user()->name }}</span>
            </div>
            
            <div class="d-flex align-items-center">
                <div class="d-flex align-items-center bg-white p-1 rounded-pill px-3 shadow-sm border">
                    <div class="avatar-circle me-2">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                    <div class="d-flex flex-column">
                        <span class="fw-semibold small text-dark" style="line-height: 1;">{{ auth()->user()->name }}</span>
                        <span class="text-muted" style="font-size: 0.65rem;">{{ ucfirst(auth()->user()->role) }}</span>
                    </div>
                </div>
            </div>
        </header>

        <main>
            {{-- BLOC DE NOTIFICATION UNIQUE ET PROFESSIONNEL --}}
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show shadow-sm border-0 rounded-4 mb-4 auto-close" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i> {!! session('success') !!}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show shadow-sm border-0 rounded-4 mb-4 auto-close" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i> {!! session('error') !!}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @yield('contenu')
        </main>
    </div>
@endauth

@guest
    <div class="container py-5">
        @yield('contenu')
    </div>
@endguest

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

{{-- SCRIPT POUR DISPARITION AUTOMATIQUE --}}
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const alerts = document.querySelectorAll('.alert.auto-close');
        alerts.forEach(function(alert) {
            setTimeout(function() {
                const bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            }, 5000); // Disparaît après 5 secondes
        });
    });
</script>

@stack('scripts')
</body>
</html>