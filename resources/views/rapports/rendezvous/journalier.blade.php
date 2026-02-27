@extends('layouts.principal')

@section('title', 'Rapport RDV - Périodique')

@section('content')
<div class="container-fluid py-4">
    
    {{-- 1. BARRE D'OUTILS ET FILTRES (Cachée à l'impression) --}}
    <div class="d-print-none card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body">
            <div class="row align-items-center">
                <div class="col-lg-9">
                    <form id="filterForm" action="{{ route('rapports.rendez_vous.periodique') }}" method="GET" class="d-flex flex-wrap align-items-center gap-3">
                        <div class="d-flex align-items-center">
                            <label class="fw-bold me-2 mb-0 text-dark">Rapport :</label>
                            <div class="input-group input-group-sm shadow-sm rounded-pill overflow-hidden" style="width: 200px;">
                                {{-- Remplacement du bleu par le vert entreprise --}}
                                <select id="reportType" class="form-select border-0 fw-bold text-success bg-light">
                                    <option value="visites">📋 REGISTRE VISITES</option>
                                    <option value="rendezvous" selected>📅 REGISTRE RDV</option>
                                </select>
                            </div>
                        </div>

                        {{-- Sélecteur de période --}}
                        <div class="d-flex align-items-center gap-2 bg-light p-2 rounded-pill shadow-sm border">
                            <div class="d-flex align-items-center ms-2">
                                <label class="small fw-bold me-2 mb-0 text-muted">DU</label>
                                <input type="date" name="date_debut" id="date_debut" class="form-control form-control-sm border-0 bg-transparent fw-bold" 
                                       value="{{ $date_debut ?? $date ?? date('Y-m-d') }}">
                            </div>
                            <div class="vr mx-2"></div>
                            <div class="d-flex align-items-center me-2">
                                <label class="small fw-bold me-2 mb-0 text-muted">AU</label>
                                <input type="date" name="date_fin" id="date_fin" class="form-control form-control-sm border-0 bg-transparent fw-bold" 
                                       value="{{ $date_fin ?? $date ?? date('Y-m-d') }}">
                            </div>
                        </div>

                        {{-- Bouton Filtrer en VERT --}}
                        <button type="submit" class="btn btn-success btn-sm rounded-pill px-4 shadow-sm fw-bold">
                            <i class="bi bi-funnel-fill me-1"></i> Filtrer
                        </button>
                    </form>
                </div>
                
                <div class="col-lg-3 text-lg-end mt-3 mt-lg-0">
                    <button type="button" onclick="window.print()" class="btn btn-dark btn-sm rounded-pill px-3 shadow-sm">
                        <i class="bi bi-printer me-2"></i>Imprimer
                    </button>
                    {{-- Bouton Excel --}}
                    <a href="{{ route('rapports.rendez_vous.export.excel', ['date_debut' => $date_debut ?? $date, 'date_fin' => $date_fin ?? $date]) }}" 
                       class="btn btn-outline-success btn-sm rounded-pill px-3 shadow-sm ms-1">
                        <i class="bi bi-file-earmark-excel me-2"></i>Excel
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- 2. ZONE DU RAPPORT (CONTENU IMPRIMABLE) --}}
    <div class="card border-0 shadow-lg rounded-4 overflow-hidden bg-white shadow-print-none">
        <div class="card-body p-4 p-md-5">
            
            <div class="d-flex justify-content-between align-items-start mb-5 border-bottom border-success border-2 pb-4">
                <div>
                    <h1 class="fw-bold text-dark text-uppercase mb-1" style="letter-spacing: -0.5px; font-size: 1.6rem;">REGISTRE DES RENDEZ-VOUS</h1>
                    <p class="fs-5 mb-0 text-muted">Période : <span class="text-success fw-bold text-capitalize">{{ $stats['periode'] ?? 'N/A' }}</span></p>
                </div>
                <div class="text-end">
                    <span class="badge bg-success px-3 py-2 rounded-3 text-uppercase fw-bold mb-2">DIRECTION SÉCURITÉ</span>
                    <p class="small text-dark fw-bold mb-0">Registre FCPB</p>
                </div>
            </div>

            {{-- 3. CARTES DE SYNTHÈSE (KPIs) - Bordures Vertes --}}
            <div class="row g-3 mb-5 text-center">
                <div class="col-6 col-md-3">
                    <div class="p-3 border rounded-4 bg-light shadow-sm border-start border-4 border-success">
                        <h6 class="text-muted small text-uppercase fw-bold">Total RDV</h6>
                        <h2 class="fw-bold text-dark mb-0">{{ $stats['total'] ?? 0 }}</h2>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="p-3 border rounded-4 shadow-sm border-start border-4 border-success" style="background-color: #f0fdf4;">
                        <h6 class="text-success small text-uppercase fw-bold">Honorés / Confirmés</h6>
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
                        <h6 class="text-danger small text-uppercase fw-bold">Annulés / Refusés</h6>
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
                            <th class="py-3 text-center">Date & Heure</th>
                            <th>Identité du Visiteur</th>
                            <th>Société / Entreprise</th>
                            <th>Objet</th>
                            <th>Hôte (Agent)</th>
                            <th class="text-center" style="width: 140px;">Statut</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($rendezVous as $rdv)
                        <tr>
                            {{-- Numérotation commence à 1 --}}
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
                                <span class="badge bg-white text-dark border border-success px-2 py-1 small">
                                    {{ optional($rdv->visiteur)->entreprise ?? 'PARTICULIER' }}
                                </span>
                            </td>
                            <td class="small text-dark">{{ $rdv->objet ?? 'Non spécifié' }}</td>
                            <td class="small fw-bold">
                                {{ optional($rdv->agent)->nom_complet ?? optional($rdv->agent)->nom }}
                            </td>
                            <td class="text-center">
                                @php
                                    $st = strtolower($rdv->statut);
                                    $color = match(true) {
                                        str_contains($st, 'conf'), str_contains($st, 'hon'), str_contains($st, 'term') => 'success',
                                        str_contains($st, 'att'), str_contains($st, 'plan') => 'warning',
                                        str_contains($st, 'ann'), str_contains($st, 'ref') => 'danger',
                                        default => 'secondary'
                                    };
                                @endphp
                                <span class="badge rounded-pill bg-{{ $color }} text-white px-3 py-2 w-100 border-0" style="font-size: 0.7rem; font-weight: 800;">
                                    {{ strtoupper($rdv->statut ?? 'ATTENTE') }}
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-5">
                                <i class="bi bi-calendar-x display-4 text-muted opacity-25"></i>
                                <p class="text-dark mt-3 fw-bold">Aucune donnée pour cette période.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const reportType = document.getElementById('reportType');
        const dateDebut = document.getElementById('date_debut');
        const dateFin = document.getElementById('date_fin');

        if (reportType) {
            reportType.addEventListener('change', function() {
                const type = this.value;
                const d1 = dateDebut.value;
                const d2 = dateFin.value;
                
                let url = (type === 'visites') 
                    ? "{{ route('rapports.visites.journalier') }}" 
                    : "{{ route('rapports.rendez_vous.journalier') }}";
                
                window.location.href = `${url}?date_debut=${d1}&date_fin=${d2}`;
            });
        }
    });
</script>

<style>
    /* Thème Vert & Blanc */
    .text-success { color: #198754 !important; }
    .bg-success { background-color: #198754 !important; }
    .btn-success { background-color: #198754 !important; border-color: #198754 !important; }
    .border-success { border-color: #198754 !important; }

    .table td, .table th {
        color: #000 !important;
        font-size: 0.85rem !important;
    }
    .fw-bolder { font-weight: 800 !important; }

    @media print {
        @page { size: landscape; margin: 0.5cm; }
        .d-print-none { display: none !important; }
        .card { border: 1px solid #000 !important; box-shadow: none !important; }
        .table th { background-color: #f0f0f0 !important; color: #000 !important; -webkit-print-color-adjust: exact; }
        .badge { border: 1px solid #000 !important; color: #000 !important; background: #fff !important; }
    }
</style>
@endsection