@extends('layouts.principal')

@section('title', 'Rapport Visites - Périodique')

@section('content') 
<div class="container-fluid py-4">
    
    {{-- 1. BARRE D'OUTILS ET FILTRES (Cachée à l'impression) --}}
    <div class="d-print-none card border-0 shadow-sm rounded-4 mb-4" style="border-left: 5px solid #198754;">
        <div class="card-body py-3">
            <form id="filterForm" action="{{ route('rapports.visites.periodique') }}" method="GET">
                <div class="d-flex align-items-center flex-wrap gap-2">
                    
                    {{-- BLOC GAUCHE : Type de Rapport --}}
                    <div class="d-flex align-items-center me-2">
                        <label class="fw-bold me-2 mb-0 text-dark small text-uppercase">Rapport :</label>
                        <select id="reportType" class="form-select form-select-sm fw-bold text-success border-success-subtle rounded-pill" style="width: 180px;">
                            <option value="visites" selected>📋 REGISTRE VISITES</option>
                            <option value="rendezvous">📅 REGISTRE RDV</option>
                        </select>
                    </div>

                    {{-- BLOC MILIEU : FILTRES AVEC RECHERCHE (Select2) --}}
                    <div class="d-flex align-items-center gap-2 flex-grow-1">
                        <div style="min-width: 150px; flex: 1;">
                            <select name="direction_id" id="selectDirection" class="form-select select2-search">
                                <option value="">Toutes les Directions</option>
                                @foreach($directions as $dir)
                                    {{-- CORRECTION : On utilise $dir->nom (le nom défini dans le modèle Direction) --}}
                                    <option value="{{ $dir->id }}" {{ request('direction_id') == $dir->id ? 'selected' : '' }}>
                                        {{ $dir->nom }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div style="min-width: 150px; flex: 1;">
                            <select name="service_id" id="selectService" class="form-select select2-search">
                                <option value="">Tous les Services</option>
                                @foreach($services as $ser)
                                    {{-- CORRECTION : On utilise $ser->nom --}}
                                    <option value="{{ $ser->id }}" {{ request('service_id') == $ser->id ? 'selected' : '' }}>
                                        {{ $ser->nom }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div style="min-width: 150px; flex: 1;">
                            <select name="agent_id" id="selectAgent" class="form-select select2-search">
                                <option value="">Tous les Agents</option>
                                @foreach($agents as $agt)
                                    <option value="{{ $agt->id }}" {{ request('agent_id') == $agt->id ? 'selected' : '' }}>
                                        {{ $agt->nom_complet }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    {{-- BLOC DROITE : Dates et Actions --}}
                    <div class="d-flex align-items-center gap-2 ms-auto">
                        <div class="d-flex align-items-center gap-1 bg-light p-1 rounded-pill border border-success-subtle shadow-sm">
                            <div class="d-flex align-items-center px-2">
                                <label class="small fw-bold me-1 mb-0 text-muted">DU</label>
                                <input type="date" name="date_debut" id="date_debut" class="form-control form-control-sm border-0 bg-transparent fw-bold" 
                                       value="{{ $date_debut ?? date('Y-m-d') }}" style="width: 110px;">
                            </div>
                            <div class="vr"></div>
                            <div class="d-flex align-items-center px-2">
                                <label class="small fw-bold me-1 mb-0 text-muted">AU</label>
                                <input type="date" name="date_fin" id="date_fin" class="form-control form-control-sm border-0 bg-transparent fw-bold" 
                                       value="{{ $date_fin ?? date('Y-m-d') }}" style="width: 110px;">
                            </div>
                            <button type="submit" class="btn btn-success btn-sm rounded-pill px-3 fw-bold">
                                <i class="bi bi-funnel-fill"></i>
                            </button>
                        </div>

                        <div class="btn-group shadow-sm rounded-pill overflow-hidden">
                            <button type="button" onclick="window.print()" class="btn btn-dark btn-sm px-3">
                                <i class="bi bi-printer"></i>
                            </button>
                            <a href="{{ route('rapports.visites.export.excel', request()->all()) }}" class="btn btn-outline-success btn-sm px-3 bg-white">
                                <i class="bi bi-file-earmark-excel"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- 2. ZONE DU RAPPORT (Imprimable) --}}
    <div id="printableArea" class="card border-0 shadow-lg rounded-4 overflow-hidden bg-white">
        <div class="card-body p-4 p-md-5">
            
            {{-- Entête --}}
            <div class="row mb-5 align-items-center border-bottom border-success border-2 pb-4">
                <div class="col-8">
                    <h1 class="fw-bold text-dark mb-0 text-uppercase" style="letter-spacing: -0.5px; font-size: 1.6rem;">Registre Officiel des Visites</h1>
                    <p class="text-muted mb-0 fs-5">Période : <span class="text-success fw-bold">{{ \Carbon\Carbon::parse($date_debut)->translatedFormat('d F Y') }} au {{ \Carbon\Carbon::parse($date_fin)->translatedFormat('d F Y') }}</span></p>
                </div>
                <div class="col-4 text-end text-uppercase">
                    <span class="badge bg-success px-3 py-2 rounded-3 fw-bold mb-2">DIRECTION SÉCURITÉ</span>
                    <p class="small text-dark fw-bold mb-0">FCPB - REGISTRE ACCUEIL</p>
                </div>
            </div>

            {{-- 3. CARTES DE SYNTHÈSE (KPIs) --}}
            <div class="row g-3 mb-4 text-center d-print-flex">
                @php
                    $total = $stats['total'] ?? 0;
                    $tauxSortie = ($total > 0) ? round(($stats['terminees'] / $total) * 100) : 0;
                @endphp
                <div class="col-6 col-md-3">
                    <div class="p-3 border rounded-4 bg-light shadow-sm border-start border-4 border-success">
                        <h6 class="text-muted small text-uppercase fw-bold">Total Entrées</h6>
                        <h2 class="fw-bold text-dark mb-0">{{ $total }}</h2>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="p-3 border rounded-4 shadow-sm border-start border-4 border-success" style="background-color: #f0fdf4;">
                        <h6 class="text-success small text-uppercase fw-bold">Sorties</h6>
                        <h2 class="fw-bold text-success mb-0">{{ $stats['terminees'] ?? 0 }}</h2>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="p-3 border rounded-4 shadow-sm border-start border-4 border-warning" style="background-color: #fffbeb;">
                        <h6 class="text-warning small text-uppercase fw-bold">Présents</h6>
                        <h2 class="fw-bold text-warning mb-0">{{ $stats['en_cours'] ?? 0 }}</h2>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="p-3 border rounded-4 bg-light shadow-sm border-start border-4 border-success">
                        <h6 class="text-muted small text-uppercase fw-bold">Taux de Sortie</h6>
                        <h2 class="fw-bold text-success mb-0">{{ $tauxSortie }}%</h2>
                    </div>
                </div>
            </div>

            {{-- 4. ANALYSE DES CLASSEMENTS (TOP 5) --}}
            <div class="row g-3 mb-5 d-print-flex">
                @foreach(['top_directions' => 'Directions', 'top_services' => 'Services', 'top_agents' => 'Hôtes'] as $key => $title)
                <div class="col-md-4">
                    <div class="card border border-light-subtle shadow-sm rounded-3">
                        <div class="card-header bg-light py-2 border-0">
                            <h6 class="mb-0 fw-bold text-dark small text-uppercase"><i class="bi bi-graph-up-arrow text-success me-2"></i>Top {{ $title }}</h6>
                        </div>
                        <div class="card-body p-0">
                            <ul class="list-group list-group-flush small">
                                @forelse($stats[$key] ?? [] as $nom => $count)
                                    <li class="list-group-item d-flex justify-content-between align-items-center border-0 px-3 py-2">
                                        <span class="text-truncate" style="max-width: 180px;">{{ $nom }}</span>
                                        <span class="badge bg-success-subtle text-success rounded-pill px-2">{{ $count }}</span>
                                    </li>
                                @empty
                                    <li class="list-group-item text-center text-muted py-2 small">Aucune donnée sur cette période</li>
                                @endforelse
                            </ul>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            {{-- 5. TABLEAU DÉTAILLÉ --}}
            <div class="table-responsive">
                <table class="table table-hover align-middle border-top border-success-subtle">
                    <thead style="background-color: #f8fff9;">
                        <tr class="text-uppercase small fw-bolder text-dark border-bottom">
                            <th class="py-3 text-center" style="width: 50px;">N°</th>
                            <th class="py-3 text-center" style="width: 110px;">Arrivée</th>
                            <th class="py-3 text-center" style="width: 110px;">Sortie</th>
                            <th class="py-3">Visiteur</th>
                            <th class="py-3">Société / Motif</th>
                            <th class="py-3">Hôte (Agent)</th>
                            <th class="py-3 text-center" style="width: 100px;">Statut</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($data as $visite)
                            <tr class="border-bottom">
                                <td class="text-center fw-bold text-muted small">{{ $loop->iteration }}</td>
                                <td class="text-center">
                                    <span class="d-block small fw-bold text-dark">{{ $visite->created_at->format('d/m/Y') }}</span>
                                    <span class="fw-bold text-success small">{{ $visite->created_at->format('H:i') }}</span>
                                </td>
                                <td class="text-center">
                                    @if($visite->heure_sortie || $visite->date_sortie)
                                        <span class="d-block small fw-bold text-dark">{{ \Carbon\Carbon::parse($visite->date_sortie ?? $visite->updated_at)->format('d/m/Y') }}</span>
                                        <span class="fw-bold text-danger small">{{ \Carbon\Carbon::parse($visite->heure_sortie ?? $visite->updated_at)->format('H:i') }}</span>
                                    @else
                                        <span class="text-muted small">-- : --</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="fw-bold text-dark text-uppercase x-small text-truncate">
                                        {{ optional($visite->visiteur)->nom }} {{ optional($visite->visiteur)->prenom }}
                                    </div>
                                    <small class="text-muted x-small">{{ optional($visite->visiteur)->numero_piece ?? 'SANS PIÈCE' }}</small>
                                </td>
                                <td>
                                    <div class="x-small fw-bold text-success text-uppercase">{{ optional($visite->visiteur)->entreprise ?? 'PARTICULIER' }}</div>
                                    <div class="x-small text-muted text-wrap" style="max-width: 180px; font-size: 0.65rem; line-height: 1.1;">{{ Str::limit($visite->motif, 40) }}</div>
                                </td>
                                <td class="x-small fw-bold text-dark">
                                    {{ optional($visite->agent)->nom_complet ?? 'N/A' }}
                                </td>
                                <td class="text-center">
                                    @php
                                        $isSorti = !empty($visite->heure_sortie) || in_array(strtolower($visite->statut), ['terminee', 'sorti']);
                                    @endphp
                                    <span class="badge rounded-pill {{ $isSorti ? 'bg-success text-white' : 'bg-warning text-dark' }} px-2 py-1 w-100 border-0" style="font-size: 0.6rem; font-weight: 800;">
                                        {{ $isSorti ? 'SORTI' : 'PRÉSENT' }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5">
                                    <p class="text-dark mt-3 fw-bold">Aucune visite enregistrée pour cette période.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            {{-- 6. SIGNATURES --}}
            <div class="row mt-5 d-none d-print-flex">
                <div class="col-6 text-center">
                    <p class="small fw-bold text-uppercase border-bottom d-inline-block px-4">Le Chef de Poste</p>
                </div>
                <div class="col-6 text-center">
                    <p class="small fw-bold text-uppercase border-bottom d-inline-block px-4">La Direction Sécurité</p>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- SCRIPTS --}}
<script>
$(document).ready(function() {
    // Select2 Initialisation
    $('.select2-search').select2({
        theme: 'bootstrap-5',
        width: '100%',
        placeholder: 'Rechercher...',
        allowClear: true
    });

    // Navigation dynamique entre Visites et RDV
    $('#reportType').on('change', function() {
        const type = $(this).val();
        const d1 = $('#date_debut').val();
        const d2 = $('#date_fin').val();
        let url = (type === 'rendezvous') ? "{{ route('rapports.rendez_vous.periodique') }}" : "{{ route('rapports.visites.periodique') }}";
        window.location.href = `${url}?date_debut=${d1}&date_fin=${d2}`;
    });
});
</script>

<style>
    :root { --fcpb-green: #198754; }
    .text-success { color: var(--fcpb-green) !important; }
    .btn-success { background-color: var(--fcpb-green) !important; border-color: var(--fcpb-green) !important; }
    .bg-success { background-color: var(--fcpb-green) !important; }
    .bg-success-subtle { background-color: #d1e7dd !important; }
    .border-success-subtle { border-color: #badbcc !important; }
    .x-small { font-size: 0.75rem !important; }

    .select2-container--bootstrap-5 .select2-selection {
        font-size: 0.75rem !important;
        border-radius: 50px !important;
        padding-left: 10px;
        background-color: #f8f9fa;
    }

    .table td { padding: 8px 6px !important; color: #000 !important; }
    
    @media print {
        @page { size: landscape; margin: 0.5cm; }
        body * { visibility: hidden; }
        #printableArea, #printableArea * { visibility: visible; }
        #printableArea { position: absolute; left: 0; top: 0; width: 100% !important; box-shadow: none !important; }
        .d-print-none { display: none !important; }
        .d-print-flex { display: flex !important; }
    }
</style>
@endsection