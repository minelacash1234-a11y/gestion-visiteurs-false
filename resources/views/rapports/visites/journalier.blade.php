@extends('layouts.principal')

@section('title', 'Rapport Visites - Périodique')

@section('content') 
<div class="container-fluid py-4">
    
    {{-- 1. BARRE D'OUTILS ET FILTRES (Cachée à l'impression) --}}
<<<<<<< HEAD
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
=======
    <div class="d-print-none card border-0 shadow-sm rounded-4 mb-4" style="border-left: 5px solid #198754;">
        <div class="card-body">
            <div class="row align-items-center">
                <div class="col-lg-12">
                    <form id="filterForm" action="{{ route('rapports.visites.periodique') }}" method="GET" class="d-flex flex-wrap align-items-center gap-3">
                        
                        {{-- Sélecteur de Type de Rapport --}}
                        <div class="d-flex align-items-center">
                            <label class="fw-bold me-2 mb-0 text-nowrap text-dark">Rapport :</label>
                            <div class="input-group input-group-sm shadow-sm rounded-pill overflow-hidden" style="width: 220px;">
                                <select id="reportType" class="form-select border-0 fw-bold text-success bg-light">
                                    <option value="visites" selected>📋 REGISTRE VISITES</option>
                                    <option value="rendezvous">📅 REGISTRE RDV</option>
                                </select>
                            </div>
                        </div>

                        {{-- BLOC CORRIGÉ : Dates + Bouton Filtrer ensemble (Trait Jaune) --}}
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

                            {{-- Bouton Filtrer déplacé ici --}}
                            <button type="submit" class="btn btn-success btn-sm rounded-pill px-4 shadow-sm fw-bold">
                                <i class="bi bi-funnel-fill me-1"></i> Filtrer
                            </button>
                        </div>

                        {{-- Boutons d'action à droite --}}
                        <div class="ms-auto d-flex gap-2">
                            <button type="button" onclick="window.print()" class="btn btn-dark btn-sm rounded-pill px-3 shadow-sm">
                                <i class="bi bi-printer me-2"></i>Imprimer
                            </button>
                            <a href="{{ route('rapports.visites.export.excel', ['date_debut' => $date_debut ?? '', 'date_fin' => $date_fin ?? '']) }}" 
                               class="btn btn-outline-success btn-sm rounded-pill px-3 shadow-sm">
                                <i class="bi bi-file-earmark-excel me-2"></i>Excel
                            </a>
>>>>>>> 483820c (Mise à jour 02/03/2026)
                        </div>

                        {{-- Bouton filtrer en Vert --}}
                        <button type="submit" class="btn btn-success btn-sm rounded-pill px-4 shadow-sm fw-bold">
                            <i class="bi bi-funnel-fill me-1"></i> Filtrer
                        </button>
                    </form>
                </div>
<<<<<<< HEAD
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
=======
>>>>>>> 483820c (Mise à jour 02/03/2026)
            </div>
        </div>
    </div>

    {{-- 2. ZONE DU RAPPORT --}}
<<<<<<< HEAD
    <div class="card border-0 shadow-lg rounded-4 overflow-hidden bg-white shadow-print-none">
=======
    <div id="printableArea" class="card border-0 shadow-lg rounded-4 overflow-hidden bg-white">
>>>>>>> 483820c (Mise à jour 02/03/2026)
        <div class="card-body p-4 p-md-5">
            
            <div class="row mb-5 align-items-center border-bottom border-success border-2 pb-4">
                <div class="col-8">
<<<<<<< HEAD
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
=======
                    <h1 class="fw-bold text-dark mb-0 text-uppercase" style="letter-spacing: -0.5px; font-size: 1.6rem;">REGISTRE DES VISITES</h1>
                    <p class="text-muted mb-0 fs-5">Période : <span class="text-success fw-bold">{{ \Carbon\Carbon::parse($date_debut)->format('d/m/Y') }} au {{ \Carbon\Carbon::parse($date_fin)->format('d/m/Y') }}</span></p>
                </div>
                <div class="col-4 text-end">
                    <span class="badge bg-success px-3 py-2 rounded-3 text-uppercase fw-bold mb-2">DIRECTION SÉCURITÉ</span>
                    <p class="small text-dark fw-bold mb-0 text-uppercase">FCPB - REGISTRE ACCUEIL</p>
                </div>
            </div>

            {{-- 3. CARTES DE SYNTHÈSE (KPIs) --}}
            <div class="row g-3 mb-5 text-center d-print-flex">
                <div class="col-6 col-md-3">
                    <div class="p-3 border rounded-4 bg-light shadow-sm border-start border-4 border-success">
                        <h6 class="text-muted small text-uppercase fw-bold">Total Entrées</h6>
                        <h2 class="fw-bold text-dark mb-0">{{ $stats['total'] ?? $data->count() }}</h2>
>>>>>>> 483820c (Mise à jour 02/03/2026)
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="p-3 border rounded-4 shadow-sm border-start border-4 border-success" style="background-color: #f0fdf4;">
<<<<<<< HEAD
                        <h6 class="text-success small text-uppercase fw-bold">Sortis (Clôturés)</h6>
                        <h2 class="fw-bold text-success mb-0">{{ $stats['terminees'] ?? 0 }}</h2>
=======
                        <h6 class="text-success small text-uppercase fw-bold">Sorties</h6>
                        <h2 class="fw-bold text-success mb-0">{{ $stats['terminees'] ?? $data->whereNotNull('heure_sortie')->count() }}</h2>
>>>>>>> 483820c (Mise à jour 02/03/2026)
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="p-3 border rounded-4 shadow-sm border-start border-4 border-warning" style="background-color: #fffbeb;">
<<<<<<< HEAD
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
=======
                        <h6 class="text-warning small text-uppercase fw-bold">Présents</h6>
                        <h2 class="fw-bold text-warning mb-0">{{ $stats['en_cours'] ?? $data->whereNull('heure_sortie')->count() }}</h2>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="p-3 border rounded-4 bg-light shadow-sm border-start border-4 border-success">
                        <h6 class="text-muted small text-uppercase fw-bold">Fluidité</h6>
                        <h2 class="fw-bold text-success mb-0">
                            @php $total = $stats['total'] ?? $data->count(); @endphp
                            {{ ($total > 0) ? round((($stats['terminees'] ?? $data->whereNotNull('heure_sortie')->count()) / $total) * 100) : 0 }}%
>>>>>>> 483820c (Mise à jour 02/03/2026)
                        </h2>
                    </div>
                </div>
            </div>

            {{-- 4. TABLEAU DÉTAILLÉ --}}
            <div class="table-responsive">
                <table class="table table-hover align-middle border-top border-success-subtle">
                    <thead style="background-color: #f8fff9;">
<<<<<<< HEAD
                        <tr class="text-uppercase small fw-bolder text-dark">
                            <th class="py-3 text-center" style="width: 50px;">N°</th>
                            <th class="py-3 text-center" style="width: 120px;">Date & Heure</th>
                            <th>Identité du Visiteur</th>
                            <th>Société / Entreprise</th>
                            <th>Motif / Objet</th>
                            <th>Hôte (Agent)</th>
                            <th class="text-center" style="width: 130px;">Statut</th>
=======
                        <tr class="text-uppercase small fw-bolder text-dark border-bottom">
                            <th class="py-3 text-center" style="width: 50px;">N°</th>
                            <th class="py-3 text-center" style="width: 15%;">Entrée</th>
                            <th class="py-3 text-center" style="width: 15%;">Sortie</th>
                            <th class="py-3 text-start">Visiteur</th>
                            <th class="py-3 text-start">Société / Motif</th>
                            <th class="py-3 text-start">Hôte (Agent)</th>
                            <th class="py-3 text-center" style="width: 120px;">Statut</th>
>>>>>>> 483820c (Mise à jour 02/03/2026)
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($data as $visite)
<<<<<<< HEAD
                            <tr>
=======
                            <tr class="border-bottom">
>>>>>>> 483820c (Mise à jour 02/03/2026)
                                {{-- Numérotation commence à 1 --}}
                                <td class="text-center fw-bold text-muted">{{ $loop->iteration }}</td>
                                <td class="text-center">
                                    <span class="d-block small fw-bold text-dark">{{ $visite->created_at->format('d/m/Y') }}</span>
<<<<<<< HEAD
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
=======
                                    <span class="fw-bold text-success">{{ $visite->created_at->format('H:i') }}</span>
                                </td>
                                <td class="text-center">
                                    @if($visite->heure_sortie || $visite->date_sortie)
                                        <span class="d-block small fw-bold text-dark">{{ \Carbon\Carbon::parse($visite->date_sortie ?? $visite->updated_at)->format('d/m/Y') }}</span>
                                        <span class="fw-bold text-danger">{{ \Carbon\Carbon::parse($visite->heure_sortie ?? $visite->updated_at)->format('H:i') }}</span>
                                    @else
                                        <span class="text-muted small">-- : --</span>
                                    @endif
                                </td>
                                <td class="text-start">
                                    <div class="fw-bold text-dark text-uppercase small text-truncate">{{ optional($visite->visiteur)->nom }} {{ optional($visite->visiteur)->prenom }}</div>
                                    <small class="text-muted">{{ optional($visite->visiteur)->numero_piece ?? 'SANS PIÈCE' }}</small>
                                </td>
                                <td class="text-start">
                                    <div class="small fw-bold text-success text-uppercase text-truncate">{{ optional($visite->visiteur)->entreprise ?? 'PARTICULIER' }}</div>
                                    <div class="small text-muted text-wrap" style="font-size: 0.75rem;">{{ $visite->motif }}</div>
                                </td>
                                <td class="text-start small fw-bold text-dark">
>>>>>>> 483820c (Mise à jour 02/03/2026)
                                    {{ optional($visite->agent)->nom_complet ?? optional($visite->agent)->nom ?? 'N/A' }}
                                </td>
                                <td class="text-center">
                                    @php
                                        $st = strtolower($visite->statut ?? '');
<<<<<<< HEAD
                                        $isSorti = in_array($st, ['terminee', 'termine', 'sorti', 'cloturé', 'cloturee']);
                                    @endphp
                                    @if($isSorti)
                                        <span class="badge rounded-pill bg-success text-white px-3 py-2 w-100 border-0 shadow-none" style="font-size: 0.7rem; font-weight: 800;">SORTI</span>
                                    @else
                                        <span class="badge rounded-pill bg-warning text-dark px-3 py-2 w-100 border-0 shadow-none" style="font-size: 0.7rem; font-weight: 800;">PRÉSENT</span>
                                    @endif
=======
                                        $isSorti = in_array($st, ['terminee', 'termine', 'sorti', 'cloturé', 'cloturee']) || !empty($visite->heure_sortie);
                                    @endphp
                                    <span class="badge rounded-pill {{ $isSorti ? 'bg-success text-white' : 'bg-warning text-dark' }} px-2 py-2 w-100 border-0" style="font-size: 0.65rem; font-weight: 800;">
                                        {{ $isSorti ? 'SORTI' : 'PRÉSENT' }}
                                    </span>
>>>>>>> 483820c (Mise à jour 02/03/2026)
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5">
<<<<<<< HEAD
                                    <i class="bi bi-person-x display-4 text-muted opacity-25"></i>
                                    <p class="text-dark mt-3 fw-bold">Aucune donnée enregistrée pour cette période.</p>
=======
                                    <p class="text-dark mt-3 fw-bold">Aucune visite enregistrée pour cette période.</p>
>>>>>>> 483820c (Mise à jour 02/03/2026)
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
<<<<<<< HEAD
=======
            
            {{-- 5. SIGNATURES --}}
            <div class="row mt-5 d-none d-print-flex">
                <div class="col-6 text-center">
                    <p class="small fw-bold text-uppercase border-bottom d-inline-block px-4">Le Chef de Poste</p>
                </div>
                <div class="col-6 text-center">
                    <p class="small fw-bold text-uppercase border-bottom d-inline-block px-4">La Direction Sécurité</p>
                </div>
            </div>
>>>>>>> 483820c (Mise à jour 02/03/2026)
        </div>
    </div>
</div>

{{-- SCRIPT DE REDIRECTION --}}
<script>
document.addEventListener('DOMContentLoaded', function() {
    const reportType = document.getElementById('reportType');
<<<<<<< HEAD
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
                
=======
    if (reportType) {
        reportType.addEventListener('change', function() {
            const type = this.value;
            const d1 = document.getElementById('date_debut').value;
            const d2 = document.getElementById('date_fin').value;
            let url = (type === 'rendezvous') ? "{{ route('rapports.rendez_vous.periodique') }}" : "{{ route('rapports.visites.periodique') }}";
>>>>>>> 483820c (Mise à jour 02/03/2026)
            window.location.href = `${url}?date_debut=${d1}&date_fin=${d2}`;
        });
    }
});
</script>

<style>
<<<<<<< HEAD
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
=======
    :root { --fcpb-green: #198754; }
    .text-success { color: var(--fcpb-green) !important; }
    .btn-success { background-color: var(--fcpb-green) !important; border-color: var(--fcpb-green) !important; }
    .bg-success { background-color: var(--fcpb-green) !important; }
    .border-success { border-color: var(--fcpb-green) !important; }

    .table td, .table th { 
        color: #000 !important; 
        font-size: 0.82rem !important; 
        padding: 10px 8px !important;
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
>>>>>>> 483820c (Mise à jour 02/03/2026)
    }
</style>
@endsection