@extends('layouts.principal')

@section('contenu')
<div class="container-fluid py-4" style="background: #f4f7fa; min-height: 100vh;">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            
            {{-- 1. EN-TÊTE --}}
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
                <div>
                    <h3 class="fw-bold text-dark mb-1">Détails de la Visite</h3>
                    <p class="text-muted mb-0">Référence : <span class="fw-bold text-primary">{{ $visite->code_visite ?? 'N/A' }}</span></p>
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ route('visites.index') }}" class="btn btn-outline-secondary rounded-pill px-4 shadow-sm bg-white">
                        <i class="bi bi-arrow-left me-2"></i>Retour
                    </a>
                    
                    @if($visite->statut === 'en_cours')
                        <form action="{{ route('visites.terminer', $visite->id) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-success rounded-pill px-4 shadow-sm" onclick="return confirm('Voulez-vous vraiment clôturer cette visite ?')">
                                <i class="bi bi-check-circle me-2"></i>Marquer la sortie
                            </button>
                        </form>
                    @endif
                </div>
            </div>

            <div class="row g-4">
                {{-- 2. PROFIL DU VISITEUR (COLONNE GAUCHE) --}}
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm rounded-4 text-center p-4 h-100">
                        <div class="mb-3 position-relative">
                            @if($visite->visiteur && $visite->visiteur->photo && Storage::disk('public')->exists($visite->visiteur->photo))
                                <img src="{{ asset('storage/' . $visite->visiteur->photo) }}" 
                                     class="rounded-circle shadow-sm border border-3 border-white" 
                                     style="width: 150px; height: 150px; object-fit: cover;" alt="Photo de {{ $visite->visiteur->nom }}">
                            @else
                                <div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center shadow-sm mx-auto" 
                                     style="width: 150px; height: 150px;">
                                    <i class="bi bi-person text-secondary" style="font-size: 5rem;"></i>
                                </div>
                            @endif
                        </div>
                        
                        <h4 class="fw-bold mb-1 text-dark">{{ strtoupper($visite->visiteur->nom ?? 'NOM INCONNU') }}</h4>
                        <p class="text-muted mb-3">{{ $visite->visiteur->prenom ?? '' }}</p>
                        
                        <hr class="my-3 mx-4 opacity-50">
                        
                        <div class="text-start px-2">
                            <p class="small mb-2 text-secondary fw-bold text-uppercase" style="letter-spacing: 1px;">Coordonnées</p>
                            <p class="mb-2"><i class="bi bi-telephone me-2 text-primary"></i>{{ $visite->visiteur->telephone ?? 'N/A' }}</p>
                            <p class="mb-2">
                                <i class="bi bi-card-text me-2 text-primary"></i>
                                <span class="text-muted">{{ $visite->visiteur->type_piece ?? 'Pièce' }} :</span> {{ $visite->visiteur->numero_piece ?? 'N/A' }}
                            </p>
                            @isset($visite->visiteur->societe)
                                <p class="mb-0">
                                    <i class="bi bi-building me-2 text-primary"></i>{{ $visite->visiteur->societe }}
                                </p>
                            @endisset
                        </div>
                    </div>
                </div>

                {{-- 3. INFORMATIONS DE LA VISITE (COLONNE DROITE) --}}
                <div class="col-md-8">
                    <div class="card border-0 shadow-sm rounded-4 h-100">
                        <div class="card-body p-4">
                            <div class="row g-4">
                                {{-- STATUT --}}
                                <div class="col-6">
                                    <label class="small text-muted fw-bold text-uppercase d-block mb-1">Statut actuel</label>
                                    <div class="mt-1">
                                        @switch($visite->statut)
                                            @case('termine')
                                                <span class="badge rounded-pill bg-secondary-subtle text-secondary px-3 py-2 border border-secondary-subtle">
                                                    <i class="bi bi-check2-all me-2 text-success"></i>Terminée
                                                </span>
                                                @break
                                            @case('en_cours')
                                                <span class="badge rounded-pill bg-success-subtle text-success px-3 py-2 border border-success-subtle">
                                                    <i class="bi bi-circle-fill me-2 pulse-dot"></i>En cours
                                                </span>
                                                @break
                                            @default
                                                <span class="badge rounded-pill bg-danger-subtle text-danger px-3 py-2 border border-danger-subtle">
                                                    <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ ucfirst($visite->statut) }}
                                                </span>
                                        @endswitch
                                    </div>
                                </div>

                                {{-- BADGE --}}
                                <div class="col-6 text-end">
                                    <label class="small text-muted fw-bold text-uppercase d-block mb-1">N° de Badge</label>
                                    <span class="badge bg-primary rounded-pill px-3 py-2 fs-6 shadow-sm">
                                        <i class="bi bi-hash me-1"></i>{{ $visite->numero_badge ?? 'N/A' }}
                                    </span>
                                </div>

                                <div class="col-12"><hr class="opacity-25 my-1"></div>

                                {{-- DESTINATION --}}
                                <div class="col-md-6">
                                    <label class="small text-muted fw-bold text-uppercase">Service visité</label>
                                    <div class="d-flex align-items-center mt-2">
                                        <div class="bg-light p-2 rounded-3 me-3 text-primary shadow-sm">
                                            <i class="bi bi-building-gear fs-5"></i>
                                        </div>
                                        <p class="h6 fw-bold mb-0 text-dark">{{ $visite->service_visite }}</p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label class="small text-muted fw-bold text-uppercase">Agent visité</label>
                                    <div class="d-flex align-items-center mt-2">
                                        <div class="bg-light p-2 rounded-3 me-3 text-primary shadow-sm">
                                            <i class="bi bi-person-badge fs-5"></i>
                                        </div>
                                        <p class="h6 fw-bold mb-0 text-dark">{{ $visite->agent_visite }}</p>
                                    </div>
                                </div>

                                {{-- MOTIF --}}
                                <div class="col-12">
                                    <label class="small text-muted fw-bold text-uppercase">Motif de la visite</label>
                                    <div class="mt-2 p-3 bg-light rounded-4 border-start border-4 border-primary shadow-sm">
                                        <p class="mb-0 text-dark" style="line-height: 1.6;">{{ $visite->motif }}</p>
                                    </div>
                                </div>

                                {{-- HORAIRES --}}
                                <div class="col-md-6">
                                    <div class="p-3 border rounded-4 bg-white shadow-sm h-100">
                                        <label class="small text-muted fw-bold text-uppercase d-block mb-2">Heure d'entrée</label>
                                        <span class="text-success fw-bold fs-4">
                                            <i class="bi bi-box-arrow-in-right me-2"></i>
                                            {{ $visite->heure_entree ? \Carbon\Carbon::parse($visite->heure_entree)->format('H:i') : '--:--' }}
                                        </span>
                                        <small class="d-block text-muted mt-1 fw-medium">
                                            {{ $visite->heure_entree ? \Carbon\Carbon::parse($visite->heure_entree)->isoFormat('LL') : '' }}
                                        </small>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="p-3 border rounded-4 bg-white shadow-sm h-100">
                                        <label class="small text-muted fw-bold text-uppercase d-block mb-2">Heure de sortie</label>
                                        @if($visite->heure_sortie)
                                            <span class="text-danger fw-bold fs-4">
                                                <i class="bi bi-box-arrow-right me-2"></i>
                                                {{ \Carbon\Carbon::parse($visite->heure_sortie)->format('H:i') }}
                                            </span>
                                            <small class="d-block text-muted mt-1 fw-medium">
                                                {{ \Carbon\Carbon::parse($visite->heure_sortie)->isoFormat('LL') }}
                                            </small>
                                        @else
                                            <div class="d-flex align-items-center h-100 mt-2">
                                                <span class="text-muted fst-italic">Visite en cours...</span>
                                            </div>
                                        @endif
                                    </div>
                                </div>

                                {{-- FOOTER --}}
                                <div class="col-12 text-end mt-4">
                                    <div class="p-2 bg-light rounded-pill d-inline-block px-3">
                                        <p class="small text-muted mb-0">
                                            <i class="bi bi-info-circle me-1"></i>
                                            Enregistré par : <strong>{{ $visite->user->name ?? 'Système' }}</strong> 
                                            le {{ $visite->created_at->isoFormat('DD/MM/YYYY à HH:mm') }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .pulse-dot { 
        animation: pulse-green 2s infinite; 
        font-size: 0.6rem; 
        vertical-align: middle; 
        color: #198754; 
    }
    @keyframes pulse-green { 0% { opacity: 1; } 50% { opacity: 0.3; } 100% { opacity: 1; } }

    .bg-success-subtle { background-color: #d1e7dd !important; color: #0f5132 !important; }
    .bg-secondary-subtle { background-color: #e2e3e5 !important; color: #41464b !important; }
    .bg-danger-subtle { background-color: #f8d7da !important; color: #842029 !important; }

    .card { transition: all 0.3s cubic-bezier(.25,.8,.25,1); }
    .card:hover { box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important; }
</style>
@endsection