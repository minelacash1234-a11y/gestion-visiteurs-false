@extends('layouts.principal')

@section('contenu')
<div class="container-fluid py-4">
    
    {{-- 1. FILTRES HEBDOMADAIRES (Cachés à l'impression) --}}
    <div class="d-print-none card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body">
            <form action="{{ route('rapports.hebdomadaire') }}" method="GET" class="row align-items-center">
                <div class="col-md-5">
                    <label class="form-label fw-bold">Sélectionner la semaine (Année - Semaine)</label>
                    <input type="week" name="semaine" class="form-control rounded-pill shadow-sm" 
                           value="{{ $semaineInput }}" onchange="this.form.submit()">
                </div>
                <div class="col-md-7 text-md-end mt-4">
                    <button type="button" onclick="window.print()" class="btn btn-dark rounded-pill px-4">
                        <i class="bi bi-printer me-2"></i>Imprimer la Semaine
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- 2. ZONE DU RAPPORT --}}
    <div class="card border-0 shadow-lg rounded-4 p-4 p-md-5">
        
        <div class="text-center mb-5">
            <h2 class="fw-bold text-uppercase mb-1">Rapport Hebdomadaire</h2>
            <p class="text-muted">Analyse de performance et flux des visiteurs</p>
            <div class="badge bg-primary px-4 py-2 rounded-pill">
                Semaine {{ substr($semaineInput, 6) }} - {{ substr($semaineInput, 0, 4) }}
            </div>
        </div>

        {{-- 3. RÉSUMÉ DE LA SEMAINE --}}
        <div class="row g-3 mb-5">
            <div class="col-md-6">
                <div class="p-4 bg-light rounded-4 h-100">
                    <h6 class="fw-bold text-muted mb-3">RÉPARTITION PAR STATUT</h6>
                    @php
                        $total = $visites->count();
                        $terminees = $visites->where('statut', 'terminee')->count();
                        $enCours = $visites->where('statut', 'en_cours')->count();
                        $percentTerminee = $total > 0 ? ($terminees / $total) * 100 : 0;
                    @endphp
                    
                    <div class="mb-2 d-flex justify-content-between">
                        <span>Visites terminées</span>
                        <span class="fw-bold">{{ $terminees }}</span>
                    </div>
                    <div class="progress rounded-pill mb-3" style="height: 10px;">
                        <div class="progress-bar bg-success" style="width: {{ $percentTerminee }}%"></div>
                    </div>

                    <div class="mb-2 d-flex justify-content-between">
                        <span>Visites en cours (Restantes)</span>
                        <span class="fw-bold">{{ $enCours }}</span>
                    </div>
                    <div class="progress rounded-pill" style="height: 10px;">
                        <div class="progress-bar bg-warning" style="width: {{ $total > 0 ? ($enCours / $total) * 100 : 0 }}%"></div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6 text-center">
                <div class="p-4 border rounded-4 h-100 d-flex flex-column justify-content-center">
                    <h1 class="display-4 fw-bold text-primary mb-0">{{ $total }}</h1>
                    <p class="text-muted text-uppercase small">Total des entrées cette semaine</p>
                </div>
            </div>
        </div>

        {{-- 4. TABLEAU DES MOUVEMENTS --}}
        <div class="table-responsive">
            <table class="table table-sm table-hover align-middle border-top">
                <thead class="table-light">
                    <tr>
                        <th class="py-3 ps-3">Date</th>
                        <th>Visiteur</th>
                        <th>Motif</th>
                        <th>Entrée</th>
                        <th>Sortie</th>
                        <th>Agent</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($visites->sortBy('created_at') as $visite)
                    <tr>
                        <td class="ps-3">{{ $visite->created_at->translatedFormat('D d M') }}</td>
                        <td class="fw-bold">{{ $visite->visiteur->nom_complet }}</td>
                        <td class="small">{{ $visite->motif }}</td>
                        <td>{{ $visite->created_at->format('H:i') }}</td>
                        <td>
                            @if($visite->statut === 'terminee')
                                {{ $visite->updated_at->format('H:i') }}
                            @else
                                <span class="text-danger small">Non sortie</span>
                            @endif
                        </td>
                        <td>{{ $visite->user->name ?? 'N/A' }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-5">Aucune activité enregistrée pour cette semaine.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- 5. PIED DE PAGE IMPRIMABLE --}}
        <div class="d-none d-print-block mt-5">
            <div class="d-flex justify-content-between border-top pt-4">
                <p class="small">Rapport généré le {{ now()->format('d/m/Y') }}</p>
                <p class="small">Page 1 / 1</p>
            </div>
        </div>
    </div>
</div>

<style>
@media print {
    .d-print-none { display: none !important; }
    .card { border: none !important; box-shadow: none !important; }
    .progress { border: 1px solid #ddd; }
}
</style>
@endsection