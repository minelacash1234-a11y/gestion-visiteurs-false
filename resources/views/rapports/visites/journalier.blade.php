@extends('layouts.principal')

@section('title', 'Rapport Journalier Visites')

@section('content') 
<div class="container-fluid py-4">
    
    {{-- 1. BARRE D'OUTILS ET FILTRES --}}
    <div class="d-print-none card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <form id="filterForm" action="{{ route('rapports.visites.journalier') }}" method="GET" class="d-flex flex-wrap align-items-center gap-3">
                        <div class="d-flex align-items-center">
                            <label class="fw-bold me-2 mb-0 text-nowrap text-dark">Rapport :</label>
                            <select id="reportType" name="type" class="form-select rounded-pill shadow-sm w-auto fw-bold text-primary">
                                <option value="visites" selected>📋 Visites</option>
                                <option value="rendezvous">📅 Rendez-vous</option>
                            </select>
                        </div>

                        <div class="d-flex align-items-center">
                            <label class="fw-bold me-2 mb-0 text-nowrap text-dark">Date :</label>
                            <input type="date" id="reportDate" name="date" class="form-control rounded-pill shadow-sm w-auto border-0 bg-light fw-bold" 
                                   value="{{ $date ?? date('Y-m-d') }}" onchange="this.form.submit()">
                        </div>
                    </form>
                </div>
                <div class="col-md-4 text-md-end mt-3 mt-md-0">
                    <button type="button" onclick="window.print()" class="btn btn-dark rounded-pill px-4 shadow-sm">
                        <i class="bi bi-printer me-2"></i>Imprimer
                    </button>
                    {{-- Route d'export corrigée selon votre web.php --}}
                    <a href="{{ route('rapports.visites.export.excel', ['date' => $date ?? date('Y-m-d')]) }}" class="btn btn-outline-success rounded-pill px-4 shadow-sm ms-2">
                        <i class="bi bi-file-earmark-excel me-2"></i>Excel
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- 2. ZONE DU RAPPORT --}}
    <div class="card border-0 shadow-lg rounded-4 p-4 p-md-5 bg-white shadow-print-none">
        
        <div class="row mb-5 align-items-center border-bottom pb-4">
            <div class="col-8">
                <h1 class="fw-bold text-dark mb-0 text-uppercase" style="letter-spacing: -0.5px; font-size: 1.8rem;">Registre Journalier des Visites</h1>
                <p class="text-muted mb-0 fs-5">Journal du : <span class="text-primary fw-bold">{{ $stats['periode'] ?? \Carbon\Carbon::parse($date)->translatedFormat('d F Y') }}</span></p>
            </div>
            <div class="col-4 text-end">
                <div class="bg-light d-inline-block p-3 rounded-3 mb-2 border">
                    <span class="fw-bold text-primary">GESTION SÉCURITÉ</span>
                </div>
                <p class="small text-dark fw-bold mb-0 text-uppercase">Registre Officiel FCPB</p>
            </div>
        </div>

        {{-- 3. CARTES DE SYNTHÈSE (KPIs) --}}
        <div class="row g-3 mb-5 text-center">
            <div class="col-6 col-md-3">
                <div class="p-3 border rounded-4 bg-light shadow-sm border-start border-4 border-secondary">
                    <h6 class="text-muted small text-uppercase fw-bold">Total Entrées</h6>
                    <h2 class="fw-bold text-dark mb-0">{{ $stats['total'] ?? 0 }}</h2>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="p-3 border rounded-4 shadow-sm border-start border-4 border-success" style="background-color: #f0fdf4;">
                    <h6 class="text-success small text-uppercase fw-bold">Sortis</h6>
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
                <div class="p-3 border rounded-4 bg-light shadow-sm border-start border-4 border-primary">
                    <h6 class="text-muted small text-uppercase fw-bold">Taux de Sortie</h6>
                    <h2 class="fw-bold text-dark mb-0">
                        {{ (isset($stats['total']) && $stats['total'] > 0) ? round(($stats['terminees'] / $stats['total']) * 100) : 0 }}%
                    </h2>
                </div>
            </div>
        </div>

        {{-- 4. TABLEAU DÉTAILLÉ --}}
        <div class="table-responsive">
            <table class="table table-hover align-middle border-top">
                <thead class="table-light">
                    <tr class="text-uppercase small fw-bold text-dark">
                        <th class="py-3 text-center" style="width: 100px;">Heure</th>
                        <th>Identité du Visiteur</th>
                        <th>Société / Entreprise</th>
                        <th>Motif</th>
                        <th>Hôte (Agent)</th>
                        <th class="text-center" style="width: 150px;">Statut</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($data as $visite)
                        <tr>
                            <td class="text-center fw-bold text-primary">
                                {{ $visite->created_at ? $visite->created_at->format('H:i') : '--:--' }}
                            </td>
                            <td>
                                <div class="fw-bold text-dark text-uppercase">{{ optional($visite->visiteur)->nom_complet ?? 'N/A' }}</div>
                                <small class="text-muted">{{ optional($visite->visiteur)->numero_piece ?? '' }}</small>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-white text-dark border px-2 py-1 fw-bold">{{ optional($visite->visiteur)->entreprise ?? 'PARTICULIER' }}</span>
                            </td>
                            <td class="small">{{ $visite->motif ?? 'Non spécifié' }}</td>
                            <td><span class="fw-bold text-dark">{{ optional($visite->agent)->name ?? optional($visite->user)->name ?? 'N/A' }}</span></td>
                            <td class="text-center">
                                @php
                                    $st = strtolower($visite->statut ?? '');
                                    $isSorti = in_array($st, ['terminee', 'termine', 'sorti', 'cloturé']);
                                @endphp
                                @if($isSorti)
                                    <span class="badge rounded-pill bg-success text-white px-3 py-2 w-100 border-0">SORTI</span>
                                @else
                                    <span class="badge rounded-pill bg-warning text-dark px-3 py-2 w-100 border-0">PRÉSENT</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <p class="text-dark mt-3 fw-bold">Aucune visite enregistrée pour cette journée.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const reportType = document.getElementById('reportType');
    const reportDate = document.getElementById('reportDate');

    if (reportType) {
        reportType.addEventListener('change', function() {
            const selectedValue = this.value;
            const dateValue = reportDate.value;
            
            // Correction des routes pour correspondre à web.php (utilisation de l'underscore _)
            let url = (selectedValue === 'rendezvous') 
                ? "{{ route('rapports.rendez_vous.journalier') }}" 
                : "{{ route('rapports.visites.journalier') }}";
                
            window.location.href = url + "?date=" + dateValue;
        });
    }
});
</script>
@endsection