@extends('layouts.principal')

@section('title', 'Détails - ' . $salle->nom)

@section('contenu')
<div class="container-fluid py-4">
    {{-- En-tête avec retour et Export --}}
    <div class="d-flex align-items-center justify-content-between mb-4 px-3">
        <div class="d-flex align-items-center">
            <a href="{{ route('salles.index') }}" class="btn btn-white rounded-circle me-3 shadow-sm border">
                <i class="bi bi-arrow-left text-primary"></i>
            </a>
            <div>
                <h2 class="fw-bold mb-0 text-dark">{{ $salle->nom }}</h2>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="{{ route('salles.index') }}" class="text-decoration-none">Salles</a></li>
                        <li class="breadcrumb-item active">Fiche d'audit</li>
                    </ol>
                </nav>
            </div>
        </div>
        
        <a href="{{ route('salles.pdf', $salle->id) }}" class="btn btn-danger shadow-sm px-4 rounded-pill">
            <i class="bi bi-file-earmark-pdf-fill me-2"></i>Exporter le rapport d'audit
        </a>
    </div>

    <div class="row g-4">
        {{-- 1. CARTE D'INFOS GÉNÉRALES --}}
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 mb-4 overflow-hidden">
                <div class="card-header bg-primary py-3">
                    <h5 class="card-title mb-0 text-white fw-bold"><i class="bi bi-info-circle me-2"></i>Fiche Technique</h5>
                </div>
                <div class="card-body p-4">
                    <div class="mb-4">
                        <label class="text-muted small d-block mb-1 text-uppercase fw-bold">Localisation & Type</label>
                        <div class="d-flex align-items-center">
                            <span class="fs-5 fw-bold text-dark"><i class="bi bi-building me-2 text-primary"></i>{{ $salle->batiment }}</span>
                            <span class="badge bg-info-subtle text-info ms-2">{{ $salle->type }}</span>
                        </div>
                        <small class="text-muted">{{ $salle->etage == 0 ? 'Rez-de-chaussée' : $salle->etage . 'e étage' }}</small>
                    </div>

                    <div class="mb-4">
                        <label class="text-muted small d-block mb-1 text-uppercase fw-bold">Capacité de Sécurité</label>
                        <span class="fs-5 fw-bold text-dark"><i class="bi bi-shield-check me-2 text-success"></i>Max: {{ $salle->capacite_max }} personnes</span>
                    </div>

                    <div class="mb-4">
                        <label class="text-muted small d-block mb-1 text-uppercase fw-bold">Niveau d'Occupation Actuel</label>
                        @php 
                            $occupants = (int) $salle->places_occupees;
                            $max = (int) $salle->capacite_max;
                            $pourcentage = ($max > 0) ? ($occupants / $max) * 100 : 0; 
                            $color = $pourcentage > 100 ? 'danger' : ($pourcentage >= 80 ? 'warning' : 'success');
                        @endphp
                        
                        <div class="progress mt-2 mb-1" style="height: 12px; border-radius: 10px;">
                            <div class="progress-bar bg-{{ $color }} progress-bar-striped progress-bar-animated" role="progressbar" style="width: {{ min($pourcentage, 100) }}%"></div>
                        </div>
                        
                        <div class="d-flex justify-content-between align-items-center mt-2">
                            <span class="fw-bold text-{{ $color }}">
                                {{ $occupants }} / {{ $max }} places
                            </span>
                            @if($pourcentage > 100)
                                <span class="badge bg-danger animate__animated animate__flash animate__infinite">🚨 SURCHARGE</span>
                            @endif
                        </div>
                    </div>

                    <div class="pt-3 border-top">
                        <label class="text-muted small d-block mb-2 text-uppercase fw-bold">Statut de la Salle</label>
                        <form action="{{ route('salles.updateStatut', $salle->id) }}" method="POST">
                            @csrf
                            <select name="statut" onchange="this.form.submit()" class="form-select border-2 fw-bold text-uppercase shadow-none" style="border-radius: 10px;">
                                <option value="Libre" {{ $salle->statut == 'Libre' ? 'selected' : '' }}>🟢 Libre</option>
                                <option value="Occupée" {{ $salle->statut == 'Occupée' ? 'selected' : '' }}>🔴 Occupée</option>
                                <option value="Maintenance" {{ $salle->statut == 'Maintenance' ? 'selected' : '' }}>🟠 Maintenance</option>
                                <option value="Sécurité" {{ $salle->statut == 'Sécurité' ? 'selected' : '' }}>🔒 Sécurité (Restreint)</option>
                            </select>
                        </form>
                    </div>
                </div>
            </div>

            {{-- 2. BLOC AGENTS AFFECTÉS --}}
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <h5 class="fw-bold border-bottom pb-3 mb-3 text-primary"><i class="bi bi-people me-2"></i>Agents Résidents</h5>
                    @forelse($salle->agents as $agent)
                        <div class="d-flex align-items-center mb-3 p-2 rounded-3 hover-light">
                            <div class="avatar-sm bg-primary-subtle text-primary rounded-circle me-3 d-flex align-items-center justify-content-center" style="width: 45px; height: 45px;">
                                <i class="bi bi-person-badge fs-4"></i>
                            </div>
                            <div>
                                <h6 class="mb-0 fw-bold">{{ $agent->nom }} {{ $agent->prenom }}</h6>
                                <small class="text-muted text-uppercase" style="font-size: 0.7rem;">{{ $agent->fonction ?? 'Agent de Bureau' }}</small>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-3">
                            <p class="text-muted small fst-italic mb-0">Aucun agent affecté à cette unité.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- 3. LISTE DES VISITEURS EN COURS --}}
        <div class="col-md-8">
            <div class="card border-0 shadow-sm rounded-4 h-100 overflow-hidden">
                <div class="card-header bg-white border-0 py-4 px-4 d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="fw-bold mb-0 text-dark">Mouvements en Temps Réel</h5>
                        <small class="text-muted">Visiteurs externes présents dans le bureau</small>
                    </div>
                    <span class="badge bg-primary px-3 rounded-pill">{{ $salle->visites->count() }} Présence(s)</span>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr class="small text-uppercase text-muted">
                                <th class="ps-4">Identité du Visiteur</th>
                                <th>Code Badge</th>
                                <th>Heure d'entrée</th>
                                <th class="text-end pe-4">Action Sécurité</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($salle->visites as $visite)
                            <tr>
                                <td class="ps-4">
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-xs bg-secondary-subtle text-secondary rounded-circle me-3 d-flex align-items-center justify-content-center" style="width: 35px; height: 35px;">
                                            <span class="fw-bold">{{ substr($visite->visiteur->nom, 0, 1) }}</span>
                                        </div>
                                        <div>
                                            <div class="fw-bold text-dark">{{ $visite->visiteur->nom }} {{ $visite->visiteur->prenom }}</div>
                                            <small class="text-muted">{{ $visite->visiteur->telephone }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark border"><i class="bi bi-credit-card-2-front me-1"></i>{{ $visite->badge->code ?? 'N/A' }}</span>
                                </td>
                                <td class="fw-bold">
                                    <i class="bi bi-clock me-1 text-primary"></i>{{ $visite->heure_entree ? \Carbon\Carbon::parse($visite->heure_entree)->format('H:i') : '--:--' }}
                                </td>
                                <td class="text-end pe-4">
                                    <form action="{{ route('visites.terminer', $visite->id) }}" method="POST">
                                        @csrf @method('PATCH')
                                        <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-3" onclick="return confirm('Forcer la sortie du visiteur et libérer le badge ?')">
                                            <i class="bi bi-box-arrow-right me-1"></i>Clôturer
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center py-5">
                                    <div class="py-4">
                                        <i class="bi bi-shield-slash text-muted opacity-25" style="font-size: 4rem;"></i>
                                        <p class="mt-3 text-muted fw-bold">Zone libre de tout visiteur externe.</p>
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