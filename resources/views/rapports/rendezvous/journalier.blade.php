@extends('layouts.principal')

@section('title', 'Rapport RDV - Périodique')

@section('content')
<div class="container-fluid py-4">
    
    {{-- 1. BARRE D'OUTILS ET FILTRES --}}
    <div class="d-print-none card border-0 shadow-sm rounded-4 mb-4" style="border-left: 5px solid #198754;">
        <div class="card-body py-3">
            <form id="filterForm" action="{{ route('rapports.rendez_vous.periodique') }}" method="GET">
                <div class="d-flex align-items-center flex-wrap gap-2">
                    
                    {{-- BLOC GAUCHE : Type de Rapport --}}
                    <div class="d-flex align-items-center me-2">
                        <label class="fw-bold me-2 mb-0 text-dark small text-uppercase">Rapport :</label>
                        <select id="reportType" class="form-select form-select-sm fw-bold text-success border-success-subtle rounded-pill shadow-sm" style="width: 190px;">
                            <option value="visites">📋 REGISTRE VISITES</option>
                            <option value="rendezvous" selected>📅 REGISTRE RDV</option>
                        </select>
                    </div>

                    {{-- BLOC MILIEU : Filtres Hiérarchiques --}}
                    <div class="d-flex align-items-center gap-2 flex-grow-1">
                        <div style="min-width: 160px; flex: 1;">
                            <select name="direction_id" id="selectDirection" class="form-select select2-search">
                                <option value="">Toutes les Directions</option>
                                @foreach($directions as $dir)
                                    <option value="{{ $dir->id }}" {{ request('direction_id') == $dir->id ? 'selected' : '' }}>{{ $dir->nom }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div style="min-width: 160px; flex: 1;">
                            <select name="service_id" id="selectService" class="form-select select2-search">
                                <option value="">Tous les Services</option>
                                @foreach($services as $ser)
                                    <option value="{{ $ser->id }}" {{ request('service_id') == $ser->id ? 'selected' : '' }}>{{ $ser->nom }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div style="min-width: 160px; flex: 1;">
                            <select name="agent_id" id="selectAgent" class="form-select select2-search">
                                <option value="">Tous les Agents</option>
                                @foreach($agents as $agt)
                                    <option value="{{ $agt->id }}" {{ request('agent_id') == $agt->id ? 'selected' : '' }}>
                                        {{ $agt->nom }} {{ $agt->prenom }}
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
                                       value="{{ $date_debut }}" style="width: 120px;">
                            </div>
                            <div class="vr"></div>
                            <div class="d-flex align-items-center px-2">
                                <label class="small fw-bold me-1 mb-0 text-muted">AU</label>
                                <input type="date" name="date_fin" id="date_fin" class="form-control form-control-sm border-0 bg-transparent fw-bold" 
                                       value="{{ $date_fin }}" style="width: 120px;">
                            </div>
                            <button type="submit" class="btn btn-success btn-sm rounded-pill px-3 fw-bold">
                                <i class="bi bi-funnel-fill"></i>
                            </button>
                        </div>

                        <div class="btn-group shadow-sm rounded-pill overflow-hidden">
                            <button type="button" onclick="window.print()" class="btn btn-dark btn-sm px-3">
                                <i class="bi bi-printer"></i>
                            </button>
                            {{-- CORRECTION ICI : Nom de route correct --}}
                            <a href="{{ route('rapports.rendez_vous.export.excel', request()->all()) }}" class="btn btn-outline-success btn-sm px-3 bg-white">
                                <i class="bi bi-file-earmark-excel"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- 2. ZONE DU RAPPORT --}}
    <div id="printableArea" class="card border-0 shadow-lg rounded-4 overflow-hidden bg-white">
        <div class="card-body p-4 p-md-5">
            
            {{-- Entête --}}
            <div class="row mb-5 align-items-center border-bottom border-success border-2 pb-4">
                <div class="col-8">
                    <h1 class="fw-bold text-dark mb-0 text-uppercase" style="letter-spacing: -0.5px; font-size: 1.6rem;">Registre des Rendez-vous</h1>
                    <p class="text-muted mb-0 fs-5">Période : <span class="text-success fw-bold">{{ \Carbon\Carbon::parse($date_debut)->translatedFormat('d F Y') }} au {{ \Carbon\Carbon::parse($date_fin)->translatedFormat('d F Y') }}</span></p>
                </div>
                <div class="col-4 text-end">
                    <span class="badge bg-success px-3 py-2 rounded-3 text-uppercase fw-bold mb-2">DIRECTION SÉCURITÉ</span>
                    <p class="small text-dark fw-bold mb-0 text-uppercase">FCPB - Service Accueil</p>
                </div>
            </div>

            {{-- 3. KPIs --}}
            <div class="row g-3 mb-4 text-center">
                <div class="col-6 col-md-3">
                    <div class="p-3 border rounded-4 bg-light shadow-sm border-start border-4 border-success">
                        <h6 class="text-muted small text-uppercase fw-bold">Total RDV</h6>
                        <h2 class="fw-bold text-dark mb-0">{{ $rendezVous->count() }}</h2>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="p-3 border rounded-4 shadow-sm border-start border-4 border-success" style="background-color: #f0fdf4;">
                        <h6 class="text-success small text-uppercase fw-bold">Honorés</h6>
                        <h2 class="fw-bold text-success mb-0">{{ $stats['confirmes'] ?? 0 }}</h2>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="p-3 border rounded-4 shadow-sm border-start border-4 border-warning" style="background-color: #fffbeb;">
                        <h6 class="text-warning small text-uppercase fw-bold">En attente</h6>
                        <h2 class="fw-bold text-warning mb-0">{{ $stats['en_attente'] ?? 0 }}</h2>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="p-3 border rounded-4 shadow-sm border-start border-4 border-danger" style="background-color: #fef2f2;">
                        <h6 class="text-danger small text-uppercase fw-bold">Annulés</h6>
                        <h2 class="fw-bold text-danger mb-0">{{ $stats['annules'] ?? 0 }}</h2>
                    </div>
                </div>
            </div>

            {{-- 4. TABLEAU --}}
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="bg-light">
                        <tr class="text-uppercase small fw-bolder text-dark">
                            <th class="py-3 text-center" style="width: 50px;">N°</th>
                            <th class="py-3 text-center">Date & Heure</th>
                            <th class="py-3">Visiteur</th>
                            <th class="py-3">Société / Objet</th>
                            <th class="py-3">Hôte (Agent)</th>
                            <th class="py-3 text-center">Statut</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($rendezVous as $rdv)
                            <tr class="border-bottom">
                                <td class="text-center fw-bold text-muted small">{{ $loop->iteration }}</td>
                                <td class="text-center">
                                    <span class="d-block small fw-bold">{{ \Carbon\Carbon::parse($rdv->date_rdv)->format('d/m/Y') }}</span>
                                    <span class="text-success small fw-bold">{{ $rdv->heure_debut ? \Carbon\Carbon::parse($rdv->heure_debut)->format('H:i') : '--:--' }}</span>
                                </td>
                                <td>
                                    <div class="fw-bold text-dark text-uppercase x-small">{{ $rdv->visiteur->nom ?? 'N/A' }} {{ $rdv->visiteur->prenom ?? '' }}</div>
                                    <small class="text-muted"><i class="bi bi-telephone me-1"></i>{{ $rdv->visiteur->telephone ?? '---' }}</small>
                                </td>
                                <td>
                                    <div class="x-small fw-bold text-success text-uppercase">{{ $rdv->visiteur->entreprise ?? 'PARTICULIER' }}</div>
                                    <div class="x-small text-muted text-wrap" style="max-width: 200px;">{{ Str::limit($rdv->objet, 50) }}</div>
                                </td>
                                <td class="x-small fw-bold">
                                    {{ $rdv->agent->nom ?? 'N/A' }} {{ $rdv->agent->prenom ?? '' }}
                                    <div class="text-muted" style="font-size: 0.65rem;">{{ $rdv->agent->service->nom ?? '' }}</div>
                                </td>
                                <td class="text-center">
                                    @php
                                        $st = strtolower($rdv->statut ?? '');
                                        $color = match(true) {
                                            str_contains($st, 'conf'), str_contains($st, 'hon') => 'success',
                                            str_contains($st, 'att'), str_contains($st, 'plan') => 'warning',
                                            str_contains($st, 'ann'), str_contains($st, 'ref') => 'danger',
                                            default => 'secondary'
                                        };
                                    @endphp
                                    <span class="badge rounded-pill bg-{{ $color }} {{ $color == 'warning' ? 'text-dark' : '' }} px-2 py-1 w-100" style="font-size: 0.65rem;">
                                        {{ strtoupper($rdv->statut ?? 'ATTENTE') }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="text-center py-5 text-muted fw-bold">Aucun résultat.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    // Initialisation Select2
    if ($.fn.select2) {
        $('.select2-search').select2({ theme: 'bootstrap-5', width: '100%', placeholder: 'Filtrer...' });
    }

    // --- FILTRAGE DYNAMIQUE AJAX ---
    $('#selectDirection').on('change', function() {
        let dirId = $(this).val();
        $('#selectService').html('<option value="">Chargement...</option>');
        if(dirId) {
            $.get(`/rapports/get-services/${dirId}`, function(data) {
                let options = '<option value="">Tous les Services</option>';
                data.forEach(s => options += `<option value="${s.id}">${s.nom}</option>`);
                $('#selectService').html(options);
                $('#selectAgent').html('<option value="">Tous les Agents</option>');
            });
        }
    });

    $('#selectService').on('change', function() {
        let serId = $(this).val();
        if(serId) {
            $.get(`/rapports/get-agents/${serId}`, function(data) {
                let options = '<option value="">Tous les Agents</option>';
                data.forEach(a => options += `<option value="${a.id}">${a.nom} ${a.prenom}</option>`);
                $('#selectAgent').html(options);
            });
        }
    });

    // --- BASCULEMENT DE RAPPORT ---
    $('#reportType').on('change', function() {
        const type = $(this).val();
        const debut = $('#date_debut').val();
        const fin = $('#date_fin').val();
        
        let url = (type === 'visites') 
            ? "{{ route('rapports.visites.periodique') }}" 
            : "{{ route('rapports.rendez_vous.periodique') }}";

        window.location.href = `${url}?date_debut=${debut}&date_fin=${fin}`;
    });
});
</script>

<style>
    .x-small { font-size: 0.75rem !important; }
    .table td, .table th { padding: 0.75rem; }
    @media print {
        @page { size: landscape; }
        .d-print-none { display: none !important; }
    }
</style>
@endsection