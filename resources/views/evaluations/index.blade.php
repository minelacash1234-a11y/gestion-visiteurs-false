@extends('layouts.principal')

@section('title', 'Analyses de Satisfaction')

@section('contenu')
{{-- Select2 CSS --}}
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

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
    
    /* Style de la barre de recherche Select2 */
    .select2-container--default .select2-selection--single {
        height: 50px !important;
        background-color: #ffffff !important;
        border: 2px solid #e9ecef !important;
        border-radius: 10px !important;
        display: flex;
        align-items: center;
        font-size: 1.1rem;
    }
    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 48px !important;
    }

    /* Cartes de Statistiques avec fonds colorés */
    .card-stats {
        border-radius: 15px;
        border: none;
        transition: transform 0.3s ease;
        color: white !important;
    }
    .card-stats:hover { transform: translateY(-5px); }
    .card-stats h2 { font-size: 2.3rem; font-weight: 800; }
    .card-stats h6 { font-weight: 700; letter-spacing: 0.5px; color: rgba(255,255,255,0.85); }
    
    /* Couleurs des dégradés (Harmonisation) */
    .bg-stat-total { background: linear-gradient(45deg, #0d6efd, #0a58ca); }
    .bg-stat-accueil { background: linear-gradient(45deg, #fd7e14, #e67e22); }
    .bg-stat-rapidite { background: linear-gradient(45deg, #0dcaf0, #0bacbe); }
    .bg-stat-globale { background: linear-gradient(45deg, #198754, #146c43); }

    /* Amélioration de la lisibilité du tableau */
    .table thead th {
        background-color: #f8f9fa;
        text-transform: uppercase;
        font-size: 0.85rem;
        font-weight: 700;
        color: #495057;
        padding: 15px;
        border-bottom: 2px solid #dee2e6;
    }
    .table tbody td {
        padding: 18px 15px;
        font-size: 1rem;
        vertical-align: middle;
    }
    .text-agent { color: #0d6efd; font-weight: 700; font-size: 1.05rem; }
    .text-visiteur { font-weight: 700; color: #212529; font-size: 1.05rem; }
    .italic { font-style: italic; color: #6c757d; }
    .badge-score { font-size: 0.95rem; padding: 8px 15px; }
</style>

<div class="container-fluid py-4">
    {{-- En-tête --}}
    <div class="d-flex justify-content-between align-items-center mb-4 no-print">
        <div>
            <h2 class="mb-0 text-dark fw-bold">
                <i class="bi bi-graph-up-arrow me-2 text-primary"></i>Analyses de Satisfaction
            </h2>
            <p class="text-muted mb-0">Indicateurs de performance et retours détaillés des visiteurs.</p>
        </div>
        <div>
            <button onclick="window.print()" class="btn btn-outline-dark shadow-sm me-2">
                <i class="bi bi-printer me-1"></i> Imprimer
            </button>
            <a href="{{ route('evaluations.export', ['agent_id' => request('agent_id')]) }}" class="btn btn-success shadow-sm px-4">
                <i class="bi bi-file-earmark-excel me-1"></i> Exporter Excel
            </a>
        </div>
    </div>

    {{-- Section Recherche --}}
    <div class="card shadow-sm border-0 mb-4 filter-section">
        <div class="card-body bg-light rounded-3">
            <form action="{{ route('evaluations.index') }}" method="GET" id="searchForm" class="row align-items-end g-3">
                <div class="col-md-9">
                    <label class="form-label small fw-bold text-muted text-uppercase">
                        <i class="bi bi-search me-1"></i> Filtrer par Agent Responsable
                    </label>
                    <select name="agent_id" id="agentSearch" class="form-control">
                        <option value=""></option> 
                        @foreach($agents as $agent)
                            <option value="{{ $agent->id }}" {{ request('agent_id') == $agent->id ? 'selected' : '' }}>
                                {{ strtoupper($agent->name ?? $agent->nom_complet) }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    @if(request('agent_id'))
                        <a href="{{ route('evaluations.index') }}" class="btn btn-secondary w-100 h-100 d-flex align-items-center justify-content-center py-2">
                            <i class="bi bi-x-circle me-2"></i> Réinitialiser
                        </a>
                    @else
                        <button type="submit" class="btn btn-primary w-100 h-100 py-2 fw-bold">
                            <i class="bi bi-filter me-2"></i> Appliquer le filtre
                        </button>
                    @endif
                </div>
            </form>
        </div>
    </div>

    {{-- Cartes de Statistiques (Fonds Colorés) --}}
    <div class="row g-4 mb-5">
        <div class="col-md-3">
            <div class="card card-stats shadow bg-stat-total h-100">
                <div class="card-body text-center d-flex flex-column justify-content-center py-4">
                    <h6 class="text-uppercase mb-2">Total Avis</h6>
                    <h2 class="mb-0">{{ $stats['total_avis'] ?? 0 }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card card-stats shadow bg-stat-accueil h-100">
                <div class="card-body text-center d-flex flex-column justify-content-center py-4">
                    <h6 class="text-uppercase mb-2">Moyenne Accueil</h6>
                    <h2 class="mb-0">{{ number_format($stats['avg_accueil'] ?? 0, 1) }}<small class="fs-5">/5</small></h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card card-stats shadow bg-stat-rapidite h-100">
                <div class="card-body text-center d-flex flex-column justify-content-center py-4">
                    <h6 class="text-uppercase mb-2">Moyenne Rapidité</h6>
                    <h2 class="mb-0">{{ number_format($stats['avg_rapidite'] ?? 0, 1) }}<small class="fs-5">/5</small></h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card card-stats shadow bg-stat-globale h-100">
                <div class="card-body text-center d-flex flex-column justify-content-center py-4">
                    <h6 class="text-uppercase mb-2">Satisfaction Globale</h6>
                    <h2 class="mb-0">{{ number_format($stats['avg_satisfaction'] ?? 0, 1) }}<small class="fs-5">/5</small></h2>
                </div>
            </div>
        </div>
    </div>

    {{-- Tableau des Avis --}}
    <div class="card shadow-sm border-0 rounded-4 overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th class="ps-4 text-center">Date</th>
                        <th>Visiteur</th>
                        <th>Agent Évalué</th>
                        <th>Détail Notes</th>
                        <th class="text-center">Score Global</th>
                        <th class="pe-4">Commentaire</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($evaluations as $evaluation)
                        <tr>
                            <td class="ps-4 text-center text-muted small fw-bold">
                                {{ $evaluation->created_at ? $evaluation->created_at->format('d/m/Y') : '—' }}<br>
                                <span class="fw-normal">{{ $evaluation->created_at ? $evaluation->created_at->format('H:i') : '' }}</span>
                            </td>
                            <td>
                                <div class="text-visiteur">{{ $evaluation->visite->visiteur->nom_complet ?? ($evaluation->visite->nom_visiteur ?? 'N/A') }}</div>
                                <small class="text-primary fw-bold">Réf: {{ $evaluation->visite->code_visite ?? $evaluation->visite->reference ?? 'N/A' }}</small>
                            </td>
                            <td>
                                <span class="text-agent"><i class="bi bi-person-badge me-1"></i> {{ $evaluation->agent->name ?? 'Non spécifié' }}</span>
                            </td>
                            <td>
                                <div class="small fw-bold">
                                    <span class="text-muted">Accueil :</span> <span class="text-dark">{{ $evaluation->accueil }}/5</span><br>
                                    <span class="text-muted">Rapidité :</span> <span class="text-dark">{{ $evaluation->rapidite }}/5</span>
                                </div>
                            </td>
                            <td class="text-center">
                                @php
                                    $score = $evaluation->satisfaction_globale;
                                    $badge = $score >= 4 ? 'bg-success' : ($score >= 3 ? 'bg-info' : 'bg-danger');
                                @endphp
                                <span class="badge badge-score rounded-pill shadow-sm {{ $badge }}">
                                    {{ $score }} / 5
                                </span>
                            </td>
                            <td class="pe-4 italic">
                                "{{ $evaluation->commentaire ?? 'Pas de commentaire laissé.' }}"
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">
                                <i class="bi bi-chat-left-dots fs-1 d-block mb-3"></i>
                                <span class="fw-bold">Aucune évaluation ne correspond à votre recherche.</span>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if($evaluations->hasPages())
        <div class="card-footer bg-white py-3 no-print">
            <div class="d-flex justify-content-center">
                {{ $evaluations->appends(request()->input())->links() }}
            </div>
        </div>
        @endif
    </div>
</div>

{{-- Scripts --}}
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
    $(document).ready(function() {
        // Initialisation Select2
        $('#agentSearch').select2({
            placeholder: "🔍 Saisissez le nom d'un agent pour filtrer...",
            allowClear: true,
            width: '100%'
        });

        // Auto-soumission à la sélection
        $('#agentSearch').on('select2:select', function () {
            $('#searchForm').submit();
        });
        
        // Redirection au nettoyage (croix x)
        $('#agentSearch').on('select2:unselect', function () {
            window.location.href = "{{ route('evaluations.index') }}";
        });
    });
</script>
@endsection