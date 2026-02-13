@extends('layouts.principal')

@section('title', 'Détails - ' . $salle->nom)

@section('contenu')
<div class="container py-4">
    {{-- En-tête avec retour et Export --}}
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div class="d-flex align-items-center">
            <a href="{{ route('salles.index') }}" class="btn btn-light rounded-circle me-3 shadow-sm border">
                <i class="bi bi-arrow-left"></i>
            </a>
            <div>
                <h2 class="fw-bold mb-0">{{ $salle->nom }}</h2>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="{{ route('salles.index') }}" class="text-decoration-none">Salles</a></li>
                        <li class="breadcrumb-item active">{{ $salle->nom }}</li>
                    </ol>
                </nav>
            </div>
        </div>
        
        {{-- BOUTON EXPORT PDF - Utilise la route 'salles.pdf' définie dans web.php --}}
        <a href="{{ route('salles.pdf', $salle->id) }}" class="btn btn-danger shadow-sm px-4 rounded-pill">
            <i class="bi bi-file-earmark-pdf-fill me-2"></i>Exporter la fiche
        </a>
    </div>

    <div class="row g-4">
        {{-- 1. CARTE D'INFOS GÉNÉRALES --}}
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-body p-4">
                    <h5 class="fw-bold border-bottom pb-3 mb-3">État du Bureau</h5>
                    
                    <div class="mb-4">
                        <label class="text-muted small d-block mb-1 text-uppercase fw-bold">Localisation</label>
                        <span class="fs-5 fw-bold text-dark"><i class="bi bi-building me-2 text-primary"></i>{{ $salle->etage }}</span>
                    </div>

                    <div class="mb-4">
                        <label class="text-muted small d-block mb-1 text-uppercase fw-bold">Capacité Totale</label>
                        <span class="fs-5 fw-bold text-dark"><i class="bi bi-people me-2 text-primary"></i>{{ $salle->capacite }} places</span>
                    </div>

                    <div class="mb-4">
                        <label class="text-muted small d-block mb-1 text-uppercase fw-bold">Occupation Visiteurs</label>
                        <div class="progress mt-2 mb-1" style="height: 8px;">
                            @php 
                                $occupants = (int) $salle->places_occupees;
                                $capacite = (int) $salle->capacite;
                                $pourcentage = ($capacite > 0) ? ($occupants / $capacite) * 100 : 0; 
                            @endphp
                            <div class="progress-bar {{ $pourcentage >= 100 ? 'bg-danger' : ($pourcentage >= 80 ? 'bg-warning' : 'bg-primary') }}" role="progressbar" style="width: {{ $pourcentage }}%"></div>
                        </div>
                        <small class="fw-bold {{ $pourcentage >= 100 ? 'text-danger' : 'text-primary' }}">
                            {{ $occupants }} / {{ $capacite }} places occupées
                        </small>
                    </div>

                    <div class="mb-0">
                        <label class="text-muted small d-block mb-2 text-uppercase fw-bold">Statut Actuel</label>
                        @php
                            $statusClean = trim($salle->statut);
                            $badgeClass = match(true) {
                                $statusClean === 'Libre' => 'success',
                                in_array($statusClean, ['Occupée', 'Occupee', 'Occupé']) => 'danger',
                                $statusClean === 'Maintenance' => 'secondary',
                                str_contains($statusClean, 'Partiel') => 'info',
                                default => 'dark'
                            };
                        @endphp
                        <span class="badge rounded-pill bg-{{ $badgeClass }} px-4 py-2 fs-6">
                            {{ $salle->statut }}
                        </span>
                    </div>
                </div>
            </div>

            {{-- 2. BLOC AGENTS AFFECTÉS --}}
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <h5 class="fw-bold border-bottom pb-3 mb-3 text-primary">Agents du bureau</h5>
                    @forelse($salle->agents as $agent)
                        <div class="d-flex align-items-center mb-3">
                            <div class="avatar-sm bg-primary-subtle text-primary rounded-circle p-2 me-3 text-center" style="width: 40px; height: 40px; line-height: 24px;">
                                <i class="bi bi-person-badge-fill"></i>
                            </div>
                            <div>
                                <h6 class="mb-0 fw-bold">{{ $agent->nom }} {{ $agent->prenom }}</h6>
                                <small class="text-muted">{{ $agent->fonction ?? 'Agent titulaire' }}</small>
                            </div>
                        </div>
                    @empty
                        <p class="text-muted small fst-italic">Aucun agent affecté à ce bureau.</p>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- 3. LISTE DES VISITEURS EN COURS --}}
        <div class="col-md-8">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-header bg-white border-0 py-4 px-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="fw-bold mb-0">Visiteurs Actuellement Présents</h5>
                        <span class="badge bg-light text-dark border px-3 rounded-pill">{{ $salle->visites->count() }} présent(s)</span>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead class="table-light">
                            <tr class="small text-uppercase text-muted">
                                <th class="ps-4">Visiteur</th>
                                <th>Arrivé à</th>
                                <th class="text-end pe-4">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($salle->visites as $visite)
                            <tr>
                                <td class="ps-4">
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-sm bg-light rounded-circle border p-2 me-3" style="width: 35px; height: 35px; text-align: center; line-height: 18px;">
                                            <i class="bi bi-person text-primary"></i>
                                        </div>
                                        <div>
                                            <div class="fw-bold text-dark">{{ $visite->visiteur->nom }} {{ $visite->visiteur->prenom }}</div>
                                            <small class="text-muted">Badge: {{ $visite->badge->code ?? 'N/A' }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td class="fw-bold text-muted">
                                    {{ $visite->heure_entree ? \Carbon\Carbon::parse($visite->heure_entree)->format('H:i') : '--:--' }}
                                </td>
                                <td class="text-end pe-4">
                                    <form action="{{ route('visites.terminer', $visite->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-3" onclick="return confirm('Voulez-vous clôturer cette visite ?')">
                                            <i class="bi bi-door-open me-1"></i>Clôturer
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="3" class="text-center py-5">
                                    <div class="py-4">
                                        <i class="bi bi-person-x text-muted opacity-25" style="font-size: 4rem;"></i>
                                        <p class="mt-3 text-muted">Aucun visiteur externe dans cette salle.</p>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection