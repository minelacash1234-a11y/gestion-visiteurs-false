@extends('layouts.principal')

@section('contenu')
<div class="container-fluid py-4">
    
    {{-- 1. FILTRES ET ACTIONS (Cachés à l'impression) --}}
    <div class="d-print-none card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body">
            <div class="row align-items-center">
                <div class="col-md-5">
                    <form action="{{ route('rapports.mensuel') }}" method="GET" class="d-flex align-items-center">
                        <label class="fw-bold me-3 mb-0 text-nowrap">Mois d'analyse :</label>
                        <input type="month" name="mois" class="form-control rounded-pill shadow-sm" 
                               value="{{ $mois }}" onchange="this.form.submit()">
                    </form>
                </div>
                <div class="col-md-7 text-md-end mt-3 mt-md-0">
                    <button type="button" onclick="window.print()" class="btn btn-primary rounded-pill px-4 shadow-sm">
                        <i class="bi bi-printer me-2"></i>Imprimer le Rapport Mensuel
                    </button>
                    <a href="{{ route('tableau_de_bord.index') }}" class="btn btn-outline-secondary rounded-pill px-4 ms-2">
                        Retour au Dashboard
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- 2. ZONE DU RAPPORT --}}
    <div class="card border-0 shadow-lg rounded-4 p-4 p-md-5 bg-white">
        
        {{-- En-tête du Rapport --}}
        <div class="row mb-5 align-items-center border-bottom pb-4">
            <div class="col-md-8">
                <h2 class="fw-bold text-dark mb-0 text-uppercase">Rapport Mensuel d'Activité</h2>
                <p class="text-muted mb-0 fs-5">
                    Période : <span class="text-primary fw-bold">{{ \Carbon\Carbon::parse($mois)->translatedFormat('F Y') }}</span>
                </p>
            </div>
            <div class="col-md-4 text-md-end mt-3 mt-md-0">
                <div class="bg-light d-inline-block p-3 rounded-3">
                    <h5 class="fw-bold text-primary mb-0">GESTION VISITEURS</h5>
                </div>
                <p class="small text-muted mt-2">Émis le : {{ now()->format('d/m/Y') }}</p>
            </div>
        </div>

        {{-- 3. INDICATEURS CLÉS (KPIs) --}}
        <div class="row g-4 mb-5">
            <div class="col-md-3">
                <div class="card border-0 bg-primary bg-gradient text-white rounded-4 p-3 shadow-sm">
                    <p class="small text-uppercase mb-1 opacity-75">Total Visites</p>
                    <h2 class="fw-bold mb-0">{{ $visites->count() }}</h2>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 bg-success bg-gradient text-white rounded-4 p-3 shadow-sm">
                    <p class="small text-uppercase mb-1 opacity-75">Visites Terminées</p>
                    <h2 class="fw-bold mb-0">{{ $visites->where('statut', 'terminee')->count() }}</h2>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 bg-info bg-gradient text-white rounded-4 p-3 shadow-sm">
                    <p class="small text-uppercase mb-1 opacity-75">Moyenne / Jour</p>
                    <h2 class="fw-bold mb-0">{{ round($visites->count() / 30, 1) }}</h2>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 bg-secondary bg-gradient text-white rounded-4 p-3 shadow-sm">
                    <p class="small text-uppercase mb-1 opacity-75">Entreprises reçues</p>
                    <h2 class="fw-bold mb-0">{{ $visites->pluck('visiteur.entreprise')->unique()->count() }}</h2>
                </div>
            </div>
        </div>

        {{-- 4. TABLEAU DES DONNÉES --}}
        <div class="table-responsive mt-4">
            <table class="table table-hover align-middle border">
                <thead class="table-light text-uppercase small fw-bold">
                    <tr>
                        <th class="ps-3">Date</th>
                        <th>Visiteur</th>
                        <th>Entreprise</th>
                        <th>Motif / Objet</th>
                        <th>Hôte (Agent)</th>
                        <th class="text-center">Statut</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($visites as $visite)
                    <tr>
                        <td class="ps-3">{{ $visite->created_at->format('d/m/Y') }}</td>
                        <td>
                            <div class="fw-bold">{{ $visite->visiteur->nom_complet }}</div>
                        </td>
                        <td>{{ $visite->visiteur->entreprise ?? 'Particulier' }}</td>
                        <td>{{ Str::limit($visite->motif, 40) }}</td>
                        <td>{{ $visite->user->name ?? 'N/A' }}</td>
                        <td class="text-center">
                            @if($visite->statut === 'terminee')
                                <span class="badge bg-success-subtle text-success border border-success rounded-pill px-3">Sorti</span>
                            @else
                                <span class="badge bg-warning-subtle text-warning border border-warning rounded-pill px-3">En cours</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">
                            <i class="bi bi-folder-x display-4 d-block mb-3"></i>
                            Aucune donnée pour ce mois.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- 5. BLOC DE VALIDATION (Impression) --}}
        <div class="d-none d-print-block mt-5 pt-5">
            <div class="row text-center">
                <div class="col-6">
                    <p class="fw-bold mb-5">Visa du Responsable Sécurité</p>
                    <div class="mx-auto" style="border-bottom: 1px solid #000; width: 200px; height: 100px;"></div>
                </div>
                <div class="col-6">
                    <p class="fw-bold mb-5">Visa de la Direction Générale</p>
                    <div class="mx-auto" style="border-bottom: 1px solid #000; width: 200px; height: 100px;"></div>
                </div>
            </div>
            <p class="text-center mt-5 small text-muted italic">Ce document fait foi d'archive pour le mois de {{ \Carbon\Carbon::parse($mois)->translatedFormat('F Y') }}.</p>
        </div>
    </div>
</div>

<style>
@media print {
    .d-print-none { display: none !important; }
    body { background-color: white !important; font-size: 12px; }
    .card { box-shadow: none !important; border: none !important; padding: 0 !important; }
    .table th { background-color: #f8f9fa !important; -webkit-print-color-adjust: exact; }
    .badge { border: 1px solid #ccc !important; color: black !important; }
}
</style>
@endsection