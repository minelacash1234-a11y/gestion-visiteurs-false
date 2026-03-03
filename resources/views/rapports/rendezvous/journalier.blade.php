@extends('layouts.principal')

@section('title', 'Rapport RDV - Périodique')

@section('content')
<div class="container-fluid py-4">
    
    {{-- 1. BARRE D'OUTILS ET FILTRES (Cachée à l'impression) --}}
    <div class="d-print-none card border-0 shadow-sm rounded-4 mb-4" style="border-left: 5px solid #198754;">
        <div class="card-body">
            <div class="row align-items-center">
                <div class="col-lg-12">
                    <form id="filterForm" action="{{ route('rapports.rendez_vous.periodique') }}" method="GET" class="d-flex flex-wrap align-items-center gap-3">
                        
                        {{-- Sélecteur de Type de Rapport --}}
                        <div class="d-flex align-items-center">
                            <label class="fw-bold me-2 mb-0 text-dark">Rapport :</label>
                            <div class="input-group input-group-sm shadow-sm rounded-pill overflow-hidden" style="width: 220px;">
                                <select id="reportType" class="form-select border-0 fw-bold text-success bg-light">
                                    <option value="visites">📋 REGISTRE VISITES</option>
                                    <option value="rendezvous" selected>📅 REGISTRE RDV</option>
                                </select>
                            </div>
                        </div>

                        {{-- BLOC : Dates + Bouton Filtrer --}}
                        <div class="d-flex align-items-center gap-2 bg-light p-1 rounded-pill shadow-sm border border-success-subtle">
                            <div class="d-flex align-items-center ms-3">
                                <label class="small fw-bold me-2 mb-0 text-muted">DU</label>
                                <input type="date" name="date_debut" id="date_debut" class="form-control form-control-sm border-0 bg-transparent fw-bold" 
                                       value="{{ $date_debut ?? date('Y-m-d') }}" style="width: 135px;">
                            </div>
                            
                            <div class="vr mx-2"></div>
                            
                            <div class="d-flex align-items-center me-2">
                                <label class="small fw-bold me-2 mb-0 text-muted">AU</label>
                                <input type="date" name="date_fin" id="date_fin" class="form-control form-control-sm border-0 bg-transparent fw-bold" 
                                       value="{{ $date_fin ?? date('Y-m-d') }}" style="width: 135px;">
                            </div>

                            <button type="submit" class="btn btn-success btn-sm rounded-pill px-4 fw-bold shadow-sm">
                                <i class="bi bi-funnel-fill me-1"></i> Filtrer
                            </button>
                        </div>

                        {{-- Actions secondaires --}}
                        <div class="ms-auto d-flex gap-2">
                            <button type="button" onclick="window.print()" class="btn btn-dark btn-sm rounded-pill px-3 shadow-sm">
                                <i class="bi bi-printer me-2"></i>Imprimer
                            </button>
                            <a href="{{ route('rapports.rendez_vous.export.excel', ['date_debut' => $date_debut ?? '', 'date_fin' => $date_fin ?? '']) }}" 
                               class="btn btn-outline-success btn-sm rounded-pill px-3 shadow-sm">
                                <i class="bi bi-file-earmark-excel me-2"></i>Excel
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- 2. ZONE DU RAPPORT (CONTENU IMPRIMABLE) --}}
    <div id="printableArea" class="card border-0 shadow-lg rounded-4 overflow-hidden bg-white">
        <div class="card-body p-4 p-md-5">
            
            <div class="d-flex justify-content-between align-items-start mb-5 border-bottom border-success border-2 pb-4">
                <div>
                    <h1 class="fw-bold text-dark text-uppercase mb-1" style="letter-spacing: -0.5px; font-size: 1.6rem;">REGISTRE DES RENDEZ-VOUS</h1>
                    <p class="fs-5 mb-0 text-muted">Période : <span class="text-success fw-bold">
                        {{ \Carbon\Carbon::parse($date_debut ?? now())->translatedFormat('d F Y') }} au {{ \Carbon\Carbon::parse($date_fin ?? now())->translatedFormat('d F Y') }}
                    </span></p>
                </div>
                <div class="text-end">
                    <span class="badge bg-success px-3 py-2 rounded-3 text-uppercase fw-bold mb-2">DIRECTION SÉCURITÉ</span>
                    <p class="small text-dark fw-bold mb-0 text-uppercase">FCPB - Service Accueil</p>
                </div>
            </div>

            {{-- 3. CARTES DE SYNTHÈSE (KPIs) --}}
            <div class="row g-3 mb-5 text-center">
                <div class="col-6 col-md-3">
                    <div class="p-3 border rounded-4 bg-light shadow-sm border-start border-4 border-success">
                        <h6 class="text-muted small text-uppercase fw-bold">Total RDV</h6>
                        <h2 class="fw-bold text-dark mb-0">{{ $stats['total'] ?? $rendezVous->count() }}</h2>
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

            {{-- 4. TABLEAU DÉTAILLÉ --}}
            <div class="table-responsive">
                <table class="table table-hover align-middle border-top border-success-subtle">
                    <thead style="background-color: #f8fff9;">
                        <tr class="text-uppercase small fw-bolder text-dark">
                            <th class="py-3 text-center" style="width: 50px;">N°</th>
                            <th class="py-3 text-center" style="width: 15%;">Date & Heure</th>
                            <th class="py-3">Identité du Visiteur</th>
                            <th class="py-3">Société / Objet</th>
                            <th class="py-3">Hôte (Agent)</th>
                            <th class="py-3 text-center" style="width: 140px;">Statut</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($rendezVous as $rdv)
                        <tr class="border-bottom">
                            <td class="text-center fw-bold text-muted">{{ $loop->iteration }}</td>
                            <td class="text-center">
                                <span class="fw-bold text-dark d-block small">{{ \Carbon\Carbon::parse($rdv->date_rdv)->format('d/m/Y') }}</span>
                                <span class="fw-bold text-success">{{ $rdv->heure_debut ? \Carbon\Carbon::parse($rdv->heure_debut)->format('H:i') : '--:--' }}</span>
                            </td>
                            <td>
                                <div class="fw-bold text-dark text-uppercase small">
                                    {{ optional($rdv->visiteur)->nom }} {{ optional($rdv->visiteur)->prenom }}
                                </div>
                                <small class="text-muted"><i class="bi bi-telephone me-1"></i>{{ optional($rdv->visiteur)->telephone }}</small>
                            </td>
                            <td>
                                <div class="small fw-bold text-success text-uppercase">{{ optional($rdv->visiteur)->entreprise ?? 'PARTICULIER' }}</div>
                                <div class="small text-muted text-wrap" style="max-width: 200px;">{{ $rdv->objet }}</div>
                            </td>
                            <td class="small fw-bold text-dark">
                                {{ optional($rdv->agent)->nom_complet ?? 'N/A' }}
                            </td>
                            <td class="text-center">
                                @php
                                    $st = strtolower($rdv->statut ?? '');
                                    $color = match(true) {
                                        str_contains($st, 'conf'), str_contains($st, 'hon'), str_contains($st, 'val') => 'success',
                                        str_contains($st, 'att'), str_contains($st, 'plan') => 'warning',
                                        str_contains($st, 'ann'), str_contains($st, 'ref') => 'danger',
                                        default => 'secondary'
                                    };
                                @endphp
                                <span class="badge rounded-pill bg-{{ $color }} {{ $color == 'warning' ? 'text-dark' : 'text-white' }} px-3 py-2 w-100 border-0" style="font-size: 0.7rem; font-weight: 800;">
                                    {{ strtoupper($rdv->statut ?? 'ATTENTE') }}
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <p class="text-dark mt-3 fw-bold">Aucun rendez-vous pour cette période.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- 5. SIGNATURES (Impression uniquement) --}}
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

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const reportType = document.getElementById('reportType');
        if (reportType) {
            reportType.addEventListener('change', function() {
                const type = this.value;
                const d1 = document.getElementById('date_debut').value;
                const d2 = document.getElementById('date_fin').value;
                let url = (type === 'visites') ? "{{ route('rapports.visites.periodique') }}" : "{{ route('rapports.rendez_vous.periodique') }}";
                window.location.href = `${url}?date_debut=${d1}&date_fin=${d2}`;
            });
        }
    });
</script>

<style>
    :root { --fcpb-green: #198754; }

    .text-success { color: var(--fcpb-green) !important; }
    .bg-success { background-color: var(--fcpb-green) !important; }
    .btn-success { background-color: var(--fcpb-green) !important; border-color: var(--fcpb-green) !important; }
    .border-success { border-color: var(--fcpb-green) !important; }

    .table td, .table th {
        color: #000 !important;
        font-size: 0.82rem !important;
        padding: 12px 8px !important;
    }

    @media print {
        @page { size: landscape; margin: 0.5cm; }
        body * { visibility: hidden; }
        #printableArea, #printableArea * { visibility: visible; }
        #printableArea {
            position: absolute;
            left: 0; top: 0;
            width: 100% !important;
            box-shadow: none !important;
        }
        .d-print-none { display: none !important; }
        .d-print-flex { display: flex !important; }
    }
</style>
@endsection