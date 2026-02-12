@extends('layouts.principal')

@section('title', 'Rapport Journalier RDV')

@section('contenu')
<div class="container-fluid py-4">
    
    {{-- 1. BARRE D'OUTILS ET FILTRES (Cachée à l'impression) --}}
    <div class="d-print-none card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body">
            <div class="row align-items-center">
                <div class="col-md-8">
                    {{-- ID ajouté pour le script JS et correction de l'action --}}
                    <form id="filterForm" action="{{ route('rapports.rendezvous.journalier') }}" method="GET" class="d-flex flex-wrap align-items-center gap-3">
                        <div class="d-flex align-items-center">
                            <label class="fw-bold me-2 mb-0 text-dark">Rapport :</label>
                            <div class="input-group input-group-sm shadow-sm rounded-pill overflow-hidden" style="width: 220px;">
                                {{-- L'ID reportType est crucial pour la redirection automatique --}}
                                <select id="reportType" class="form-select border-0 fw-bold text-primary bg-light">
                                    <option value="visites">📋 REGISTRE VISITES</option>
                                    <option value="rendezvous" selected>📅 REGISTRE RDV</option>
                                </select>
                            </div>
                        </div>

                        <div class="d-flex align-items-center">
                            <label class="fw-bold me-2 mb-0 text-dark">Date :</label>
                            <input type="date" name="date" id="reportDate" class="form-control form-control-sm rounded-pill shadow-sm w-auto border-0 bg-light px-3 fw-bold" 
                                   value="{{ $date }}" onchange="this.form.submit()">
                        </div>
                    </form>
                </div>
                <div class="col-md-4 text-md-end mt-3 mt-md-0">
                    <button type="button" onclick="window.print()" class="btn btn-dark btn-sm rounded-pill px-4 shadow-sm">
                        <i class="bi bi-printer me-2"></i>Imprimer
                    </button>
                    {{-- CORRECTION : Route mise en conformité avec web.php (rapports.rendezvous.export.excel) --}}
                    <a href="{{ route('rapports.rendezvous.export.excel', ['date' => $date]) }}" class="btn btn-outline-success btn-sm rounded-pill px-4 shadow-sm ms-2">
                        <i class="bi bi-file-earmark-excel me-2"></i>Excel
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- 2. ZONE DU RAPPORT (CONTENU IMPRIMABLE) --}}
    <div class="card border-0 shadow-lg rounded-4 overflow-hidden bg-white shadow-print-none">
        <div class="card-body p-4 p-md-5">
            
            {{-- En-tête du document --}}
            <div class="d-flex justify-content-between align-items-start mb-5 border-bottom pb-4">
                <div>
                    <h1 class="fw-bold text-dark text-uppercase mb-1" style="letter-spacing: -0.5px; font-size: 1.8rem;">REGISTRE JOURNALIER DES RENDEZ-VOUS</h1>
                    <p class="fs-5 mb-0 text-muted">Journal du : <span class="text-primary fw-bold text-capitalize">{{ $stats['periode'] ?? \Carbon\Carbon::parse($date)->translatedFormat('l d F Y') }}</span></p>
                </div>
                <div class="text-end">
                    <span class="badge bg-primary px-3 py-2 rounded-3 text-uppercase fw-bold mb-2">GESTION SÉCURITÉ</span>
                    <p class="small text-dark fw-bold mb-0">Registre Officiel FCPB</p>
                </div>
            </div>

            {{-- 3. CARTES DE SYNTHÈSE (KPIs) --}}
            <div class="row g-3 mb-5 text-center">
                <div class="col-6 col-md-3">
                    <div class="p-3 border rounded-4 bg-light shadow-sm border-start border-4 border-secondary">
                        <h6 class="text-muted small text-uppercase fw-bold">Total RDV</h6>
                        <h2 class="fw-bold text-dark mb-0">{{ $stats['total'] ?? 0 }}</h2>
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
                <table class="table table-hover align-middle border-top">
                    <thead class="table-light">
                        <tr class="text-uppercase small fw-bolder text-dark">
                            <th class="py-3 text-center" style="width: 100px;">Heure</th>
                            <th>Identité du Visiteur</th>
                            <th>Société / Entreprise</th>
                            <th>Objet du Rendez-vous</th>
                            <th>Hôte (Agent)</th>
                            <th class="text-center" style="width: 150px;">Statut</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($rendezVous as $rdv)
                        <tr>
                            <td class="text-center fw-bold text-primary fs-6">
                                {{ $rdv->heure_debut ? \Carbon\Carbon::parse($rdv->heure_debut)->format('H:i') : '--:--' }}
                            </td>
                            <td>
                                <div class="fw-bold text-dark text-uppercase fs-6">
                                    {{ $rdv->visiteur->nom ?? 'N/A' }} {{ $rdv->visiteur->prenom ?? '' }}
                                </div>
                                <small class="text-dark">
                                    <i class="bi bi-telephone me-1"></i>{{ $rdv->visiteur->telephone ?? '---' }}
                                </small>
                            </td>
                            <td>
                                <span class="badge bg-white text-dark border border-secondary px-2 py-1 fw-bold">
                                    {{ $rdv->visiteur->entreprise ?? 'PARTICULIER' }}
                                </span>
                            </td>
                            <td class="text-dark" style="font-size: 0.9rem;">
                                {{ $rdv->objet ?? 'Non spécifié' }}
                            </td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <span class="fw-bold text-dark fs-6">
                                        {{ $rdv->agent->nom_complet ?? ($rdv->agent->nom ?? ($rdv->nom_hote ?? 'N/A')) }}
                                    </span>
                                </div>
                            </td>
                            <td class="text-center">
                                @php
                                    $statut_clean = strtolower($rdv->statut);
                                    $color = match(true) {
                                        str_contains($statut_clean, 'confirme'), str_contains($statut_clean, 'termine'), str_contains($statut_clean, 'honore') => 'success',
                                        str_contains($statut_clean, 'attente'), str_contains($statut_clean, 'planifie') => 'warning',
                                        str_contains($statut_clean, 'annule'), str_contains($statut_clean, 'refuse') => 'danger',
                                        default => 'secondary'
                                    };
                                @endphp
                                <span class="badge rounded-pill bg-{{ $color }} text-white px-3 py-2 w-100 shadow-none border-0" style="font-size: 0.75rem; font-weight: 800;">
                                    {{ strtoupper($rdv->statut) }}
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <i class="bi bi-calendar-x display-4 text-muted opacity-25"></i>
                                <p class="text-dark mt-3 fw-bold">Aucun rendez-vous enregistré pour cette date.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- 5. ESPACE SIGNATURES --}}
            <div class="d-none d-print-block mt-5 pt-4">
                <div class="row text-center">
                    <div class="col-4">
                        <p class="fw-bold text-dark mb-5">L'Agent de Sécurité</p>
                        <div class="mx-auto border-bottom border-dark" style="width: 150px; border-bottom-style: dotted !important;"></div>
                    </div>
                    <div class="col-4">
                        <p class="fw-bold text-dark mb-5">Le Superviseur</p>
                        <div class="mx-auto border-bottom border-dark" style="width: 150px; border-bottom-style: dotted !important;"></div>
                    </div>
                    <div class="col-4">
                        <p class="fw-bold text-dark mb-5">La Direction / Cachet</p>
                        <div class="mx-auto border-bottom border-dark" style="width: 150px; border-bottom-style: dotted !important;"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- SCRIPT DE REDIRECTION AUTOMATIQUE (Correction du bug de retour aux visites) --}}
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const reportType = document.getElementById('reportType');
        const reportDate = document.getElementById('reportDate');

        if (reportType) {
            reportType.addEventListener('change', function() {
                const type = this.value;
                const date = reportDate.value;
                
                let url = "";
                if (type === 'visites') {
                    url = "{{ route('rapports.visites.journalier') }}";
                } else {
                    url = "{{ route('rapports.rendezvous.journalier') }}";
                }

                // Redirection forcée vers l'URL spécifique
                window.location.href = `${url}?date=${date}`;
            });
        }
    });
</script>

<style>
    /* 1. Amélioration lisibilité écran */
    .table td, .table th {
        color: #000 !important;
        font-size: 0.95rem !important;
        padding-top: 15px !important;
        padding-bottom: 15px !important;
    }
    .fw-bolder { font-weight: 800 !important; }

    /* 2. Configuration Impression */
    @media print {
        @page { size: landscape; margin: 0.8cm; }
        .d-print-none { display: none !important; }
        body { background: white !important; font-family: 'Segoe UI', Arial, sans-serif !important; }
        .card { border: 1px solid #eee !important; box-shadow: none !important; }
        .table th { background-color: #f8f9fa !important; -webkit-print-color-adjust: exact; }
        .table td, .table th { border: 1px solid #ccc !important; color: #000 !important; }
        .badge { 
            border: 1px solid #333 !important; 
            color: #000 !important; 
            background: white !important; 
            text-transform: uppercase !important;
            font-size: 9pt !important;
        }
        .text-primary { color: #000 !important; }
        * { -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; }
    }
</style>
@endsection