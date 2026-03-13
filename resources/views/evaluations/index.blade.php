@extends('layouts.principal')

@section('title', 'Analyses de Satisfaction')

@section('contenu')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

<style>
    /* Gestion de l'impression */
    @media print {
        .btn, .sidebar, .navbar, .no-print, .breadcrumb, .top-header, .alert-hors-service, .filter-section, .select2-container { 
            display: none !important; 
        }
        .card { border: none !important; box-shadow: none !important; }
        .container-fluid { width: 100% !important; padding: 0 !important; }
        .main-content { margin-left: 0 !important; padding: 0 !important; }
        body { background-color: white !important; }
    }
    
    /* Style de la barre de recherche Select2 */
    .select2-container--default .select2-selection--single {
        height: 45px !important;
        background-color: #f8f9fa !important;
        border: 1px solid #dee2e6 !important;
        border-radius: 8px !important;
        padding-top: 8px !important;
    }
    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 42px !important;
    }

    .star-rating { color: #ffc107; }
    .star-off { color: #e4e5e9; }
    
    .card-stats {
        border-radius: 15px;
        transition: transform 0.2s;
    }
    .card-stats:hover { transform: translateY(-5px); }
    .italic { font-style: italic; }
</style>

<div class="container-fluid py-4">
    {{-- En-tête --}}
    <div class="d-flex justify-content-between align-items-center mb-4 no-print">
        <div>
            <h3 class="mb-0 text-dark fw-bold">
                <i class="bi bi-patch-check me-2 text-success"></i>Analyses de Satisfaction
            </h3>
            <p class="text-muted small mb-0">Indicateurs de performance et retours des visiteurs.</p>
        </div>
        <div>
            <button onclick="window.print()" class="btn btn-light border shadow-sm me-2">
                <i class="bi bi-printer me-1"></i> Imprimer
            </button>
            <a href="{{ route('evaluations.export') }}" class="btn btn-success shadow-sm">
                <i class="bi bi-file-earmark-excel me-1"></i> Exporter Excel
            </a>
        </div>
    </div>

    {{-- Section Recherche dynamique --}}
    <div class="card shadow-sm border-0 mb-4 filter-section">
        <div class="card-body bg-white rounded-3">
            <form action="{{ route('evaluations.index') }}" method="GET" id="searchForm" class="row align-items-end g-3">
                <div class="col-md-8">
                    <label class="form-label small fw-bold text-muted text-uppercase">
                        <i class="bi bi-search me-1"></i> Rechercher un Agent par nom
                    </label>
                    <select name="agent_id" id="agentSearch" class="form-control">
                        {{-- Option vide obligatoire pour le placeholder Select2 --}}
                        <option value=""></option> 
                        @foreach($agents as $agent)
                            <option value="{{ $agent->id }}" {{ request('agent_id') == $agent->id ? 'selected' : '' }}>
                                {{ strtoupper($agent->name) }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    @if(request('agent_id'))
                        <a href="{{ route('evaluations.index') }}" class="btn btn-outline-secondary w-100">
                            <i class="bi bi-arrow-counterclockwise me-1"></i> Réinitialiser la recherche
                        </a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    {{-- Cartes de Statistiques --}}
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card card-stats border-0 shadow-sm bg-primary text-white h-100">
                <div class="card-body">
                    <h6 class="text-white-50 small text-uppercase fw-bold">Total Avis {{ request('agent_id') ? '(Filtré)' : '' }}</h6>
                    <h2 class="mb-0 fw-bold">{{ $stats['total_avis'] ?? 0 }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card card-stats border-0 shadow-sm bg-white h-100 border-start border-warning border-4">
                <div class="card-body">
                    <h6 class="text-muted small text-uppercase fw-bold">Moyenne Accueil</h6>
                    <h2 class="mb-0 text-dark fw-bold">{{ number_format($stats['avg_accueil'] ?? 0, 1) }} <small class="text-muted fs-6">/ 5</small></h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card card-stats border-0 shadow-sm bg-white h-100 border-start border-info border-4">
                <div class="card-body">
                    <h6 class="text-muted small text-uppercase fw-bold">Moyenne Rapidité</h6>
                    <h2 class="mb-0 text-dark fw-bold">{{ number_format($stats['avg_rapidite'] ?? 0, 1) }} <small class="text-muted fs-6">/ 5</small></h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card card-stats border-0 shadow-sm bg-white h-100 border-start border-success border-4">
                <div class="card-body">
                    <h6 class="text-muted small text-uppercase fw-bold">Satisfaction Globale</h6>
                    <h2 class="mb-0 text-success fw-bold">{{ number_format($stats['avg_satisfaction'] ?? 0, 1) }} <small class="text-muted fs-6">/ 5</small></h2>
                </div>
            </div>
        </div>
    </div>

    {{-- Tableau des Avis --}}
    <div class="card shadow-sm border-0 rounded-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">Date</th>
                        <th>Visiteur</th>
                        <th>Agent Évalué</th>
                        <th>Détail Notes</th>
                        <th>Score Global</th>
                        <th class="pe-4">Commentaire</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($evaluations as $evaluation)
                        <tr>
                            <td class="ps-4 small text-muted">
                                {{ $evaluation->created_at ? $evaluation->created_at->format('d/m/Y H:i') : '—' }}
                            </td>
                            <td>
                                <div class="fw-bold text-dark">
                                    {{ $evaluation->visite->visiteur->nom_complet ?? ($evaluation->visite->nom_visiteur ?? 'N/A') }}
                                </div>
                                <small class="text-muted">Réf: {{ $evaluation->visite->code_visite ?? 'N/A' }}</small>
                            </td>
                            <td>
                                <span class="fw-bold text-primary">{{ $evaluation->agent->name ?? 'Non spécifié' }}</span>
                            </td>
                            <td>
                                <div class="small">
                                    <span class="text-muted">Acc:</span> {{ $evaluation->accueil }}/5<br>
                                    <span class="text-muted">Rap:</span> {{ $evaluation->rapidite }}/5
                                </div>
                            </td>
                            <td>
                                <span class="badge rounded-pill shadow-sm px-3 {{ $evaluation->satisfaction_globale >= 4 ? 'bg-success' : ($evaluation->satisfaction_globale >= 3 ? 'bg-info' : 'bg-danger') }}">
                                    {{ $evaluation->satisfaction_globale }}/5
                                </span>
                            </td>
                            <td class="pe-4 italic text-muted small">
                                {{ $evaluation->commentaire ?? '—' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">
                                <i class="bi bi-search fs-2 d-block mb-2"></i>
                                Aucun avis trouvé pour cette recherche.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if($evaluations->hasPages())
        <div class="card-footer bg-white border-top-0 py-3 no-print">
            <div class="d-flex justify-content-center">
                {{ $evaluations->appends(request()->input())->links() }}
            </div>
        </div>
        @endif
    </div>
</div>

{{-- 2. Scripts JS (jQuery en premier) --}}
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
    $(document).ready(function() {
        // Fonction pour une recherche insensible à la casse et aux accents
        function modelMatcher(params, data) {
            if ($.trim(params.term) === '') { return data; }
            if (typeof data.text === 'undefined') { return null; }
            
            var term = params.term.toLowerCase();
            var text = data.text.toLowerCase();
            
            // On peut ajouter ici un remplacement des accents si nécessaire
            if (text.indexOf(term) > -1) {
                return data;
            }
            return null;
        }

        // Initialisation Select2
        $('#agentSearch').select2({
            placeholder: "🔍 Tapez le nom de l'agent (ex: Sonde)...",
            allowClear: true,
            width: '100%',
            matcher: modelMatcher
        });

        // Auto-soumission du formulaire à la sélection
        $('#agentSearch').on('select2:select', function (e) {
            $('#searchForm').submit();
        });
        
        // Auto-soumission si on efface la recherche (croix x)
        $('#agentSearch').on('select2:unselect', function (e) {
            window.location.href = "{{ route('evaluations.index') }}";
        });
    });
</script>
@endsection