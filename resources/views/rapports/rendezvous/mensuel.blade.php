@extends('layouts.principal')

@section('title', 'Rapport Mensuel des Rendez-vous')

@section('contenu')
<div class="container-fluid py-4">
    {{-- 1. En-tête et Sélecteurs --}}
    <div class="row mb-4 align-items-center">
        <div class="col-md-6">
            <h3 class="fw-bold text-dark text-uppercase">
                <i class="bi bi-calendar-range me-2 text-primary"></i>Rapport Mensuel
            </h3>
            <p class="text-muted mb-0">
                Période : <span class="badge bg-primary-subtle text-primary fs-6">{{ \Carbon\Carbon::parse($mois . '-01')->translatedFormat('F Y') }}</span>
            </p>
        </div>
        
        <div class="col-md-6">
            <div class="d-flex justify-content-md-end align-items-center gap-2 d-print-none mt-3 mt-md-0">
                {{-- Formulaire de filtrage --}}
                <form action="{{ route('rapports.rendezvous.mensuel') }}" method="GET" class="d-flex gap-2">
                    <input type="month" name="mois" class="form-control border-primary-subtle shadow-sm rounded-pill" 
                           value="{{ $mois }}" onchange="this.form.submit()">
                </form>

                {{-- Bouton Export Excel --}}
                <a href="{{ route('rapports.rendezvous.export', ['mois' => $mois]) }}" 
                   class="btn btn-success d-flex align-items-center shadow-sm rounded-pill px-3">
                    <i class="bi bi-file-earmark-excel me-2"></i> Excel
                </a>
                
                {{-- Bouton Imprimer --}}
                <button onclick="window.print()" class="btn btn-dark d-flex align-items-center shadow-sm rounded-pill px-3">
                    <i class="bi bi-printer me-2"></i> Imprimer
                </button>
            </div>
        </div>
    </div>

    {{-- 2. Cartes de Statistiques (KPIs) --}}
    <div class="row mb-4 g-3">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm bg-primary text-white rounded-4">
                <div class="card-body p-4 text-center text-md-start">
                    <h6 class="text-uppercase small opacity-75">Total RDV</h6>
                    <h2 class="fw-bold mb-0">{{ number_format($stats['total'], 0, ',', ' ') }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm bg-success text-white rounded-4">
                <div class="card-body p-4 text-center text-md-start">
                    <h6 class="text-uppercase small opacity-75">Confirmés / Terminés</h6>
                    <h2 class="fw-bold mb-0">{{ number_format($stats['confirmes'], 0, ',', ' ') }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm bg-warning text-dark rounded-4">
                <div class="card-body p-4 text-center text-md-start">
                    <h6 class="text-uppercase small opacity-75">En Attente</h6>
                    <h2 class="fw-bold mb-0">{{ number_format($stats['en_attente'], 0, ',', ' ') }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm bg-danger text-white rounded-4">
                <div class="card-body p-4 text-center text-md-start">
                    <h6 class="text-uppercase small opacity-75">Annulés</h6>
                    <h2 class="fw-bold mb-0">{{ number_format($stats['annules'], 0, ',', ' ') }}</h2>
                </div>
            </div>
        </div>
    </div>

    {{-- 3. Tableau des données --}}
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-white">
        <div class="card-header bg-white py-3 border-bottom">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-bold text-secondary">Détails mensuels des rendez-vous</h5>
                <span class="badge bg-light text-dark border">{{ $rendezVous->count() }} résultat(s)</span>
            </div>
        </div>
        <div class="card-body p-0">
            {{-- On passe $rendezVous au tableau partagé --}}
            @include('rapports.rendezvous.journalier_table', ['rendezVous' => $rendezVous])
        </div>
    </div>
</div>

<style>
    .card { transition: all 0.3s ease; }
    @media screen {
        .card:hover { transform: translateY(-5px); }
    }
    .bg-primary-subtle { background-color: #eef2ff !important; }
    
    @media print {
        .d-print-none, .sidebar, .top-header { display: none !important; }
        .main-content { margin-left: 0 !important; padding: 0 !important; }
        .card { box-shadow: none !important; border: 1px solid #dee2e6 !important; }
        body { background: white !important; }
    }
</style>
@endsection