@extends('layouts.principal')

@section('title', 'Rapport RDV - Périodique')

@section('content')
<div id="main-report-container" class="container-fluid py-4">
    
    {{-- 1. BARRE D'OUTILS ET FILTRES - Masquée à l'impression --}}
    <div class="d-print-none card border-0 shadow-sm rounded-4 mb-4" style="border-left: 5px solid #11663b;">
        <div class="card-body py-3">
            <form id="filterForm" action="{{ route('rapports.rendez_vous.periodique') }}" method="GET">
                <div class="d-flex align-items-center flex-wrap gap-2">
                    
                    <div class="d-flex align-items-center me-2">
                        <label class="fw-black me-2 mb-0 text-dark small text-uppercase">Rapport :</label>
                        <select id="reportType" name="report_type" class="form-select form-select-sm fw-black text-success border-2 border-dark rounded-pill shadow-sm" style="width: 210px;">
                            <option value="visites" {{ request('report_type') == 'visites' ? 'selected' : '' }}>📋 REGISTRE VISITES</option>
                            <option value="rendezvous" {{ request('report_type') == 'rendezvous' ? 'selected' : '' }}>📅 REGISTRE RDV</option>
                        </select>
                    </div>

                    <div class="d-flex align-items-center gap-2 flex-grow-1">
                        <div style="min-width: 150px; flex: 1;">
                            <select name="direction_id" class="form-select select2-search">
                                <option value="">Toutes les Directions</option>
                                @foreach($directions as $dir)
                                    <option value="{{ $dir->id }}" {{ request('direction_id') == $dir->id ? 'selected' : '' }}>{{ $dir->nom }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div style="min-width: 150px; flex: 1;">
                            <select name="service_id" class="form-select select2-search">
                                <option value="">Tous les Services</option>
                                @foreach($services as $ser)
                                    <option value="{{ $ser->id }}" {{ request('service_id') == $ser->id ? 'selected' : '' }}>{{ $ser->nom }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div style="min-width: 150px; flex: 1;">
                            <select name="agent_id" class="form-select select2-search">
                                <option value="">Tous les Agents</option>
                                @foreach($agents as $agt)
                                    <option value="{{ $agt->id }}" {{ request('agent_id') == $agt->id ? 'selected' : '' }}>
                                        {{ $agt->nom_complet ?? $agt->nom }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="d-flex align-items-center gap-2 ms-auto">
                        <div class="d-flex align-items-center gap-1 bg-white p-1 rounded-pill border-2 border-dark shadow-sm">
                            <div class="d-flex align-items-center px-2">
                                <label class="small fw-black me-1 mb-0 text-dark">DU</label>
                                <input type="date" name="date_debut" class="form-control form-control-sm border-0 bg-transparent fw-bold text-dark" value="{{ $date_debut }}" style="width: 130px;">
                            </div>
                            <div class="vr bg-dark" style="width: 2px; opacity: 1;"></div>
                            <div class="d-flex align-items-center px-2">
                                <label class="small fw-black me-1 mb-0 text-dark">AU</label>
                                <input type="date" name="date_fin" class="form-control form-control-sm border-0 bg-transparent fw-bold text-dark" value="{{ $date_fin }}" style="width: 130px;">
                            </div>
                            <button type="submit" class="btn btn-success btn-sm rounded-pill px-3 fw-bold shadow-sm">
                                <i class="bi bi-funnel-fill"></i>
                            </button>
                        </div>

                        <div class="btn-group shadow-sm rounded-pill overflow-hidden border-2 border-dark">
                            <button type="button" onclick="window.print()" class="btn btn-dark btn-sm px-3"><i class="bi bi-printer"></i></button>
                            <a href="{{ route('rapports.rendez_vous.export.excel', request()->all()) }}" class="btn btn-excel-custom btn-sm px-3 fw-bold">
                                <i class="bi bi-file-earmark-excel"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- 2. ZONE D'IMPRESSION --}}
    <div id="printableArea" class="card border-0 shadow-lg rounded-4 overflow-hidden bg-white">
        <div class="card-body p-4 p-md-5">
            
            {{-- Entête --}}
            <div class="row mb-5 align-items-center border-bottom border-dark border-3 pb-4">
                <div class="col-8">
                    <h1 class="fw-black text-dark mb-0 text-uppercase" style="letter-spacing: -1px; font-size: 1.8rem;">Registre Officiel des Rendez-vous</h1>
                    <p class="text-dark mb-0 fs-5 fw-bold">Période : <span class="text-success">{{ \Carbon\Carbon::parse($date_debut)->translatedFormat('d F Y') }} au {{ \Carbon\Carbon::parse($date_fin)->translatedFormat('d F Y') }}</span></p>
                </div>
                <div class="col-4 text-end text-uppercase">
                    <span class="badge bg-dark px-3 py-2 rounded-3 fw-black mb-2 shadow-sm">DIRECTION SÉCURITÉ</span>
                    <p class="small text-dark fw-black mb-0">FCPB - SERVICE ACCUEIL</p>
                    <p class="text-muted small fw-bold mt-1">Édité le : {{ date('d/m/Y H:i') }}</p>
                </div>
            </div>

            {{-- 3. KPIs --}}
            <div class="row g-3 mb-4 text-center d-flex flex-nowrap">
                <div class="col-3 print-col-3">
                    <div class="p-3 border-2 rounded-4 bg-light shadow-sm border-start border-dark h-100">
                        <h6 class="text-dark small text-uppercase fw-black">Total RDV</h6>
                        <h2 class="fw-black text-dark mb-0" style="font-size: 2.2rem;">{{ $rendezVous->count() }}</h2>
                    </div>
                </div>
                <div class="col-3 print-col-3">
                    <div class="p-3 border-2 rounded-4 shadow-sm border-start border-success h-100" style="background-color: #f0fdf4;">
                        <h6 class="text-success small text-uppercase fw-black">Honorés</h6>
                        <h2 class="fw-black text-success mb-0" style="font-size: 2.2rem;">{{ $stats['confirmes'] ?? 0 }}</h2>
                    </div>
                </div>
                <div class="col-3 print-col-3">
                    <div class="p-3 border-2 rounded-4 shadow-sm border-start border-warning h-100" style="background-color: #fffbeb;">
                        <h6 class="text-warning small text-uppercase fw-black">En Attente</h6>
                        <h2 class="fw-black text-warning mb-0" style="font-size: 2.2rem;">{{ $stats['en_attente'] ?? 0 }}</h2>
                    </div>
                </div>
                <div class="col-3 print-col-3">
                    <div class="p-3 border-2 rounded-4 shadow-sm border-start border-danger h-100" style="background-color: #fef2f2;">
                        <h6 class="text-danger small text-uppercase fw-black">Annulés</h6>
                        <h2 class="fw-black text-danger mb-0" style="font-size: 2.2rem;">{{ $stats['annules'] ?? 0 }}</h2>
                    </div>
                </div>
            </div>

            {{-- 4. TOPS --}}
            <div class="row g-3 mb-5 d-flex flex-nowrap">
                @foreach(['top_directions' => 'Directions', 'top_services' => 'Services', 'top_agents' => 'Agents'] as $key => $title)
                <div class="col-4 print-col-4">
                    <div class="card border-2 border-dark shadow-sm rounded-3 h-100">
                        <div class="card-header bg-dark py-1 border-0 text-center text-white fw-bold small">TOP {{ strtoupper($title) }}</div>
                        <div class="card-body p-0">
                            <ul class="list-group list-group-flush">
                                @forelse($stats[$key] ?? [] as $nom => $count)
                                    <li class="list-group-item d-flex justify-content-between align-items-center border-0 px-3 py-1 fw-bold text-dark small">
                                        <span class="text-truncate" style="max-width: 80%;">{{ $nom }}</span>
                                        <span class="badge bg-success rounded-pill px-2">{{ $count }}</span>
                                    </li>
                                @empty
                                    <li class="list-group-item text-center text-muted py-2 small">Aucun</li>
                                @endforelse
                            </ul>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            {{-- 5. TABLEAU --}}
            <div class="table-responsive">
                <table class="table table-bordered align-middle border-dark">
                    <thead>
                        <tr class="text-uppercase fw-black text-white bg-dark">
                            <th class="py-2 text-center" style="width: 5%;">N°</th>
                            <th class="py-2 text-center" style="width: 15%;">Date & Heure</th>
                            <th class="py-2" style="width: 20%;">Visiteur</th>
                            <th class="py-2" style="width: 25%;">Société / Objet</th>
                            <th class="py-2" style="width: 20%;">Hôte (Agent)</th>
                            <th class="py-2 text-center" style="width: 15%;">Statut</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($rendezVous as $rdv)
                            <tr>
                                <td class="text-center fw-black text-dark">{{ $loop->iteration }}</td>
                                <td class="text-center">
                                    <span class="d-block fw-black text-dark small">{{ \Carbon\Carbon::parse($rdv->date_rdv)->format('d/m/Y') }}</span>
                                    <span class="fw-black text-success small">{{ $rdv->heure_debut ? \Carbon\Carbon::parse($rdv->heure_debut)->format('H:i') : '--:--' }}</span>
                                </td>
                                <td class="small">
                                    <div class="fw-black text-dark text-uppercase">{{ $rdv->visiteur->nom ?? 'N/A' }}</div>
                                    <div class="text-muted">{{ $rdv->visiteur->telephone ?? '' }}</div>
                                </td>
                                <td class="small">
                                    <div class="fw-black text-success text-uppercase">{{ $rdv->visiteur->entreprise ?? 'PARTICULIER' }}</div>
                                    <div class="text-dark">{{ Str::limit($rdv->objet, 50) }}</div>
                                </td>
                                <td class="small">
                                    <div class="fw-black text-dark">{{ $rdv->agent->nom_complet ?? 'N/A' }}</div>
                                    <div class="text-muted small">{{ $rdv->agent->service->nom ?? '' }}</div>
                                </td>
                                <td class="text-center">
                                    @php
                                        $st = strtolower($rdv->statut ?? '');
                                        $color = match(true) {
                                            str_contains($st, 'conf'), str_contains($st, 'hon'), str_contains($st, 'ter') => 'success',
                                            str_contains($st, 'att'), str_contains($st, 'plan') => 'warning',
                                            str_contains($st, 'ann'), str_contains($st, 'ref') => 'danger',
                                            default => 'secondary'
                                        };
                                    @endphp
                                    <span class="badge rounded-pill bg-{{ $color }} {{ $color == 'warning' ? 'text-dark' : '' }} border border-dark fw-black w-100 px-1 py-2" style="font-size: 0.65rem;">
                                        {{ strtoupper($rdv->statut ?? 'ATTENTE') }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="text-center py-5 fw-black text-muted">Aucun résultat trouvé.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- 6. BLOC SIGNATURES --}}
            <div class="d-none d-print-block mt-5 pt-4 signature-section">
                <div class="d-flex justify-content-between text-center">
                    <div style="width: 350px;">
                        <h6 class="fw-black text-dark text-uppercase mb-4">Le Chef de Poste</h6>
                        <div class="border-bottom border-dark border-2 mx-auto" style="height: 80px; width: 80%;"></div>
                    </div>
                    <div style="width: 350px;">
                        <h6 class="fw-black text-dark text-uppercase mb-4">La Direction Sécurité</h6>
                        <div class="border-bottom border-dark border-2 mx-auto" style="height: 80px; width: 80%;"></div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

@push('scripts')
<script>
$(document).ready(function() {
    $('.select2-search').select2({ theme: 'bootstrap-5', width: '100%' });
    $('#reportType').on('change', function() {
        let type = $(this).val();
        let url = (type === 'visites') ? "{{ route('rapports.visites.periodique') }}" : "{{ route('rapports.rendez_vous.periodique') }}";
        window.location.href = url + '?' + $('#filterForm').serialize();
    });
});
</script>
@endpush

<style>
    :root { --fcpb-green-dark: #11663b; }
    .fw-black { font-weight: 900 !important; }
    .text-success { color: var(--fcpb-green-dark) !important; }
    .bg-success { background-color: var(--fcpb-green-dark) !important; }
    .btn-success { background-color: var(--fcpb-green-dark) !important; border-color: var(--fcpb-green-dark) !important; }
    .btn-excel-custom { background-color: #fff !important; color: var(--fcpb-green-dark) !important; border-color: var(--fcpb-green-dark) !important; border-width: 2px; }
    
    @media print {
        @page { size: landscape; margin: 0.5cm !important; }
        nav, header, footer, .sidebar, .navbar, .left-sidebar, .top-header, .d-print-none, .alert { display: none !important; }
        body { background: white !important; margin: 0 !important; padding: 0 !important; }
        .container-fluid, #main-report-container { padding: 0 !important; margin: 0 !important; width: 100% !important; max-width: 100% !important; }
        .card { border: none !important; box-shadow: none !important; }
        
        /* Forcer l'alignement horizontal des colonnes (KPIs et TOPs) */
        .row { display: flex !important; flex-wrap: nowrap !important; margin-left: -10px; margin-right: -10px; }
        .print-col-3 { width: 25% !important; flex: 0 0 25% !important; padding: 0 10px; }
        .print-col-4 { width: 33.33% !important; flex: 0 0 33.33% !important; padding: 0 10px; }

        .table th { background-color: #000 !important; color: #fff !important; -webkit-print-color-adjust: exact; }
        .bg-dark { background-color: #000 !important; color: #fff !important; -webkit-print-color-adjust: exact; }
        .badge { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
        
        .d-print-block { display: block !important; }
        .signature-section { break-inside: avoid; margin-top: 50px !important; }
    }
</style>
@endsection