@extends('layouts.principal')

@section('contenu')
<div class="container-fluid py-4" style="background: #f4f7fa; min-height: 100vh;">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            
            {{-- 1. EN-TÊTE --}}
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3 d-print-none">
                <div>
                    <h3 class="fw-bold text-dark mb-1">Détails de la Visite</h3>
                    <p class="text-muted mb-0">Référence : <span class="fw-bold text-primary">{{ $visite->code_visite ?? 'N/A' }}</span></p>
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ route('visites.index') }}" class="btn btn-outline-secondary rounded-pill px-4 shadow-sm bg-white border">
                        <i class="bi bi-arrow-left me-2"></i>Retour
                    </a>

                    <button onclick="window.print()" class="btn btn-primary rounded-pill px-4 shadow-sm">
                        <i class="bi bi-printer me-2"></i>Imprimer le Badge
                    </button>
                    
                    @if($visite->statut === 'en_cours' || $visite->statut === 'active')
                        <form action="{{ route('visites.terminer', $visite->id) }}" method="POST">
                            @csrf @method('PATCH')
                            <button type="submit" class="btn btn-success rounded-pill px-4 shadow-sm" onclick="return confirm('Confirmer la sortie du visiteur ?')">
                                <i class="bi bi-check-circle me-2"></i>Marquer la sortie
                            </button>
                        </form>
                    @endif
                </div>
            </div>

            <div class="row g-4 d-print-none">
                {{-- 2. PROFIL DU VISITEUR --}}
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm rounded-4 text-center p-4 h-100">
                        <div class="mb-3">
                            @if($visite->visiteur && $visite->visiteur->photo)
                                <img src="{{ asset('storage/' . $visite->visiteur->photo) }}" 
                                     class="rounded-circle shadow-sm border border-4 border-white" 
                                     style="width: 150px; height: 150px; object-fit: cover;" alt="Photo">
                            @else
                                <div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center shadow-sm mx-auto" style="width: 150px; height: 150px;">
                                    <i class="bi bi-person-bounding-box text-secondary" style="font-size: 4rem;"></i>
                                </div>
                            @endif
                        </div>
                        
                        <h4 class="fw-bold mb-1 text-dark">{{ strtoupper($visite->visiteur->nom ?? 'NOM INCONNU') }}</h4>
                        <p class="text-muted mb-3">{{ $visite->visiteur->prenom ?? '' }}</p>
                        
                        <hr class="my-3 mx-4 opacity-50">
                        
                        <div class="text-start px-2">
                            <p class="small mb-2 text-secondary fw-bold text-uppercase" style="letter-spacing: 1px;">Coordonnées</p>
                            <p class="mb-2"><i class="bi bi-telephone me-2 text-primary"></i>{{ $visite->visiteur->telephone ?? 'N/A' }}</p>
                            <p class="mb-2"><i class="bi bi-card-heading me-2 text-primary"></i><span class="text-muted">Pièce :</span> {{ $visite->visiteur->numero_piece ?? 'N/A' }}</p>
                            <p class="mb-0"><i class="bi bi-building me-2 text-primary"></i>{{ $visite->visiteur->societe ?? 'Particulier' }}</p>
                        </div>
                    </div>
                </div>

                {{-- 3. INFORMATIONS DE LA VISITE --}}
                <div class="col-md-8">
                    <div class="card border-0 shadow-sm rounded-4 h-100">
                        <div class="card-body p-4">
                            <div class="row g-4">
                                {{-- STATUT ET BADGE --}}
                                <div class="col-md-6">
                                    <label class="small text-muted fw-bold text-uppercase d-block mb-2">Statut Actuel</label>
                                    @if($visite->statut == 'en_cours' || $visite->statut == 'active')
                                        <span class="badge rounded-pill bg-success-subtle text-success px-3 py-2 border border-success-subtle">
                                            <i class="bi bi-circle-fill me-2 pulse-dot"></i>En cours
                                        </span>
                                    @else
                                        <span class="badge rounded-pill bg-danger-subtle text-danger px-3 py-2 border border-danger-subtle">
                                            <i class="bi bi-check-all me-2"></i>Terminée
                                        </span>
                                    @endif
                                </div>
                                <div class="col-md-6 text-md-end">
                                    <label class="small text-muted fw-bold text-uppercase d-block mb-2">N° DE BADGE</label>
                                    <span class="badge bg-primary rounded-pill px-4 py-2 fs-6 shadow-sm">
                                        <i class="bi bi-hash me-1"></i>{{ $visite->numero_badge ?? 'N/A' }}
                                    </span>
                                </div>

                                <div class="col-12"><hr class="opacity-25 my-1"></div>

                                {{-- SERVICE & AGENT --}}
                                <div class="col-md-6">
                                    <label class="small text-muted fw-bold text-uppercase">Service Visité</label>
                                    <div class="d-flex align-items-center mt-2">
                                        <div class="bg-light p-2 rounded-3 me-3 text-primary shadow-sm"><i class="bi bi-building-gear fs-5"></i></div>
                                        <p class="h6 fw-bold mb-0 text-dark text-uppercase">{{ $visite->service_visite ?? 'Non spécifié' }}</p>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <label class="small text-muted fw-bold text-uppercase">Agent Rencontré</label>
                                    <div class="d-flex align-items-center mt-2">
                                        <div class="bg-light p-2 rounded-3 me-3 text-primary shadow-sm"><i class="bi bi-person-badge fs-5"></i></div>
                                        {{-- CORRECTION ICI : Utilisation de la colonne agent_visite vue dans Tinker --}}
                                        <p class="h6 fw-bold mb-0 text-dark">{{ $visite->agent_visite ?? 'Agent inconnu' }}</p>
                                    </div>
                                </div>

                                {{-- LOCALISATION PRÉCISE --}}
                                <div class="col-12">
                                    <div class="p-3 rounded-4 border-start border-4 border-info shadow-sm" style="background-color: #f0faff;">
                                        <label class="small text-info fw-bold text-uppercase d-block mb-2">
                                            <i class="bi bi-geo-alt-fill me-1"></i> Localisation de la rencontre
                                        </label>
                                        <div class="d-flex flex-wrap gap-3 mt-2">
                                            <div class="bg-white px-3 py-2 rounded-pill border shadow-sm">
                                                <i class="bi bi-door-open-fill text-primary me-2"></i>
                                                {{-- Priorité à la relation salle si elle existe --}}
                                                Bureau : <span class="fw-bold">{{ $visite->salle->nom ?? 'N/A' }}</span>
                                            </div>
                                            <div class="bg-white px-3 py-2 rounded-pill border shadow-sm">
                                                <i class="bi bi-layers-fill text-info me-2"></i>
                                                Étage : <span class="fw-bold">{{ isset($visite->salle) ? ($visite->salle->etage == 0 ? 'RDC' : $visite->salle->etage) : 'N/A' }}</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                {{-- MOTIF --}}
                                <div class="col-12">
                                    <label class="small text-muted fw-bold text-uppercase">Motif de la visite</label>
                                    <div class="mt-2 p-3 bg-light rounded-4 border border-1">
                                        <p class="mb-0 text-dark fw-medium" style="line-height: 1.6;">{{ $visite->motif }}</p>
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
                                        <small class="d-block text-muted mt-1 fw-medium">{{ $visite->heure_entree ? \Carbon\Carbon::parse($visite->heure_entree)->isoFormat('LL') : '' }}</small>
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
                                            <small class="d-block text-muted mt-1 fw-medium">{{ \Carbon\Carbon::parse($visite->heure_sortie)->isoFormat('LL') }}</small>
                                        @else
                                            <div class="d-flex align-items-center h-100 mt-2">
                                                <span class="text-muted fst-italic"><i class="bi bi-clock me-2"></i>En attente de sortie...</span>
                                            </div>
                                        @endif
                                    </div>
                                </div>

                                {{-- FOOTER --}}
                                <div class="col-12 text-end mt-3">
                                    <span class="badge bg-light text-dark border p-2 fw-normal">
                                        <i class="bi bi-info-circle me-1"></i>
                                        Enregistré par : <strong>{{ $visite->user->name ?? 'Système' }}</strong> le {{ $visite->created_at->format('d/m/Y à H:i') }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- SECTION BADGE POUR IMPRESSION --}}
            <div class="badge-print-container d-none">
                <div class="badge-ticket">
                    <div class="badge-header">
                        <h2 class="m-0">PASS VISITEUR</h2>
                        <p class="m-0 fw-bold">FCPB - Accueil</p>
                    </div>
                    <div class="badge-body">
                        <div class="badge-ref">REF: {{ $visite->code_visite }}</div>
                        <div class="badge-row">
                            <strong>Visiteur :</strong> {{ strtoupper($visite->visiteur->nom ?? '') }} {{ $visite->visiteur->prenom ?? '' }}
                        </div>
                        <div class="badge-row">
                            {{-- Correction ici aussi pour l'impression --}}
                            <strong>Destination :</strong> {{ $visite->agent_visite ?? 'Agent' }}
                        </div>
                        <div class="badge-row">
                            <strong>Bureau :</strong> {{ $visite->salle->nom ?? 'N/A' }} 
                            (Étage: {{ isset($visite->salle) ? ($visite->salle->etage == 0 ? 'RDC' : $visite->salle->etage) : '0' }})
                        </div>
                        <div class="badge-row text-center my-2">
                            <span class="badge-number">BADGE N° {{ $visite->numero_badge }}</span>
                        </div>
                    </div>
                    <div class="badge-footer">
                        Date: {{ \Carbon\Carbon::parse($visite->heure_entree)->format('d/m/Y H:i') }}<br>
                        <em>Veuillez rendre ce badge à la sortie.</em>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<style>
    /* Styles Interface */
    .pulse-dot { animation: pulse-green 2s infinite; font-size: 0.6rem; vertical-align: middle; color: #198754; }
    @keyframes pulse-green { 0% { opacity: 1; } 50% { opacity: 0.3; } 100% { opacity: 1; } }
    .bg-success-subtle { background-color: #d1e7dd !important; color: #0f5132 !important; }
    .bg-danger-subtle { background-color: #f8d7da !important; color: #842029 !important; }
    
    /* Styles Impression */
    @media print {
        body * { visibility: hidden; }
        .badge-print-container, .badge-print-container * { visibility: visible; }
        .badge-print-container {
            display: flex !important;
            justify-content: center;
            position: absolute;
            left: 0; top: 0; width: 100%;
        }
        .badge-ticket {
            width: 80mm;
            border: 2px solid #000;
            padding: 10px;
            font-family: Arial, sans-serif;
        }
        .badge-header { text-align: center; border-bottom: 2px solid #000; margin-bottom: 10px; }
        .badge-number { font-size: 20px; font-weight: bold; border: 2px solid #000; padding: 5px; display: inline-block; }
        .d-print-none { display: none !important; }
    }
</style>
@endsection