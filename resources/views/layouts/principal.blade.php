<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <title>{{ \App\Models\Setting::get('app_name', 'FCPB') }} - @yield('title', 'Système de Gestion')</title>

    {{-- CSS Local --}}
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/select2.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/select2-bootstrap-5-theme.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/theme.min.css') }}">
    
    {{-- CSS CDN --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

    <style>
        :root { 
            --sidebar-width: 260px; 
            --fcpb-green: {{ \App\Models\Setting::get('primary_color', '#2d8a42') }}; 
            --fcpb-green-dark: #1e5e2d; 
            --fcpb-light: #f4f7fe; 
        }
        
        body { 
            margin: 0; padding: 0; min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: var(--fcpb-light);
            background-image: linear-gradient(rgba(255, 255, 255, 0.85), rgba(255, 255, 255, 0.85)), url('{{ asset("img/batiment_fcpb.jpg") }}');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
        }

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
        .avatar-circle { background-color: var(--fcpb-green-dark); color: white; width: 38px; height: 38px; display: flex; align-items: center; justify-content: center; border-radius: 50%; font-weight: bold; border: 2px solid white; overflow: hidden; }
        .avatar-circle img { width: 100%; height: 100%; object-fit: cover; }

        /* Style pour l'alerte de fermeture */
        .alert-hors-service {
            background: #fff3cd; color: #856404; border: 1px solid #ffeeba;
            border-radius: 10px; padding: 10px 20px; margin-bottom: 20px;
            display: flex; align-items: center; font-weight: 500;
        }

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
    <nav class="sidebar shadow" id="sidebar">
        <div class="sidebar-header">
            @php $logo = \App\Models\Setting::get('logo', 'img/logo-fcpb.png'); @endphp
            <img src="{{ asset($logo) }}" alt="Logo" class="bg-white rounded-circle p-1 mb-2 shadow-sm" width="60" height="60" style="object-fit: contain;">
            <h5 class="fw-bold mb-0 text-white">{{ \App\Models\Setting::get('app_name', 'FCPB') }}</h5>
            <small class="opacity-75">{{ \App\Models\Setting::get('app_slogan', 'Gestion Visiteurs') }}</small>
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
            <a href="{{ route('salles.index') }}" class="nav-link {{ request()->routeIs('salles.*') ? 'active' : '' }}">
                <i class="bi bi-building"></i> <span>Salles & Bureaux</span>
            </a>
            <a href="{{ route('badges.index') }}" class="nav-link {{ request()->routeIs('badges.*') ? 'active' : '' }}">
                <i class="bi bi-vignette"></i> <span>Stock Badges</span>
            </a>

            <div class="sidebar-label">3. Sûreté & Analyses</div>
            <a href="{{ route('rapports.index') }}" class="nav-link {{ request()->routeIs('rapports.*') ? 'active' : '' }}">
                <i class="bi bi-file-earmark-bar-graph"></i> <span>Rapports</span>
            </a>
            <a href="{{ route('alertes.index') }}" class="nav-link {{ request()->routeIs('alertes.*') ? 'active' : '' }}">
                <i class="bi bi-exclamation-octagon"></i> <span>Alertes</span>
            </a>

            @if(auth()->user()->role === 'admin')
                <div class="sidebar-label">4. Administration</div>
                <a href="{{ route('utilisateurs.index') }}" class="nav-link {{ request()->routeIs('utilisateurs.*') ? 'active' : '' }}">
                    <i class="bi bi-person-gear"></i> <span>Utilisateurs</span>
                </a>
                <a href="{{ route('audit.index') }}" class="nav-link {{ request()->routeIs('audit.*') ? 'active' : '' }}">
                    <i class="bi bi-shield-check"></i> <span>Audit & Logs</span>
                </a>
                <a href="{{ route('parametres.index') }}" class="nav-link {{ request()->routeIs('parametres.*') ? 'active' : '' }}">
                    <i class="bi bi-gear-wide-connected"></i> <span>Paramètres</span>
                </a>

                <div class="sidebar-label">5. Organisation</div>
                <a href="{{ route('entites.index') }}" class="nav-link {{ request()->routeIs('entites.*') ? 'active' : '' }}">
                    <i class="bi bi-diagram-3"></i> <span>Entités</span>
                </a>
                <a href="{{ route('directions.index') }}" class="nav-link {{ request()->routeIs('directions.*') ? 'active' : '' }}">
                    <i class="bi bi-signpost-split"></i> <span>Directions</span>
                </a>
                <a href="{{ route('services.index') }}" class="nav-link {{ request()->routeIs('services.*') ? 'active' : '' }}">
                    <i class="bi bi-briefcase"></i> <span>Services</span>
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
                    @if(auth()->user()->photo)
                        <img src="{{ asset('storage/' . auth()->user()->photo) }}" alt="Profil">
                    @else
                        <span>{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                    @endif
                </div>
                <div class="d-flex flex-column">
                    <span class="fw-semibold small">{{ auth()->user()->name }}</span>
                    <small class="text-muted" style="font-size: 0.65rem;">{{ strtoupper(auth()->user()->role) }}</small>
                </div>
            </div>
        </header>

        {{-- Alerte automatique de fermeture (12h30-13h30 ou après 16h00 et Week-end) --}}
        @php
            $heure = now()->format('H:i');
            $jour = now()->dayOfWeek; // 0 (Dimanche) à 6 (Samedi)
            $estFerme = ($heure >= '12:30' && $heure <= '13:30') || ($heure >= '16:00' || $heure < '08:00') || ($jour == 0 || $jour == 6);
        @endphp

        @if($estFerme)
            <div class="alert-hors-service">
                <i class="bi bi-clock-fill me-2 fs-5"></i>
                Le service est actuellement fermé. Les prises de rendez-vous et visites sont suspendues.
            </div>
        @endif

        <main>
            {{-- CORRECTION ICI : On accepte 'contenu' (vos index) ET 'content' (standard) --}}
            @hasSection('contenu')
                @yield('contenu')
            @else
                @yield('content')
            @endif
        </main>
    </div>
@endauth

@guest
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-10">
                {{-- Pareil pour le mode invité --}}
                @hasSection('contenu')
                    @yield('contenu')
                @else
                    @yield('content')
                @endif
            </div>
        </div>
    </div>
@endguest

<script src="{{ asset('js/jquery-3.7.1.min.js') }}"></script>
<script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('js/sweetalert2@11.js') }}"></script>
<script src="{{ asset('js/select2.min.js') }}"></script>

<script>
    $(document).ready(function() {
        // Toggle Sidebar Mobile
        $('#btnToggleSidebar').on('click', function() {
            $('#sidebar').toggleClass('show');
        });

        // Fermer le sidebar en cliquant à l'extérieur (Mobile)
        $(document).on('click', function(e) {
            if ($(window).width() <= 992) {
                if (!$(e.target).closest('#sidebar, #btnToggleSidebar').length) {
                    $('#sidebar').removeClass('show');
                }
            }
        });

        // Initialize Select2
        $('.select2').each(function() {
            $(this).select2({
                theme: 'bootstrap-5',
                width: '100%',
                placeholder: $(this).data('placeholder')
            });
        });

        // Nettoyage session au logout
        $('#logout-form').on('submit', function() {
            sessionStorage.clear();
        });
    });
</script>

@stack('scripts')
</body>
</html>