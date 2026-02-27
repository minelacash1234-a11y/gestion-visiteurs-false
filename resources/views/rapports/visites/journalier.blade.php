@extends('layouts.principal')

@section('title', 'Rapport Visites - Périodique')

@section('content') 
<div class="container-fluid py-4">
    
    {{-- 1. BARRE D'OUTILS ET FILTRES (Cachée à l'impression) --}}
    <div class="d-print-none card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body">
            <div class="row align-items-center">
                <div class="col-lg-9">
                    <form id="filterForm" action="{{ route('rapports.visites.periodique') }}" method="GET" class="d-flex flex-wrap align-items-center gap-3">
                        <div class="d-flex align-items-center">
                            <label class="fw-bold me-2 mb-0 text-nowrap text-dark">Rapport :</label>
                            {{-- Couleur Verte pour le texte de sélection --}}
                            <select id="reportType" class="form-select rounded-pill shadow-sm w-auto fw-bold text-success border-0 bg-light">
                                <option value="visites" selected>📋 Visites</option>
                                <option value="rendezvous">📅 Rendez-vous</option>
                            </select>
                        </div>

                        {{-- Sélecteur de période --}}
                        <div class="d-flex align-items-center gap-2 bg-light p-2 rounded-pill shadow-sm border border-success-subtle">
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

                        {{-- Bouton filtrer en Vert --}}
                        <button type="submit" class="btn btn-success btn-sm rounded-pill px-4 shadow-sm fw-bold">
                            <i class="bi bi-funnel-fill me-1"></i> Filtrer
                        </button>
                    </form>
                </div>
                <div class="col-lg-3 text-lg-end mt-3 mt-lg-0">
                    <button type="button" onclick="window.print()" class="btn btn-dark btn-sm rounded-pill px-3 shadow-sm">
                        <i class="bi bi-printer me-2"></i>Imprimer
                    </button>
                    {{-- Bouton Excel en Vert --}}
                    <a href="{{ route('rapports.visites.export.excel', ['date_debut' => $date_debut ?? $date, 'date_fin' => $date_fin ?? $date]) }}" 
                       class="btn btn-outline-success btn-sm rounded-pill px-3 shadow-sm ms-1">
                        <i class="bi bi-file-earmark-excel me-2"></i>Excel
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- 2. ZONE DU RAPPORT --}}
    <div class="card border-0 shadow-lg rounded-4 overflow-hidden bg-white shadow-print-none">
        <div class="card-body p-4 p-md-5">
            
            <div class="row mb-5 align-items-center border-bottom border-success border-2 pb-4">
                <div class="col-8">
                    <h1 class="fw-bold text-dark mb-0 text-uppercase" style="letter-spacing: -0.5px; font-size: 1.6rem;">Registre Officiel des Visites</h1>
                    {{-- Texte de période en Vert --}}
                    <p class="text-muted mb-0 fs-5">Période : <span class="text-success fw-bold text-capitalize">{{ $stats['periode'] ?? 'N/A' }}</span></p>
                </div>
                <div class="col-4 text-end">
                    {{-- Badge en Vert --}}
                    <span class="badge bg-success px-3 py-2 rounded-3 text-uppercase fw-bold mb-2">DIRECTION SÉCURITÉ</span>
                    <p class="small text-dark fw-bold mb-0">REGISTRE FCPB</p>
                </div>
            </div>

            {{-- 3. CARTES DE SYNTHÈSE (KPIs) - Bordures Vertes --}}
            <div class="row g-3 mb-5 text-center">
                <div class="col-6 col-md-3">
                    <div class="p-3 border rounded-4 bg-light shadow-sm border-start border-4 border-success">
                        <h6 class="text-muted small text-uppercase fw-bold">Total Entrées</h6>
                        <h2 class="fw-bold text-dark mb-0">{{ $stats['total'] ?? 0 }}</h2>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="p-3 border rounded-4 shadow-sm border-start border-4 border-success" style="background-color: #f0fdf4;">
                        <h6 class="text-success small text-uppercase fw-bold">Sortis (Clôturés)</h6>
                        <h2 class="fw-bold text-success mb-0">{{ $stats['terminees'] ?? 0 }}</h2>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="p-3 border rounded-4 shadow-sm border-start border-4 border-warning" style="background-color: #fffbeb;">
                        <h6 class="text-warning small text-uppercase fw-bold">Présents (En cours)</h6>
                        <h2 class="fw-bold text-warning mb-0">{{ $stats['en_cours'] ?? 0 }}</h2>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    {{-- Carte Taux de sortie en Vert --}}
                    <div class="p-3 border rounded-4 bg-light shadow-sm border-start border-4 border-success">
                        <h6 class="text-muted small text-uppercase fw-bold">Taux de Sortie</h6>
                        <h2 class="fw-bold text-success mb-0">
                            {{ (isset($stats['total']) && $stats['total'] > 0) ? round(($stats['terminees'] / $stats['total']) * 100) : 0 }}%
                        </h2>
                    </div>
                </div>
            </div>

            {{-- 4. TABLEAU DÉTAILLÉ --}}
            <div class="table-responsive">
                <table class="table table-hover align-middle border-top border-success-subtle">
                    <thead style="background-color: #f8fff9;">
                        <tr class="text-uppercase small fw-bolder text-dark">
                            <th class="py-3 text-center" style="width: 50px;">N°</th>
                            <th class="py-3 text-center" style="width: 120px;">Date & Heure</th>
                            <th>Identité du Visiteur</th>
                            <th>Société / Entreprise</th>
                            <th>Motif / Objet</th>
                            <th>Hôte (Agent)</th>
                            <th class="text-center" style="width: 130px;">Statut</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($data as $visite)
                            <tr>
                                {{-- Numérotation commence à 1 --}}
                                <td class="text-center fw-bold text-muted">{{ $loop->iteration }}</td>
                                <td class="text-center">
                                    <span class="d-block small fw-bold text-dark">{{ $visite->created_at->format('d/m/Y') }}</span>
                                    {{-- Heure en Vert --}}
                                    <span class="fw-bold text-success fs-6">{{ $visite->created_at->format('H:i') }}</span>
                                </td>
                                <td>
                                    <div class="fw-bold text-dark text-uppercase small">{{ optional($visite->visiteur)->nom }} {{ optional($visite->visiteur)->prenom }}</div>
                                    <small class="text-muted">{{ optional($visite->visiteur)->numero_piece ?? 'Pas de pièce' }}</small>
                                </td>
                                <td>
                                    {{-- Badge entreprise avec bordure verte --}}
                                    <span class="badge bg-white text-dark border border-success px-2 py-1 small fw-bold">
                                        {{ optional($visite->visiteur)->entreprise ?? 'PARTICULIER' }}
                                    </span>
                                </td>
                                <td class="small text-dark">{{ $visite->motif ?? 'Non spécifié' }}</td>
                                <td class="small fw-bold">
                                    {{ optional($visite->agent)->nom_complet ?? optional($visite->agent)->nom ?? 'N/A' }}
                                </td>
                                <td class="text-center">
                                    @php
                                        $st = strtolower($visite->statut ?? '');
                                        $isSorti = in_array($st, ['terminee', 'termine', 'sorti', 'cloturé', 'cloturee']);
                                    @endphp
                                    @if($isSorti)
                                        <span class="badge rounded-pill bg-success text-white px-3 py-2 w-100 border-0 shadow-none" style="font-size: 0.7rem; font-weight: 800;">SORTI</span>
                                    @else
                                        <span class="badge rounded-pill bg-warning text-dark px-3 py-2 w-100 border-0 shadow-none" style="font-size: 0.7rem; font-weight: 800;">PRÉSENT</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5">
                                    <i class="bi bi-person-x display-4 text-muted opacity-25"></i>
                                    <p class="text-dark mt-3 fw-bold">Aucune donnée enregistrée pour cette période.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- SCRIPT DE REDIRECTION --}}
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
            
            let url = (type === 'rendezvous') 
                ? "{{ route('rapports.rendez_vous.journalier') }}" 
                : "{{ route('rapports.visites.journalier') }}";
                
            window.location.href = `${url}?date_debut=${d1}&date_fin=${d2}`;
        });
    }
});
</script>

<style>
    /* Application stricte du thème VERT & BLANC */
    :root {
        --enterprise-green: #198754;
    }
    
    .text-success { color: var(--enterprise-green) !important; }
    .btn-success { background-color: var(--enterprise-green) !important; border-color: var(--enterprise-green) !important; }
    .bg-success { background-color: var(--enterprise-green) !important; }
    .border-success { border-color: var(--enterprise-green) !important; }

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