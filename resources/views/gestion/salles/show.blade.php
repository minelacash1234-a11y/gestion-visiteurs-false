@extends('layouts.principal')

@section('title', 'Détails - ' . $salle->nom)

@section('contenu')
<div class="container-fluid py-4">
    {{-- 1. EN-TÊTE : Navigation et Actions --}}
    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between mb-4 px-3 gap-3">
        <div class="d-flex align-items-center">
            <a href="{{ route('salles.index') }}" class="btn btn-white rounded-circle me-3 shadow-sm border">
                <i class="bi bi-arrow-left text-success"></i>
            </a>
            <div>
                <h2 class="fw-bold mb-0 text-dark">{{ $salle->nom }}</h2>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="{{ route('salles.index') }}" class="text-decoration-none text-success">Salles</a></li>
                        <li class="breadcrumb-item active">Fiche d'audit</li>
                    </ol>
                </nav>
            </div>
        </div>
        
        @if(Route::has('salles.pdf'))
        <a href="{{ route('salles.pdf', $salle->id) }}" class="btn btn-danger shadow-sm px-4 rounded-pill">
            <i class="bi bi-file-earmark-pdf-fill me-2"></i>Exporter le rapport d'audit
        </a>
        @endif
    </div>

    {{-- SOLUTION ALTERNATIVE : BLOC ALERTES INTÉGRÉ (Évite l'erreur 500) --}}
    @if (session('success') || session('error') || $errors->any())
        <div class="px-3">
            @if (session('success'))
                <div class="alert alert-success border-0 shadow-sm rounded-3 mb-4 d-flex align-items-center">
                    <i class="bi bi-check-circle-fill me-2 fs-5"></i>
                    <div>{{ session('success') }}</div>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger border-0 shadow-sm rounded-3 mb-4 d-flex align-items-center">
                    <i class="bi bi-exclamation-triangle-fill me-2 fs-5"></i>
                    <div>{{ session('error') }}</div>
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-warning border-0 shadow-sm rounded-3 mb-4">
                    <div class="d-flex align-items-center mb-2">
                        <i class="bi bi-exclamation-circle-fill me-2 fs-5"></i>
                        <strong class="small text-uppercase">Erreurs de validation</strong>
                    </div>
                    <ul class="mb-0 small">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>
    @endif

    <div class="row g-4">
        {{-- 2. COLONNE GAUCHE : INFOS TECHNIQUES --}}
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 mb-4 overflow-hidden">
                <div class="card-header bg-success py-3">
                    <h5 class="card-title mb-0 text-white fw-bold"><i class="bi bi-info-circle me-2"></i>Fiche Technique</h5>
                </div>
                <div class="card-body p-4">
                    <div class="mb-4">
                        <label class="text-muted small d-block mb-1 text-uppercase fw-bold">Localisation & Type</label>
                        <div class="d-flex align-items-center mb-1">
                            <span class="fs-5 fw-bold text-dark text-truncate">
                                <i class="bi bi-building me-2 text-success"></i>{{ $salle->batiment }}
                            </span>
                            <span class="badge bg-success-subtle text-success ms-2 border border-success-subtle">{{ $salle->type }}</span>
                        </div>
                        <small class="text-muted">
                            <i class="bi bi-layers me-1"></i>{{ $salle->etage_full ?? ($salle->etage == 0 ? 'Rez-de-chaussée' : $salle->etage . 'e étage') }}
                        </small>
                    </div>

                    <div class="mb-4">
                        <label class="text-muted small d-block mb-1 text-uppercase fw-bold">Capacité de Sécurité</label>
                        <span class="fs-5 fw-bold text-dark"><i class="bi bi-shield-check me-2 text-success"></i>Max: {{ $salle->capacite_max }} personnes</span>
                    </div>

                    <div class="mb-4">
                        <label class="text-muted small d-block mb-1 text-uppercase fw-bold">Occupation Actuelle</label>
                        @php 
                            $occupantsActuels = $salle->visites->whereNull('heure_sortie')->count();
                            $max = (int) ($salle->capacite_max ?? 1);
                            $pourcentage = ($max > 0) ? ($occupantsActuels / $max) * 100 : 0; 
                            $color = $pourcentage > 100 ? 'danger' : ($pourcentage >= 80 ? 'warning' : 'success');
                        @endphp
                        
                        <div class="progress mt-2 mb-1" style="height: 12px; border-radius: 10px; background-color: #e9ecef;">
                            <div class="progress-bar bg-{{ $color }} progress-bar-striped progress-bar-animated" 
                                 role="progressbar" 
                                 style="width: {{ min($pourcentage, 100) }}%" 
                                 aria-valuenow="{{ $occupantsActuels }}" 
                                 aria-valuemin="0" 
                                 aria-valuemax="{{ $max }}">
                            </div>
                        </div>
                        
                        <div class="d-flex justify-content-between align-items-center mt-2">
                            <span class="fw-bold text-{{ $color }}">
                                {{ $occupantsActuels }} / {{ $max }} visiteurs
                            </span>
                            @if($pourcentage > 100)
                                <span class="badge bg-danger animate__animated animate__flash animate__infinite">🚨 SURCHARGE</span>
                            @endif
                        </div>
                    </div>

                    <div class="pt-3 border-top">
                        <label class="text-muted small d-block mb-2 text-uppercase fw-bold">Modifier le Statut Manuel</label>
                        <form action="{{ route('salles.updateStatut', $salle->id) }}" method="POST" id="formUpdateStatut">
                            @csrf
                            <select name="statut" onchange="this.form.submit()" class="form-select border-2 fw-bold text-uppercase shadow-none border-{{ $salle->couleur_statut ?? 'secondary' }}" style="border-radius: 10px; cursor: pointer;">
                                <option value="Libre" {{ $salle->statut == 'Libre' ? 'selected' : '' }}>🟢 Libre</option>
                                <option value="Occupée" {{ $salle->statut == 'Occupée' ? 'selected' : '' }}>🔴 Occupée</option>
                                <option value="Maintenance" {{ $salle->statut == 'Maintenance' ? 'selected' : '' }}>🟠 Maintenance</option>
                                <option value="Sécurité" {{ $salle->statut == 'Sécurité' ? 'selected' : '' }}>🔒 Sécurité</option>
                                <option value="Partielle" {{ $salle->statut == 'Partielle' ? 'selected' : '' }}>🔵 Partielle</option>
                            </select>
                            <small class="text-muted mt-2 d-block" style="font-size: 0.7rem;">
                                <i class="bi bi-info-circle me-1"></i> La modification manuelle désactive l'automate temporairement.
                            </small>
                        </form>
                    </div>
                </div>
            </div>

            {{-- AGENTS AFFECTÉS --}}
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <h5 class="fw-bold border-bottom pb-3 mb-3 text-success"><i class="bi bi-people me-2"></i>Agents Résidents</h5>
                    @forelse($salle->agents as $agent)
                        <div class="d-flex align-items-center mb-3 p-2 rounded-3 hover-light shadow-xs">
                            <div class="avatar-sm bg-success text-white rounded-circle me-3 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px; flex-shrink: 0;">
                                <i class="bi bi-person-badge"></i>
                            </div>
                            <div class="overflow-hidden">
                                <h6 class="mb-0 fw-bold text-truncate text-dark">{{ $agent->nom }} {{ $agent->prenom }}</h6>
                                <small class="text-muted text-uppercase d-block text-truncate" style="font-size: 0.7rem;">{{ $agent->fonction ?? 'Agent assigné' }}</small>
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

        {{-- 3. COLONNE DROITE : VISITEURS EN TEMPS RÉEL --}}
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4 h-100 overflow-hidden">
                <div class="card-header bg-white border-0 py-4 px-4 d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="fw-bold mb-0 text-dark">Flux en Temps Réel</h5>
                        <small class="text-muted">Visiteurs actuellement à l'intérieur</small>
                    </div>
                    <span class="badge bg-success px-3 py-2 rounded-pill shadow-sm">{{ $occupantsActuels }} Présent(s)</span>
                </div>
                
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr class="small text-uppercase text-muted">
                                <th class="ps-4">Visiteur</th>
                                <th>Badge</th>
                                <th>Entrée</th>
                                <th class="text-end pe-4">Action Sécurité</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($salle->visites->whereNull('heure_sortie') as $visite)
                            <tr>
                                <td class="ps-4">
                                    <div class="d-flex align-items-center">
                                        <div class="bg-success-subtle text-success rounded-circle me-3 d-flex align-items-center justify-content-center fw-bold border border-success-subtle" style="width: 38px; height: 38px;">
                                            {{ strtoupper(substr($visite->visiteur->nom ?? 'V', 0, 1)) }}
                                        </div>
                                        <div>
                                            <div class="fw-bold text-dark">{{ $visite->visiteur->nom ?? 'Inconnu' }} {{ $visite->visiteur->prenom ?? '' }}</div>
                                            <small class="text-muted"><i class="bi bi-telephone me-1"></i>{{ $visite->visiteur->telephone ?? '--' }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark border fw-medium"><i class="bi bi-credit-card-2-front me-1 text-success"></i>{{ $visite->badge->code ?? 'N/A' }}</span>
                                </td>
                                <td>
                                    <div class="d-flex flex-column">
                                        <span class="fw-bold text-dark"><i class="bi bi-clock me-1 text-success"></i>{{ $visite->heure_entree ? \Carbon\Carbon::parse($visite->heure_entree)->format('H:i') : '--:--' }}</span>
                                        <small class="text-muted" style="font-size: 0.7rem;">{{ \Carbon\Carbon::parse($visite->heure_entree)->diffForHumans() }}</small>
                                    </div>
                                </td>
                                <td class="text-end pe-4">
                                    <form action="{{ route('visites.update', $visite->id) }}" method="POST" class="d-inline">
                                        @csrf 
                                        @method('PATCH')
                                        <input type="hidden" name="action" value="cloturer">
                                        <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-3 fw-bold" onclick="return confirm('Confirmer la sortie de ce visiteur ?')">
                                            <i class="bi bi-box-arrow-right me-1"></i>Clôturer
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center py-5">
                                    <div class="py-4">
                                        <i class="bi bi-shield-check text-muted opacity-25" style="font-size: 4rem;"></i>
                                        <p class="mt-3 text-muted fw-bold">Aucun visiteur actif dans cette zone.</p>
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

<style>
    .avatar-sm { flex-shrink: 0; }
    .progress-bar-animated { animation: progress-bar-stripes 1s linear infinite; }
    .hover-light:hover { background-color: #f8f9fa !important; transition: 0.2s ease-in-out; }
    .bg-success-subtle { background-color: #e8f5e9 !important; }
    .text-success { color: #198754 !important; }
    .shadow-xs { box-shadow: 0 .125rem .25rem rgba(0,0,0,.075)!important; }
    .btn-white { background-color: #fff; border-color: #dee2e6; color: #212529; }
    .btn-white:hover { background-color: #f8f9fa; border-color: #c1c9d0; }
    .border-success { border-color: #198754 !important; }
    .border-danger { border-color: #dc3545 !important; }
    .border-warning { border-color: #ffc107 !important; }
    .border-secondary { border-color: #6c757d !important; }
</style>
@endsection