@extends('layouts.principal')

@section('title', 'Journal des Visites')

@section('contenu')
<div class="container-fluid py-4">

    {{-- 1. NOTIFICATIONS --}}
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-4 mb-4 auto-close" role="alert">
            <div class="d-flex align-items-center">
                <i class="bi bi-exclamation-triangle-fill fs-4 me-3"></i>
                <div>
                    <strong>Action refusée :</strong> {{ session('error') }}
                </div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-4 mb-4 auto-close" role="alert">
            <div class="d-flex align-items-center">
                <i class="bi bi-check-circle-fill fs-4 me-3"></i>
                <div>{{ session('success') }}</div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- 2. CARTES DE STATISTIQUES NUMÉROTÉES [cite: 2026-01-31] --}}
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm text-white bg-primary bg-gradient" style="border-radius: 15px;">
                <div class="card-body d-flex align-items-center justify-content-between p-4">
                    <div>
                        <h6 class="small text-uppercase opacity-75 mb-1 fw-bold">1. Visites Jour</h6>
                        <h2 class="fw-bold mb-0">{{ $stats['visites_jour'] ?? 0 }}</h2>
                    </div>
                    <div class="bg-white bg-opacity-25 rounded-circle p-3">
                        <i class="bi bi-people fs-3"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm text-white bg-success bg-gradient" style="border-radius: 15px;">
                <div class="card-body d-flex align-items-center justify-content-between p-4">
                    <div>
                        <h6 class="small text-uppercase opacity-75 mb-1 fw-bold">2. En cours</h6>
                        <h2 class="fw-bold mb-0">{{ $stats['en_cours'] ?? 0 }}</h2>
                    </div>
                    <div class="bg-white bg-opacity-25 rounded-circle p-3">
                        <i class="bi bi-clock-history fs-3"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm text-white bg-warning bg-gradient" style="border-radius: 15px;">
                <div class="card-body d-flex align-items-center justify-content-between p-4">
                    <div>
                        <h6 class="small text-uppercase opacity-75 mb-1 fw-bold">3. Terminées</h6>
                        <h2 class="fw-bold mb-0">{{ $stats['terminees'] ?? 0 }}</h2>
                    </div>
                    <div class="bg-white bg-opacity-25 rounded-circle p-3">
                        <i class="bi bi-check2-circle fs-3"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- 3. JOURNAL DES VISITES --}}
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-header bg-white py-3 border-0">
            <div class="row align-items-center g-3">
                <div class="col-md-3">
                    <h5 class="fw-bold m-0 text-dark">Journal des Visites</h5>
                </div>
                
                <div class="col-md-5">
                    <div class="input-group border rounded-pill px-3 bg-light">
                        <span class="input-group-text bg-transparent border-0"><i class="bi bi-search text-muted"></i></span>
                        <input type="text" id="searchInput" class="form-control bg-transparent border-0 py-2" 
                               placeholder="Rechercher un nom, un agent ou un code..." onkeyup="filterVisites()">
                    </div>
                </div>

                <div class="col-md-4 text-md-end">
                    <div class="d-flex gap-2 justify-content-md-end">
                        <a href="{{ route('visites.index') }}" class="btn btn-outline-secondary rounded-pill px-3">
                            <i class="bi bi-arrow-clockwise me-1"></i> Actualiser
                        </a>
                        <a href="{{ route('visites.create') }}" class="btn btn-primary rounded-pill px-3 shadow-sm">
                            <i class="bi bi-plus-lg me-1"></i> Nouvelle Visite
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" id="visitesTable">
                <thead class="table-light">
                    <tr class="small text-uppercase text-muted">
                        <th class="ps-4">Code</th>
                        <th>Visiteur</th>
                        <th>Agent / Service</th>
                        <th>Horaires</th>
                        <th>Statut</th>
                        <th>Durée Actuelle</th>
                        <th class="text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($visites as $v)
                    <tr class="visite-row">
                        <td class="ps-4 fw-bold text-primary">{{ $v->code_visite }}</td>
                        <td>
                            <div class="fw-bold text-dark">{{ strtoupper($v->visiteur->nom) }} {{ $v->visiteur->prenom }}</div>
                            <small class="text-muted"><i class="bi bi-building me-1"></i>{{ $v->visiteur->societe ?? 'Particulier' }}</small>
                        </td>
                        <td>
                            <div class="fw-medium text-dark">{{ $v->agent_visite }}</div>
                            <span class="badge bg-light text-secondary border-0 small fw-normal">{{ $v->service_visite }}</span>
                        </td>
                        <td>
                            <div class="text-success small fw-bold">
                                <i class="bi bi-box-arrow-in-right me-1"></i>
                                {{ $v->heure_entree ? $v->heure_entree->format('H:i') : '--:--' }}
                            </div>
                            <div class="text-danger small">
                                <i class="bi bi-box-arrow-right me-1"></i>
                                {{ $v->heure_sortie ? $v->heure_sortie->format('H:i') : '--:--' }}
                            </div>
                        </td>
                        
                        <td>
                            @if($v->statut == 'en_cours') 
                                <span class="badge rounded-pill bg-success-subtle text-success border border-success-subtle px-3 py-2">
                                    <i class="bi bi-circle-fill me-1 small pulse-dot"></i> En cours
                                </span>
                            @else 
                                <span class="badge rounded-pill bg-secondary-subtle text-secondary border border-secondary-subtle px-3 py-2">
                                    <i class="bi bi-check-circle-fill me-1 small"></i> Terminée
                                </span>
                            @endif
                        </td>

                        <td>
                            @if($v->statut == 'en_cours')
                                <div class="live-counter" data-start="{{ $v->heure_entree->format('Y-m-d H:i:s') }}">
                                    <span class="badge bg-danger text-white fs-6 shadow-sm px-3 py-2 w-100">
                                        <i class="bi bi-clock-fill me-2"></i>
                                        <span class="timer-display">0m 0s</span>
                                    </span>
                                </div>
                            @else
                                {{-- FIX DURÉE : Affiche secondes si < 1 min --}}
                                @php
                                    $diffInSeconds = $v->heure_entree->diffInSeconds($v->heure_sortie);
                                    $diffInMinutes = round($diffInSeconds / 60);
                                @endphp
                                <div class="text-primary-emphasis fw-bold fs-6 border border-primary-subtle rounded px-3 py-2 bg-primary-subtle bg-opacity-10 text-center">
                                    <i class="bi bi-stopwatch-fill me-1"></i>
                                    {{ $diffInMinutes > 0 ? $diffInMinutes . ' min' : $diffInSeconds . ' sec' }}
                                </div>
                            @endif
                        </td>

                        <td class="text-end pe-4">
                            <div class="dropdown">
                                <button class="btn btn-light btn-sm rounded-circle shadow-sm" data-bs-toggle="dropdown">
                                    <i class="bi bi-three-dots-vertical"></i>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end shadow border-0">
                                    <li><a class="dropdown-item" href="{{ route('visites.show', $v->id) }}"><i class="bi bi-eye me-2 text-primary"></i>Détails</a></li>
                                    
                                    @if($v->statut === 'en_cours')
                                        <li><hr class="dropdown-divider"></li>
                                        <li>
                                            <form action="{{ route('visites.scan.process') }}" method="POST">
                                                @csrf
                                                <input type="hidden" name="code_visite" value="{{ $v->code_visite }}">
                                                <button type="submit" class="dropdown-item text-danger fw-bold">
                                                    <i class="bi bi-check2-circle me-2"></i>Marquer Sortie
                                                </button>
                                            </form>
                                        </li>
                                    @endif
                                </ul>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">
                            <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                            Aucune visite enregistrée.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-footer bg-white border-0 p-3">
            {{ $visites->links() }}
        </div>
    </div>
</div>

<style>
    /* Styles Statut */
    .bg-success-subtle { background-color: #e8f5e9 !important; color: #2e7d32 !important; }
    .bg-secondary-subtle { background-color: #f5f5f5 !important; color: #757575 !important; }
    .text-primary-emphasis { color: #052c65 !important; background-color: #cfe2ff !important; }
    .pulse-dot { animation: pulse-opacity 2s infinite; font-size: 0.6rem; vertical-align: middle; }
    @keyframes pulse-opacity { 0% { opacity: 1; } 50% { opacity: 0.2; } 100% { opacity: 1; } }
    .visite-row { transition: all 0.2s ease; }
    .visite-row:hover { background-color: #f8faff !important; }
    .live-counter { min-width: 130px; }
    .timer-display { font-variant-numeric: tabular-nums; }
    .alert { transition: opacity 0.6s ease, transform 0.6s ease; }
</style>

<script>
/** Disparition automatique des alertes après 5 secondes **/
document.addEventListener('DOMContentLoaded', function() {
    const autoCloseAlerts = document.querySelectorAll('.auto-close');
    autoCloseAlerts.forEach(function(alert) {
        setTimeout(function() {
            alert.style.opacity = '0';
            alert.style.transform = 'translateY(-10px)';
            setTimeout(function() {
                const bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            }, 600);
        }, 5000);
    });
});

/** Filtrage du tableau **/
function filterVisites() {
    const input = document.getElementById("searchInput");
    const filter = input.value.toLowerCase();
    const rows = document.querySelectorAll(".visite-row");
    rows.forEach(row => {
        const text = row.innerText.toLowerCase();
        row.style.display = text.includes(filter) ? "" : "none";
    });
}

/** Timers en temps réel - Plus précis **/
function updateLiveTimers() {
    document.querySelectorAll('.live-counter').forEach(function(counter) {
        const startTimeStr = counter.getAttribute('data-start').replace(/-/g, "/");
        const startTime = new Date(startTimeStr).getTime();
        const now = new Date().getTime();
        const diff = now - startTime;

        if (isNaN(diff) || diff < 0) return;

        const hours = Math.floor(diff / (1000 * 60 * 60));
        const minutes = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
        const seconds = Math.floor((diff % (1000 * 60)) / 1000);

        let timeString = (hours > 0 ? hours + "h " : "") + minutes + "m " + seconds + "s";
        const display = counter.querySelector('.timer-display');
        if (display) display.textContent = timeString;
    });
}

setInterval(updateLiveTimers, 1000);
document.addEventListener('DOMContentLoaded', updateLiveTimers);
</script>
@endsection