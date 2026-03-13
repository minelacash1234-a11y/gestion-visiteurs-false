@extends('layouts.principal')

@section('title', 'Rapport Visites - Périodique')

@section('content') 
<div class="container-fluid py-4">
    
    {{-- 1. BARRE D'OUTILS ET FILTRES (Cachée à l'impression) --}}
    <div class="d-print-none card border-0 shadow-sm rounded-4 mb-4" style="border-left: 5px solid #11663b;">
        <div class="card-body py-3">
            <form id="filterForm" action="{{ route('rapports.visites.periodique') }}" method="GET">
                <div class="d-flex align-items-center flex-wrap gap-2">
                    
                    {{-- BLOC GAUCHE : Type de Rapport --}}
                    <div class="d-flex align-items-center me-2">
                        <label class="fw-bolder me-2 mb-0 text-dark small text-uppercase">Rapport :</label>
                        <select id="reportType" name="report_type" class="form-select form-select-sm fw-black text-success border-2 border-dark rounded-pill shadow-sm" style="width: 210px;">
                            <option value="visites" {{ request('report_type') == 'visites' ? 'selected' : '' }}>📋 REGISTRE VISITES</option>
                            <option value="rendezvous" {{ request('report_type') == 'rendezvous' ? 'selected' : '' }}>📅 REGISTRE RDV</option>
                        </select>
                    </div>

                    {{-- BLOC MILIEU : FILTRES --}}
                    <div class="d-flex align-items-center gap-2 flex-grow-1">
                        <div style="min-width: 180px; flex: 1;">
                            <select name="direction_id" id="selectDirection" class="form-select select2-search">
                                <option value="">Toutes les Directions</option>
                                @foreach($directions as $dir)
                                    <option value="{{ $dir->id }}" {{ request('direction_id') == $dir->id ? 'selected' : '' }}>{{ $dir->nom }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div style="min-width: 180px; flex: 1;">
                            <select name="service_id" id="selectService" class="form-select select2-search">
                                <option value="">Tous les Services</option>
                                @foreach($services as $ser)
                                    <option value="{{ $ser->id }}" {{ request('service_id') == $ser->id ? 'selected' : '' }}>{{ $ser->nom }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div style="min-width: 180px; flex: 1;">
                            <select name="agent_id" id="selectAgent" class="form-select select2-search">
                                <option value="">Tous les Agents</option>
                                @foreach($agents as $agt)
                                    <option value="{{ $agt->id }}" {{ request('agent_id') == $agt->id ? 'selected' : '' }}>{{ $agt->nom_complet }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    {{-- BLOC DROITE : Dates et Actions --}}
                    <div class="d-flex align-items-center gap-2 ms-auto">
                        <div class="d-flex align-items-center gap-1 bg-white p-1 rounded-pill border-2 border-dark shadow-sm">
                            <div class="d-flex align-items-center px-2">
                                <label class="small fw-black me-1 mb-0 text-dark">DU</label>
                                <input type="date" name="date_debut" id="date_debut" class="form-control form-control-sm border-0 bg-transparent fw-bold text-dark" 
                                       value="{{ request('date_debut', $date_debut ?? date('Y-m-d')) }}" style="width: 130px;">
                            </div>
                            <div class="vr bg-dark" style="width: 2px; opacity: 1;"></div>
                            <div class="d-flex align-items-center px-2">
                                <label class="small fw-black me-1 mb-0 text-dark">AU</label>
                                <input type="date" name="date_fin" id="date_fin" class="form-control form-control-sm border-0 bg-transparent fw-bold text-dark" 
                                       value="{{ request('date_fin', $date_fin ?? date('Y-m-d')) }}" style="width: 130px;">
                            </div>
                            <button type="submit" class="btn btn-success btn-sm rounded-pill px-3 fw-bold shadow-sm">
                                <i class="bi bi-funnel-fill"></i>
                            </button>
                        </div>

                        <div class="btn-group shadow-sm rounded-pill overflow-hidden border-2 border-dark">
                            <button type="button" onclick="window.print()" class="btn btn-dark btn-sm px-3" title="Imprimer">
                                <i class="bi bi-printer"></i>
                            </button>
                            <a href="{{ route('rapports.visites.export.excel', request()->all()) }}" class="btn btn-excel-custom btn-sm px-3 fw-bold" title="Exporter Excel">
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
            
            {{-- Entête Style Officiel --}}
            <div class="row mb-5 align-items-center border-bottom border-dark border-3 pb-4 header-print">
                <div class="col-8">
                    <h1 class="fw-black text-dark mb-0 text-uppercase" style="letter-spacing: -1px; font-size: 1.8rem;">Registre Officiel des Visites</h1>
                    <p class="text-dark mb-0 fs-5 fw-bold">Période : <span class="text-success">{{ \Carbon\Carbon::parse($date_debut ?? now())->translatedFormat('d F Y') }} au {{ \Carbon\Carbon::parse($date_fin ?? now())->translatedFormat('d F Y') }}</span></p>
                </div>
                <div class="col-4 text-end text-uppercase">
                    <span class="badge bg-dark px-3 py-2 rounded-3 fw-black mb-2 shadow-sm">DIRECTION SÉCURITÉ</span>
                    <p class="small text-dark fw-black mb-0">FCPB - REGISTRE ACCUEIL</p>
                    <p class="text-muted small fw-bold mt-1">ÉDITÉ LE : {{ date('d/m/Y H:i') }}</p>
                </div>
            </div>

            {{-- 3. CARTES DE SYNTHÈSE (KPIs) --}}
            <div class="row g-3 mb-4 text-center stats-row">
                @php
                    $total = $stats['total'] ?? 0;
                    $terminees = $stats['terminees'] ?? 0;
                    $tauxSortie = ($total > 0) ? round(($terminees / $total) * 100) : 0;
                @endphp
                <div class="col-3">
                    <div class="p-3 border-2 rounded-4 bg-light shadow-sm border-start border-success h-100 kpi-card">
                        <h6 class="text-dark small text-uppercase fw-black mb-1">Total Entrées</h6>
                        <h2 class="fw-black text-dark mb-0" style="font-size: 2.2rem;">{{ $total }}</h2>
                    </div>
                </div>
                <div class="col-3">
                    <div class="p-3 border-2 rounded-4 shadow-sm border-start border-success h-100 kpi-card" style="background-color: #f0fdf4;">
                        <h6 class="text-success small text-uppercase fw-black mb-1">Sorties</h6>
                        <h2 class="fw-black text-success mb-0" style="font-size: 2.2rem;">{{ $terminees }}</h2>
                    </div>
                </div>
                <div class="col-3">
                    <div class="p-3 border-2 rounded-4 shadow-sm border-start border-warning h-100 kpi-card" style="background-color: #fffbeb;">
                        <h6 class="text-warning small text-uppercase fw-black mb-1">Présents</h6>
                        <h2 class="fw-black text-warning mb-0" style="font-size: 2.2rem;">{{ $stats['en_cours'] ?? 0 }}</h2>
                    </div>
                </div>
                <div class="col-3">
                    <div class="p-3 border-2 rounded-4 bg-light shadow-sm border-start border-success h-100 kpi-card">
                        <h6 class="text-dark small text-uppercase fw-black mb-1">Taux de Sortie</h6>
                        <h2 class="fw-black text-success mb-0" style="font-size: 2.2rem;">{{ $tauxSortie }}%</h2>
                    </div>
                </div>
            </div>

            {{-- 4. ANALYSE DES CLASSEMENTS (TOP 5) --}}
            <div class="row g-3 mb-5 tops-row">
                @foreach(['top_directions' => 'Directions', 'top_services' => 'Services', 'top_agents' => 'Agents'] as $key => $title)
                <div class="col-4">
                    <div class="card top-card border-2 border-dark shadow-sm rounded-3 h-100">
                        <div class="card-header bg-dark py-2 border-0">
                            <h6 class="mb-0 fw-bold text-white small text-uppercase"><i class="bi bi-graph-up-arrow text-success me-2"></i>Top {{ $title }}</h6>
                        </div>
                        <div class="card-body p-0">
                            <ul class="list-group list-group-flush">
                                @forelse($stats[$key] ?? [] as $nom => $count)
                                    <li class="list-group-item d-flex justify-content-between align-items-center border-0 px-3 py-2 fw-bold text-dark">
                                        <span class="text-truncate small" style="max-width: 150px;">{{ $nom }}</span>
                                        <span class="badge bg-success rounded-pill px-2">{{ $count }}</span>
                                    </li>
                                @empty
                                    <li class="list-group-item text-center text-muted py-2 small">Aucune donnée</li>
                                @endforelse
                            </ul>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            {{-- 5. TABLEAU DÉTAILLÉ --}}
            <div class="table-responsive">
                <table class="table table-bordered align-middle registry-table">
                    <thead>
                        <tr class="text-uppercase fw-black text-dark">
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
                            <tr>
                                <td class="text-center fw-black text-dark">{{ $loop->iteration }}</td>
                                <td class="text-center">
                                    <span class="d-block fw-black text-dark">{{ $visite->created_at->format('d/m/Y') }}</span>
                                    <span class="fw-black text-success">{{ $visite->created_at->format('H:i') }}</span>
                                </td>
                                <td class="text-center">
                                    @if($visite->heure_sortie || $visite->date_sortie)
                                        <span class="d-block fw-black text-dark">{{ \Carbon\Carbon::parse($visite->date_sortie ?? $visite->updated_at)->format('d/m/Y') }}</span>
                                        <span class="fw-black text-danger">{{ \Carbon\Carbon::parse($visite->heure_sortie ?? $visite->updated_at)->format('H:i') }}</span>
                                    @else
                                        <span class="text-muted fw-bold italic small">En cours...</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="fw-black text-dark text-uppercase fs-6">
                                        {{ optional($visite->visiteur)->nom }} {{ optional($visite->visiteur)->prenom }}
                                    </div>
                                    <small class="fw-bold text-muted">{{ optional($visite->visiteur)->numero_piece ?? 'SANS PIÈCE' }}</small>
                                </td>
                                <td>
                                    <div class="fw-black text-success text-uppercase">{{ optional($visite->visiteur)->entreprise ?? 'PARTICULIER' }}</div>
                                    <div class="text-dark fw-bold" style="max-width: 220px; font-size: 0.8rem; line-height: 1.2;">{{ Str::limit($visite->motif, 60) }}</div>
                                </td>
                                <td class="fw-black text-dark">
                                    {{ optional($visite->agent)->nom_complet ?? 'N/A' }}
                                </td>
                                <td class="text-center p-1">
                                    @php
                                        $isSorti = !empty($visite->heure_sortie) || in_array(strtolower($visite->statut), ['terminee', 'sorti']);
                                    @endphp
                                    <span class="badge-registry-status {{ $isSorti ? 'sorti' : 'present' }}">
                                        {{ $isSorti ? 'SORTI' : 'PRÉSENT' }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5">
                                    <h4 class="text-dark fw-black" style="font-size: 1.1rem !important;">Aucune visite enregistrée pour cette période.</h4>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            {{-- 6. SIGNATURES HARMONISÉES --}}
<div class="row mt-5 d-none d-print-flex justify-content-between">
    <div class="col-5 text-center">
        <p class="fw-black text-uppercase mb-5">Le Chef de Poste</p>
        <div class="mx-auto" style="width: 250px; border-bottom: 2px solid #000;"></div>
    </div>
    <div class="col-5 text-center">
        <p class="fw-black text-uppercase mb-5">La Direction Sécurité</p>
        <div class="mx-auto" style="width: 250px; border-bottom: 2px solid #000;"></div>
    </div>
</div>

<style>
    :root { 
        --fcpb-green-dark: #11663b; 
        --text-black: #000000;
        --border-registry: #dee2e6;
    }
    
    .fw-black { font-weight: 900 !important; }
    .text-success { color: var(--fcpb-green-dark) !important; }
    .bg-success { background-color: var(--fcpb-green-dark) !important; color: #fff !important; }
    .btn-success { background-color: var(--fcpb-green-dark) !important; border-color: var(--fcpb-green-dark) !important; }
    
    .btn-excel-custom {
        background-color: #ffffff !important;
        color: var(--fcpb-green-dark) !important;
        border-color: var(--fcpb-green-dark) !important;
    }

    .registry-table { border-collapse: collapse !important; width: 100% !important; }
    .registry-table th, .registry-table td { border: 1px solid var(--border-registry) !important; padding: 12px 8px !important; }
    .registry-table thead th { color: #000000 !important; font-size: 0.8rem; background-color: #f8f9fa !important; }

    .badge-registry-status {
        display: block; padding: 6px 4px; font-weight: 900; font-size: 0.7rem;
        border: 1.5px solid; border-radius: 4px; text-align: center;
    }
    .badge-registry-status.sorti { color: #11663b; border-color: #11663b; }
    .badge-registry-status.present { color: #f59e0b; border-color: #f59e0b; }

    .select2-container--bootstrap-5 .select2-selection {
        font-weight: 800 !important; border: 2px solid #343a40 !important;
        border-radius: 50px !important; height: 40px !important;
    }

    @media print {
        @page { size: landscape; margin: 0.8cm; }
        body * { visibility: hidden; }
        #printableArea, #printableArea * { visibility: visible; }
        #printableArea { 
            position: absolute; left: 0; top: 0; width: 100% !important; 
            border: none !important; box-shadow: none !important; border-radius: 0 !important;
            background-color: white !important; -webkit-print-color-adjust: exact;
        }
        .d-print-none { display: none !important; }
        .kpi-card, .top-card { box-shadow: none !important; border: 1px solid #000 !important; }
        .stats-row, .tops-row { display: flex !important; flex-wrap: nowrap !important; }
        .stats-row > div { flex: 0 0 25% !important; }
        .tops-row > div { flex: 0 0 33.33% !important; }
    }
</style>

@push('scripts')
<script>
$(document).ready(function() {
    $('.select2-search').each(function() {
        $(this).select2({
            theme: 'bootstrap-5',
            width: '100%',
            allowClear: true,
            placeholder: $(this).find('option[value=""]').text()
        });
    });

    $('#reportType').on('change', function() {
        const type = $(this).val();
        let url = (type === 'rendezvous') ? "{{ route('rapports.rendez_vous.periodique') }}" : "{{ route('rapports.visites.periodique') }}";
        $('#filterForm').attr('action', url).submit();
    });
});
</script>
@endpush
@endsection