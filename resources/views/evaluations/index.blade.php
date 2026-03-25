@extends('layouts.principal')

@section('title', 'Analyses de Satisfaction')

@section('contenu')
{{-- Select2 Local --}}
<link href="{{ asset('vendor/select2/css/select2.min.css') }}" rel="stylesheet" />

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
    
    /* Style Select2 */
    .select2-container--default .select2-selection--single {
        height: 50px !important;
        background-color: #ffffff !important;
        border: 2px solid #e9ecef !important;
        border-radius: 10px !important;
        display: flex;
        align-items: center;
        font-size: 1.1rem;
    }

    /* Cartes de Statistiques - Couleurs Jolies et Modernes */
    .card-stats {
        border-radius: 20px;
        border: none;
        transition: transform 0.3s ease;
        color: white !important;
        box-shadow: 0 8px 15px rgba(0,0,0,0.1);
    }
    .card-stats:hover { transform: translateY(-5px); }
    .card-stats h2 { font-size: 2.3rem; font-weight: 800; }
    .card-stats h6 { font-weight: 700; letter-spacing: 0.5px; color: rgba(255,255,255,0.9); }
    
    /* Nouveaux Dégradés */
    .bg-stat-total { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); } /* Indigo Royal */
    .bg-stat-accueil { background: linear-gradient(135deg, #00b09b 0%, #96c93d 100%); } /* Vert Émeraude */
    .bg-stat-rapidite { background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); } /* Rose/Corail Vibrant */
    .bg-stat-globale { background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); } /* Bleu Océan */

    /* Tableau */
    .table thead th {
        background-color: #f8f9fa;
        text-transform: uppercase;
        font-size: 0.85rem;
        font-weight: 700;
        color: #198754; 
        padding: 15px;
        border-bottom: 2px solid #28a745;
    }
    .text-agent { color: #198754; font-weight: 700; }
    .text-visiteur { font-weight: 700; color: #212529; }
    .comment-text { color: #495057; font-style: italic; }
    .label-detail { font-size: 0.8rem; color: #6c757d; text-transform: uppercase; letter-spacing: 0.5px; }
</style>

<div class="container-fluid py-4">
    {{-- En-tête --}}
    <div class="d-flex justify-content-between align-items-center mb-4 no-print">
        <div>
            <h2 class="mb-0 text-dark fw-bold">
                <i class="bi bi-graph-up-arrow me-2 text-success"></i>Analyses de Satisfaction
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

    {{-- Filtre --}}
    <div class="card shadow-sm border-0 mb-4 filter-section">
        <div class="card-body bg-light rounded-3 border-start border-success border-4">
            <form action="{{ route('evaluations.index') }}" method="GET" id="searchForm" class="row align-items-end g-3">
                <div class="col-md-9">
                    <label class="form-label small fw-bold text-muted text-uppercase">Filtrer par Agent Responsable</label>
                    <select name="agent_id" id="agentSearch" class="form-control">
                        <option value=""></option> 
                        @foreach($agents as $agent)
                            <option value="{{ $agent->id }}" {{ request('agent_id') == $agent->id ? 'selected' : '' }}>
                                {{ strtoupper($agent->nom_complet ?? $agent->name) }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    @if(request('agent_id'))
                        <a href="{{ route('evaluations.index') }}" class="btn btn-secondary w-100 py-2">Réinitialiser</a>
                    @else
                        <button type="submit" class="btn btn-success w-100 py-2 fw-bold">Appliquer</button>
                    @endif
                </div>
            </form>
        </div>
    </div>

    {{-- Cartes de Statistiques --}}
    <div class="row g-4 mb-5">
        <div class="col-md-3">
            <div class="card card-stats bg-stat-total h-100">
                <div class="card-body text-center py-4">
                    <h6 class="text-uppercase mb-2">Total Avis</h6>
                    <h2 class="mb-0">{{ $stats['total_avis'] ?? 0 }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card card-stats bg-stat-accueil h-100">
                <div class="card-body text-center py-4">
                    <h6 class="text-uppercase mb-2">Moyenne Accueil</h6>
                    <h2 class="mb-0">{{ number_format($stats['avg_accueil'] ?? 0, 1) }}<small class="fs-5">/5</small></h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card card-stats bg-stat-rapidite h-100">
                <div class="card-body text-center py-4">
                    <h6 class="text-uppercase mb-2">Moyenne Rapidité</h6>
                    <h2 class="mb-0">{{ number_format($stats['avg_rapidite'] ?? 0, 1) }}<small class="fs-5">/5</small></h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card card-stats bg-stat-globale h-100">
                <div class="card-body text-center py-4">
                    <h6 class="text-uppercase mb-2">Satisfaction Globale</h6>
                    <h2 class="mb-0">{{ number_format($stats['avg_satisfaction'] ?? 0, 1) }}<small class="fs-5">/5</small></h2>
                </div>
            </div>
        </div>
    </div>

    {{-- Tableau --}}
    <div class="card shadow-sm border-0 rounded-4 overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th class="ps-4 text-center">Date</th>
                        <th>Visiteur</th>
                        <th>Agent Évalué</th>
                        <th>Détail des Notes</th>
                        <th class="text-center">Score Global</th>
                        <th>Commentaire</th>
                        <th class="text-center no-print">Actions</th>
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
                                <div class="text-visiteur">{{ $evaluation->visite->visiteur->nom_complet ?? 'Visiteur' }}</div>
                                <small class="text-success fw-bold">VST-{{ $evaluation->visite_id }}</small>
                            </td>
                            <td>
                                <span class="text-agent">
                                    <i class="bi bi-person-badge me-1"></i> 
                                    {{ $evaluation->agent->nom_complet ?? ($evaluation->agent->name ?? 'N/A') }}
                                </span>
                            </td>
                            <td>
                                <div class="small">
                                    <span class="label-detail">Accueil :</span> <span class="fw-bold">{{ $evaluation->accueil }}/5</span><br>
                                    <span class="label-detail">Rapidité :</span> <span class="fw-bold">{{ $evaluation->rapidite }}/5</span>
                                </div>
                            </td>
                            <td class="text-center">
                                @php
                                    $score = $evaluation->satisfaction_globale;
                                    $badge = $score >= 4 ? 'bg-success' : ($score >= 3 ? 'bg-warning text-dark' : 'bg-danger');
                                @endphp
                                <span class="badge badge-score rounded-pill shadow-sm {{ $badge }}">
                                    {{ $score }} / 5
                                </span>
                            </td>
                            <td class="comment-text" style="max-width: 250px;">
                                {{ $evaluation->commentaire ?? 'Aucun commentaire' }}
                            </td>
                            <td class="text-center no-print">
                                <div class="btn-group">
                                    <a href="{{ route('visites.show', $evaluation->visite_id) }}" class="btn btn-sm btn-outline-success">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <form action="{{ route('evaluations.destroy', $evaluation->id) }}" method="POST" onsubmit="return confirm('Supprimer cet avis ?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger ms-1">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">
                                <i class="bi bi-chat-left-dots fs-1 d-block mb-3"></i>
                                <span class="fw-bold">Aucune évaluation disponible.</span>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if($evaluations->hasPages())
        <div class="card-footer bg-white py-3 no-print">
            <div class="d-flex justify-content-center">
                {{ $evaluations->links() }}
            </div>
        </div>
        @endif
    </div>
</div>

{{-- Scripts --}}
<script src="{{ asset('vendor/jquery/jquery.min.js') }}"></script>
<script src="{{ asset('vendor/select2/js/select2.min.js') }}"></script>

<script>
    $(document).ready(function() {
        $('#agentSearch').select2({
            placeholder: "🔍 Filtrer par agent...",
            allowClear: true,
            width: '100%'
        });

        $('#agentSearch').on('change', function () {
            $('#searchForm').submit();
        });
    });
</script>
@endsection