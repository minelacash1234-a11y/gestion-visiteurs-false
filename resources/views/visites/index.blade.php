@extends('layouts.principal')

@section('title', 'Journal des Visites')

@section('contenu')
<div class="container-fluid py-4">

    {{-- 1. NOTIFICATIONS --}}
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-4 mb-4 auto-close" role="alert">
            <div class="d-flex align-items-center">
                {{-- Icône d'erreur rouge foncé pour contraste max --}}
                <i class="bi bi-exclamation-triangle-fill fs-4 me-3" style="color: #842029; -webkit-text-stroke: 0.5px #842029;"></i>
                <div class="text-dark">
                    <strong style="color: #842029;">Action refusée :</strong> {{ session('error') }}
                </div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-4 mb-4 auto-close" role="alert">
            <div class="d-flex align-items-center">
                <i class="bi bi-check-circle-fill fs-4 me-3 text-success"></i>
                <div class="text-dark fw-bold">{{ session('success') }}</div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- 2. CARTES DE STATISTIQUES --}}
    <div class="row g-3 mb-4 text-white">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm bg-primary bg-gradient h-100" style="border-radius: 15px;">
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
            <div class="card border-0 shadow-sm bg-success bg-gradient h-100" style="border-radius: 15px;">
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
            <div class="card border-0 shadow-sm bg-warning bg-gradient h-100" style="border-radius: 15px;">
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
                        <span class="input-group-text bg-transparent border-0"><i class="bi bi-search text-dark"></i></span>
                        <input type="text" id="searchInput" class="form-control bg-transparent border-0 py-2 text-dark fw-medium" 
                               placeholder="Rechercher un nom, un agent ou un code..." onkeyup="filterVisites()">
                    </div>
                </div>

                <div class="col-md-4 text-md-end">
                    <div class="d-flex gap-2 justify-content-md-end">
                        <a href="{{ route('visites.index') }}" class="btn btn-outline-secondary rounded-pill px-3 shadow-sm fw-bold">
                            <i class="bi bi-arrow-clockwise me-1"></i> Actualiser
                        </a>
                        <a href="{{ route('visites.create') }}" class="btn btn-primary rounded-pill px-3 shadow-sm fw-bold">
                            <i class="bi bi-plus-lg me-1"></i> Nouvelle Visite
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" id="visitesTable">
                <thead class="table-light">
                    <tr class="small text-uppercase text-dark fw-bold">
                        <th class="ps-4">Code</th>
                        <th>Visiteur</th>
                        <th>Agent / Service</th>
                        <th>Horaires</th>
                        <th class="text-center">Statut</th>
                        <th class="text-center">Durée Actuelle</th>
                        <th class="text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($visites as $v)
                    <tr class="visite-row border-bottom">
                        <td class="ps-4 fw-bold text-primary">{{ $v->code_visite }}</td>
                        <td>
                            <div class="fw-bold text-dark">{{ strtoupper($v->visiteur->nom) }} {{ $v->visiteur->prenom }}</div>
                            <small class="text-secondary fw-bold"><i class="bi bi-building me-1"></i>{{ $v->visiteur->societe ?? 'Particulier' }}</small>
                        </td>
                        <td>
                            <div class="fw-bold text-dark">{{ $v->agent_visite }}</div>
                            <span class="badge bg-light text-dark border border-secondary-subtle small fw-bold">{{ $v->service_visite }}</span>
                        </td>
                        <td>
                            {{-- Horaires avec icônes contrastées --}}
                            <div class="text-success small fw-bold mb-1">
                                <i class="bi bi-box-arrow-in-right me-1 fw-bold"></i>
                                {{ $v->heure_entree ? $v->heure_entree->format('H:i') : '--:--' }}
                            </div>
                            <div class="text-danger small fw-bold">
                                <i class="bi bi-box-arrow-right me-1 fw-bold"></i>
                                {{ $v->heure_sortie ? $v->heure_sortie->format('H:i') : '--:--' }}
                            </div>
                        </td>
                        
                        <td class="text-center">
                            @if($v->statut == 'en_cours') 
                                <span class="badge rounded-pill bg-success text-white px-3 py-2 shadow-sm fw-bold">
                                    <i class="bi bi-circle-fill me-1 small pulse-dot"></i> EN COURS
                                </span>
                            @else 
                                <span class="badge rounded-pill bg-light text-dark border border-dark-subtle px-3 py-2 fw-bold">
                                    <i class="bi bi-check-circle-fill me-1 text-secondary"></i> Terminée
                                </span>
                            @endif
                        </td>

                        <td class="text-center">
                            @if($v->statut == 'en_cours')
                                <div class="live-counter" data-start="{{ $v->heure_entree->format('Y-m-d H:i:s') }}">
                                    <div class="d-inline-flex align-items-center justify-content-center py-2 px-3 rounded-pill bg-danger text-white shadow" style="min-width: 125px;">
                                        <i class="bi bi-stopwatch-fill me-2 pulse-dot"></i>
                                        <span class="timer-display fw-bold">0s</span>
                                    </div>
                                </div>
                            @else
                                {{-- Bulle Bleu Marine Foncé (Contraste Maximum) --}}
                                <div class="d-inline-flex align-items-center justify-content-center py-2 px-3 rounded-pill shadow-sm" 
                                     style="min-width: 125px; background-color: #d1e3ff; color: #001d3d; font-weight: 900; border: 2px solid #001d3d !important;">
                                    <i class="bi bi-clock-history me-2" style="-webkit-text-stroke: 1px #001d3d;"></i>
                                    <span>{{ $v->duree_formatee }}</span>
                                </div>
                            @endif
                        </td>

                        <td class="text-end pe-4">
                            <div class="dropdown">
                                <button class="btn btn-white btn-sm rounded-circle shadow-sm border border-dark-subtle" data-bs-toggle="dropdown">
                                    <i class="bi bi-three-dots-vertical text-dark"></i>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0">
                                    <li><a class="dropdown-item fw-bold" href="{{ route('visites.show', $v->id) }}"><i class="bi bi-eye me-2 text-primary"></i>Détails</a></li>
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
                        <td colspan="7" class="text-center py-5 text-dark">
                            <i class="bi bi-inbox fs-1 d-block mb-2 opacity-50"></i>
                            <span class="fw-bold">Aucune visite enregistrée aujourd'hui.</span>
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
    /* Lisibilité globale renforcée */
    .text-dark { color: #1a1d20 !important; }
    .text-secondary { color: #495057 !important; }
    .fw-bold { font-weight: 700 !important; }
    .bi { vertical-align: -0.125em; }

    /* Forcer l'épaisseur des icônes d'action */
    .bi-box-arrow-in-right, .bi-box-arrow-right { -webkit-text-stroke: 0.5px currentColor; }

    /* Animation du point "En cours" */
    .pulse-dot { animation: pulse-opacity 1.5s infinite; }
    @keyframes pulse-opacity { 0% { opacity: 1; } 50% { opacity: 0.3; } 100% { opacity: 1; } }

    /* Style du tableau */
    .visite-row:hover { background-color: #f1f4f9 !important; }
    .timer-display { font-variant-numeric: tabular-nums; letter-spacing: 0.5px; }
    
    .btn-white { background: #fff; border: 1px solid #dee2e6; }
    .border-dark-subtle { border-color: #adb5bd !important; }
</style>

<script>
/** Disparition auto des alertes **/
document.addEventListener('DOMContentLoaded', function() {
    setTimeout(function() {
        document.querySelectorAll('.auto-close').forEach(el => {
            let alert = bootstrap.Alert.getOrCreateInstance(el);
            alert.close();
        });
    }, 5000);
});

/** Filtrage dynamique **/
function filterVisites() {
    const filter = document.getElementById("searchInput").value.toLowerCase();
    document.querySelectorAll(".visite-row").forEach(row => {
        row.style.display = row.innerText.toLowerCase().includes(filter) ? "" : "none";
    });
}

/** Compteur HMS Temps Réel **/
function updateLiveTimers() {
    document.querySelectorAll('.live-counter').forEach(function(counter) {
        const startTimeStr = counter.getAttribute('data-start').replace(/-/g, "/");
        const startTime = new Date(startTimeStr).getTime();
        const now = new Date().getTime();
        const diff = now - startTime;

        if (isNaN(diff) || diff < 0) return;

        const h = Math.floor(diff / 3600000);
        const m = Math.floor((diff % 3600000) / 60000);
        const s = Math.floor((diff % 60000) / 1000);

        let timeStr = "";
        if (h > 0) timeStr += h + "h ";
        if (m > 0 || h > 0) timeStr += m + "m ";
        timeStr += s + "s";

        const display = counter.querySelector('.timer-display');
        if (display) display.textContent = timeStr;
    });
}

setInterval(updateLiveTimers, 1000);
window.onload = updateLiveTimers;
</script>
@endsection