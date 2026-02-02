@extends('layouts.principal')

@section('contenu')
<div class="container-fluid py-4">
    
    {{-- 1. BARRE D'OUTILS ET FILTRES (Cachée à l'impression) --}}
    <div class="d-print-none card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <form action="{{ route('rapports.journalier') }}" method="GET" class="d-flex align-items-center">
                        <label class="fw-bold me-3 mb-0">Date du rapport :</label>
                        <input type="date" name="date" class="form-control rounded-pill shadow-sm w-auto" 
                               value="{{ $date }}" onchange="this.form.submit()">
                    </form>
                </div>
                <div class="col-md-6 text-md-end mt-3 mt-md-0">
                    <button type="button" onclick="window.print()" class="btn btn-dark rounded-pill px-4 shadow-sm">
                        <i class="bi bi-printer me-2"></i>Imprimer le Registre
                    </button>
                    {{-- CORRECTION : Lien vers la route d'export Excel avec le paramètre date --}}
                    <a href="{{ route('rapports.export.excel', ['date' => $date]) }}" class="btn btn-outline-success rounded-pill px-4 shadow-sm ms-2">
                        <i class="bi bi-file-earmark-excel me-2"></i>Exporter Excel
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- 2. ZONE DU RAPPORT (CONTENU IMPRIMABLE) --}}
    <div class="card border-0 shadow-lg rounded-4 p-4 p-md-5 bg-white">
        
        {{-- En-tête officiel --}}
        <div class="row mb-5 align-items-center border-bottom pb-4">
            <div class="col-8">
                <h2 class="fw-bold text-dark mb-0">REGISTRE JOURNALIER DES VISITES</h2>
                <p class="text-muted mb-0 fs-5">Journal du : <span class="text-primary fw-bold">{{ \Carbon\Carbon::parse($date)->translatedFormat('l d F Y') }}</span></p>
            </div>
            <div class="col-4 text-end">
                <div class="bg-light d-inline-block p-3 rounded-3 mb-2">
                    {{-- Remplacez par l'URL de votre logo --}}
                    <span class="fw-bold text-primary">GESTION SÉCURITÉ</span>
                </div>
                <p class="small text-muted mb-0">Registre Officiel</p>
            </div>
        </div>

        {{-- 3. CARTES DE SYNTHÈSE (KPIs) --}}
        <div class="row g-3 mb-5 text-center">
            <div class="col-6 col-md-3">
                <div class="p-3 border rounded-4 bg-light shadow-sm">
                    <h6 class="text-muted small text-uppercase fw-bold">Total Entrées</h6>
                    <h2 class="fw-bold text-dark mb-0">{{ $stats['total'] }}</h2>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="p-3 border border-success rounded-4 bg-success-subtle shadow-sm">
                    <h6 class="text-success small text-uppercase fw-bold">Sortis</h6>
                    <h2 class="fw-bold text-success mb-0">{{ $stats['terminees'] }}</h2>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="p-3 border border-warning rounded-4 bg-warning-subtle shadow-sm">
                    <h6 class="text-warning small text-uppercase fw-bold">Présents</h6>
                    <h2 class="fw-bold text-warning mb-0">{{ $stats['en_cours'] }}</h2>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="p-3 border rounded-4 bg-light shadow-sm">
                    <h6 class="text-muted small text-uppercase fw-bold">Taux de Sortie</h6>
                    <h2 class="fw-bold text-dark mb-0">
                        {{ $stats['total'] > 0 ? round(($stats['terminees'] / $stats['total']) * 100) : 0 }}%
                    </h2>
                </div>
            </div>
        </div>

        {{-- 4. TABLEAU DÉTAILLÉ --}}
        <div class="table-responsive">
            <table class="table table-bordered align-middle">
                <thead class="bg-light text-center text-uppercase small fw-bold">
                    <tr>
                        <th style="width: 80px;">Heure</th>
                        <th>Identité du Visiteur</th>
                        <th>Société / Entreprise</th>
                        <th>Motif de la Visite</th>
                        <th>Hôte (Agent)</th>
                        <th style="width: 120px;">Statut</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($visites as $visite)
                    <tr>
                        <td class="text-center fw-bold">{{ $visite->created_at->format('H:i') }}</td>
                        <td>
                            <div class="fw-bold text-dark">{{ $visite->visiteur->nom_complet }}</div>
                            <small class="text-muted">{{ $visite->visiteur->numero_piece }}</small>
                        </td>
                        <td>{{ $visite->visiteur->entreprise ?? 'N/A' }}</td>
                        <td>{{ $visite->motif }}</td>
                        <td>{{ $visite->user->name ?? 'Système' }}</td>
                        <td class="text-center">
                            @if($visite->statut === 'terminee')
                                <span class="badge bg-success-subtle text-success border border-success px-3 rounded-pill">Sorti</span>
                            @else
                                <span class="badge bg-warning-subtle text-warning border border-warning px-3 rounded-pill">Présent</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted fst-italic">
                            Aucune visite enregistrée pour cette journée.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- 5. ESPACE SIGNATURES --}}
        <div class="d-none d-print-block mt-5 pt-4">
            <div class="row text-center mt-5">
                <div class="col-4">
                    <p class="fw-bold mb-5">L'Agent de Sécurité</p>
                    <div class="mx-auto" style="border-bottom: 2px dotted #000; width: 150px;"></div>
                </div>
                <div class="col-4">
                    <p class="fw-bold mb-5">Le Superviseur</p>
                    <div class="mx-auto" style="border-bottom: 2px dotted #000; width: 150px;"></div>
                </div>
                <div class="col-4">
                    <p class="fw-bold mb-5">La Direction</p>
                    <div class="mx-auto" style="border-bottom: 2px dotted #000; width: 150px;"></div>
                </div>
            </div>
            <div class="mt-5 text-center small text-muted">
                Document certifié conforme, généré le {{ now()->format('d/m/Y à H:i') }}
            </div>
        </div>
    </div>
</div>

{{-- 6. CSS SPÉCIFIQUE IMPRESSION --}}
<style>
@media print {
    .d-print-none, .sidebar, .navbar, .footer {
        display: none !important;
    }
    
    body {
        background-color: white !important;
        margin: 0 !important;
        padding: 0 !important;
    }

    .container-fluid {
        width: 100% !important;
        padding: 0 !important;
    }

    .card {
        box-shadow: none !important;
        border: none !important;
    }

    .table th {
        background-color: #f8f9fa !important;
        -webkit-print-color-adjust: exact;
    }

    * {
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
    }
}
</style>
@endsection