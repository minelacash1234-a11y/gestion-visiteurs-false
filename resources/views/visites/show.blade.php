@extends('layouts.principal')

@section('contenu')
<div class="container-fluid py-4 d-print-none" style="background: #f1f5f9; min-height: 100vh;">
    <div class="row justify-content-center">
        <div class="col-lg-11">
            
            {{-- 1. EN-TÊTE DE PAGE --}}
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
                <div>
                    <h3 class="fw-extrabold text-black mb-1" style="letter-spacing: -0.5px;">Détails de la Visite</h3>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item"><a href="{{ route('visites.index') }}" class="text-decoration-none fw-bold" style="color: #1a632d;">Visites</a></li>
                            <li class="breadcrumb-item active fw-bold text-dark">Référence : <span class="text-primary font-monospace">{{ $visite->code_visite ?? 'N/A' }}</span></li>
                        </ol>
                    </nav>
                </div>
                <div class="d-flex gap-2 align-items-center">
                    <a href="{{ route('visites.index') }}" class="btn btn-outline-dark border-2 rounded-pill px-3 fw-bold">
                        <i class="bi bi-arrow-left me-1"></i> Retour
                    </a>

                    <button onclick="window.print()" class="btn btn-black rounded-pill px-4 shadow-sm fw-bold text-white" style="background-color: #000;">
                        <i class="bi bi-printer me-2"></i>Imprimer le Badge
                    </button>
                    
                    @if($visite->statut === 'en_cours')
                        <form action="{{ route('visites.cloturer.manuelle', $visite->id) }}" method="POST" class="m-0">
                            @csrf
                            <button type="submit" class="btn rounded-pill px-4 shadow-sm fw-bold text-white" 
                                    style="background-color: #248a3d; border: none;"
                                    onclick="return confirm('Confirmer la sortie définitive du visiteur ?')">
                                <i class="bi bi-check2-circle me-2"></i>Marquer la sortie
                            </button>
                        </form>
                    @endif
                </div>
            </div>

            <div class="row g-4">
                {{-- Profil Visiteur (Gauche) --}}
                <div class="col-xl-4 col-lg-5">
                    <div class="card border-0 shadow rounded-4 text-center p-4 h-100 bg-white">
                        <div class="position-relative d-inline-block mx-auto mb-3">
                            @if($visite->visiteur && $visite->visiteur->photo)
                                <img src="{{ asset('storage/' . $visite->visiteur->photo) }}" 
                                     class="rounded-circle shadow-sm border border-4 border-white" 
                                     style="width: 150px; height: 150px; object-fit: cover;" alt="Photo">
                            @else
                                <div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center shadow-sm" style="width: 150px; height: 150px; border: 2px solid #e2e8f0;">
                                    <i class="bi bi-person-bounding-box text-dark" style="font-size: 4rem;"></i>
                                </div>
                            @endif
                            <span class="position-absolute bottom-0 end-0 p-2 border border-3 border-white rounded-circle shadow" style="background-color: #248a3d;">
                                <i class="bi bi-shield-check text-white small"></i>
                            </span>
                        </div>
                        
                        <h4 class="fw-black mb-1 text-black text-uppercase" style="font-weight: 900;">{{ $visite->visiteur->nom ?? 'NOM INCONNU' }}</h4>
                        <p class="text-dark fw-bold mb-4 fs-5">{{ $visite->visiteur->prenom ?? '' }}</p>

                        <div class="text-start p-3 rounded-4 border-2" style="background-color: #f8fafc; border: 1px solid #e2e8f0;">
                            <h6 class="small mb-3 text-black fw-black text-uppercase border-bottom border-2 pb-2">Coordonnées & ID</h6>
                            
                            <div class="d-flex align-items-center mb-3">
                                <i class="bi bi-telephone-fill me-3 fs-5" style="color: #248a3d;"></i>
                                <span class="fw-black text-black fs-5">{{ $visite->visiteur->telephone ?? 'N/A' }}</span>
                            </div>
                            
                            <div class="d-flex align-items-center mb-3">
                                <i class="bi bi-card-heading me-3 fs-5" style="color: #248a3d;"></i>
                                <span class="text-black"><span class="text-dark fw-bold small">N° Pièce :</span> <strong class="fs-6">{{ $visite->visiteur->numero_piece ?? 'N/A' }}</strong></span>
                            </div>
                            
                            <div class="d-flex align-items-center">
                                <i class="bi bi-briefcase-fill me-3 fs-5" style="color: #248a3d;"></i>
                                <span class="text-black fw-bold">{{ $visite->visiteur->profession ?? 'Particulier' }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Détails Visite (Droite) --}}
                <div class="col-xl-8 col-lg-7">
                    <div class="card border-0 shadow rounded-4 mb-4 bg-white overflow-hidden">
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-center mb-4 pb-3 border-bottom border-2">
                                <div>
                                    <label class="small text-black fw-black text-uppercase d-block mb-2">Statut Actuel</label>
                                    @if($visite->statut == 'en_cours')
                                        <span class="badge rounded-pill d-inline-flex align-items-center justify-content-center px-4" 
                                              style="background-color: #d1e7dd; color: #064e3b; border: 2px solid #a3cfbb; font-weight: 800; height: 35px;">
                                            <i class="bi bi-dot dot-blink-only" style="font-size: 2rem; margin-right: -2px;"></i>
                                            <span style="font-size: 0.9rem;">EN COURS</span>
                                        </span>
                                    @else
                                        <span class="badge bg-dark rounded-pill px-4 py-2 text-white fw-black border-2 shadow-sm">
                                            {{ strtoupper($visite->statut) }}
                                        </span>
                                    @endif
                                </div>
                                <div class="text-end">
                                    <label class="small text-black fw-black text-uppercase d-block mb-2">N° de Badge</label>
                                    <span class="badge rounded-pill px-4 py-2 text-white shadow fw-black" style="background-color: #1a632d; font-size: 1rem;">
                                        # {{ $visite->numero_badge ?? '---' }}
                                    </span>
                                </div>
                            </div>

                            <div class="row g-4">
                                {{-- Agent Responsable --}}
                                <div class="col-md-6 border-end-md">
                                    <label class="small text-black fw-black text-uppercase d-block mb-3">Agent Responsable</label>
                                    <div class="d-flex align-items-center">
                                        <div class="p-3 rounded-circle me-3 shadow-sm border-2" style="background-color: #f1f8f4; color: #1a632d; border: 2px solid #d1e7dd;">
                                            <i class="bi bi-person-badge-fill fs-4"></i>
                                        </div>
                                        <div>
                                            <p class="h6 fw-black mb-0 text-black text-uppercase">{{ $visite->agent_visite ?? ($visite->agent->nom_complet ?? 'N/A') }}</p>
                                            <span class="text-dark fw-bold small">{{ $visite->service_visite ?? ($visite->agent->service->nom ?? 'Service Non Spécifié') }}</span>
                                        </div>
                                    </div>
                                </div>

                                {{-- Localisation --}}
                                <div class="col-md-6 ps-md-4">
                                    <label class="small text-black fw-black text-uppercase d-block mb-3">Bureau / Salle</label>
                                    <div class="d-flex align-items-center">
                                        <div class="p-3 rounded-circle me-3 shadow-sm border-2" style="background-color: #e3f2fd; color: #0d6efd; border: 2px solid #cfe2ff;">
                                            <i class="bi bi-door-open-fill fs-4"></i>
                                        </div>
                                        <div>
                                            <p class="h6 fw-black mb-0 text-black text-uppercase">{{ $visite->salle->nom ?? 'Standard' }}</p>
                                            <small class="text-dark fw-bold">
                                                @if(isset($visite->salle))
                                                    Étage : {{ $visite->salle->etage == 0 ? 'RDC' : $visite->salle->etage.'e étage' }}
                                                @else
                                                    Accueil Central
                                                @endif
                                            </small>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-12"><hr class="border-dark opacity-25 my-2 border-2"></div>
                                
                                {{-- Motif (MODIFIÉ : Retrait des guillemets) --}}
                                <div class="col-md-12">
                                    <label class="small text-black fw-black text-uppercase d-block mb-2">Motif de la visite</label>
                                    <div class="p-3 bg-light border-start border-5 rounded shadow-sm" style="border-color: #248a3d !important;">
                                        <p class="mb-0 fw-bold text-black fst-italic fs-5">{{ $visite->motif }}</p>
                                    </div>
                                </div>

                                {{-- Horaires --}}
                                <div class="col-md-6">
                                    <label class="small text-black fw-black text-uppercase d-block mb-1">Heure d'Entrée</label>
                                    <p class="fw-black text-black fs-5"><i class="bi bi-clock-fill me-2" style="color: #248a3d;"></i>{{ \Carbon\Carbon::parse($visite->heure_entree)->format('d/m/Y à H:i') }}</p>
                                </div>
                                <div class="col-md-6 text-md-end">
                                    <label class="small text-black fw-black text-uppercase d-block mb-1">Heure de Sortie</label>
                                    @if($visite->heure_sortie)
                                        <p class="fw-black fs-5 text-black"><i class="bi bi-clock-history me-2" style="color: #dc3545;"></i>{{ \Carbon\Carbon::parse($visite->heure_sortie)->format('d/m/Y à H:i') }}</p>
                                    @else
                                        <p class="text-danger fs-5 fst-italic fw-black">En cours...</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Accompagnants --}}
                    @if($visite->accompagnants && $visite->accompagnants->count() > 0)
                    <div class="card border-0 shadow rounded-4 overflow-hidden bg-white mt-4">
                        <div class="card-header bg-white border-0 pt-4 px-4 pb-0">
                            <h5 class="fw-black mb-0 text-black text-uppercase">
                                <i class="bi bi-people-fill me-2" style="color: #248a3d;"></i>Délégation ({{ $visite->accompagnants->count() }})
                            </h5>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0 mt-3 border-top">
                                    <thead style="background-color: #f8fafc;">
                                        <tr>
                                            <th class="ps-4 border-0 small text-black fw-black text-uppercase">Nom Complet</th>
                                            <th class="border-0 small text-black fw-black text-uppercase">Pièce d'identité</th>
                                            <th class="text-end pe-4 border-0 small text-black fw-black text-uppercase">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($visite->accompagnants as $accompagnant)
                                        <tr>
                                            <td class="ps-4">
                                                <div class="fw-black text-black fs-6 text-uppercase">{{ $accompagnant->nom_complet }}</div>
                                            </td>
                                            <td>
                                                <span class="badge bg-dark text-white border px-2 py-1 fw-bold shadow-sm">
                                                    {{ $accompagnant->type_piece ?? 'CNIB' }}
                                                </span>
                                                <code class="ms-2 fw-black fs-6" style="color: #1a632d; background: #ecfdf5; padding: 2px 6px; border-radius: 4px;">{{ $accompagnant->numero_piece ?? 'N/A' }}</code>
                                            </td>
                                            <td class="text-end pe-4">
                                                @if($accompagnant->photo_cnib)
                                                    <a href="{{ asset('storage/' . $accompagnant->photo_cnib) }}" target="_blank" class="btn btn-sm btn-outline-dark rounded-pill px-3 fw-black border-2">
                                                        <i class="bi bi-image-fill me-1"></i> Voir Pièce
                                                    </a>
                                                @else
                                                    <span class="text-danger small fst-italic fw-bold">Aucune photo</span>
                                                @endif
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

{{-- STRUCTURE DU BADGE (POUR L'IMPRESSION) --}}
<div id="badge-fcpb-reel">
    <div class="badge-v-container">
        <div class="badge-v-header">
            <img src="{{ asset('img/logo-fcpb.png') }}" class="v-logo" onerror="this.src='https://via.placeholder.com/50x50?text=FCPB'">
            <div class="v-brand text-uppercase">FCPB GESTION</div>
        </div>
        <div class="badge-v-body">
            <div class="v-pass-title">PASS VISITEUR</div>
            <div class="v-photo-wrapper">
                @if($visite->visiteur && $visite->visiteur->photo)
                    <img src="{{ asset('storage/' . $visite->visiteur->photo) }}" class="v-photo-img">
                @else
                    <div class="v-photo-placeholder"><i class="bi bi-person-fill"></i></div>
                @endif
            </div>
            <div class="v-name-section">
                <div class="v-lastname">{{ strtoupper($visite->visiteur->nom ?? 'N/A') }}</div>
                <div class="v-firstname">{{ $visite->visiteur->prenom ?? '' }}</div>
            </div>
            <div class="v-info-box">
                <div class="v-info-row"><span>HÔTE:</span> <strong style="color: #000;">{{ Str::limit($visite->agent_visite ?? ($visite->agent->nom_complet ?? 'N/A'), 18) }}</strong></div>
                <div class="v-info-row"><span>SALLE:</span> <strong style="color: #000;">{{ $visite->salle->nom ?? 'ACCUEIL' }}</strong></div>
            </div>
        </div>
        <div class="badge-v-footer">
            <div class="v-footer-content">
                <div class="v-footer-text text-start">
                    <span class="v-badge-num">BADGE N° {{ $visite->numero_badge ?? '---' }}</span>
                    <span class="v-date">{{ now()->format('d/m/Y H:i') }}</span>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    /* FORÇAGE DES ÉCRITURES FONCÉES */
    .fw-black { font-weight: 900 !important; }
    .text-black { color: #000000 !important; }
    .text-dark { color: #1a202c !important; }

    /* ANIMATION DU POINT CLIGNOTANT */
    .dot-blink-only {
        color: #198754; 
        animation: simple-blink 1.5s ease-in-out infinite;
    }

    @keyframes simple-blink {
        0% { opacity: 1; transform: scale(1.2); }
        50% { opacity: 0.2; transform: scale(1); }
        100% { opacity: 1; transform: scale(1.2); }
    }

    /* DESIGN */
    .card { transition: all 0.3s ease; border: 1px solid #e2e8f0 !important; }
    .card:hover { transform: translateY(-5px); box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1); }
    @media (min-width: 768px) { .border-end-md { border-right: 2px solid #edf2f7 !important; } }

    /* IMPRESSION */
    #badge-fcpb-reel { display: none; }

    @media print {
        @page { size: 54mm 86mm; margin: 0; }
        body * { visibility: hidden; }
        #badge-fcpb-reel, #badge-fcpb-reel * { visibility: visible; }
        #badge-fcpb-reel {
            display: block !important;
            position: fixed; left: 0; top: 0;
            width: 54mm; height: 86mm;
            background: white;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }
    }

    /* BADGE PHYSIQUE */
    .badge-v-container { display: flex; flex-direction: column; height: 100%; border: 0.2px solid #000; overflow: hidden; font-family: 'Arial Black', sans-serif; }
    .badge-v-header { background-color: #248a3d !important; height: 18%; display: flex; flex-direction: column; align-items: center; justify-content: center; color: white; padding: 5px; }
    .v-logo { width: 32px; height: auto; }
    .v-brand { font-size: 8px; font-weight: 900; margin-top: 2px; }
    .badge-v-body { flex: 1; padding: 8px; text-align: center; display: flex; flex-direction: column; justify-content: center; }
    .v-pass-title { color: #248a3d; font-weight: 900; font-size: 11px; margin-bottom: 6px; border-bottom: 2px solid #248a3d; display: inline-block; padding-bottom: 2px; }
    .v-photo-img { width: 70px; height: 70px; border-radius: 8px; border: 2.5px solid #248a3d; object-fit: cover; margin: 0 auto; }
    .v-photo-placeholder { width: 70px; height: 70px; border: 2px dashed #000; border-radius: 8px; display: flex; align-items: center; justify-content: center; margin: 0 auto; }
    .v-lastname { font-size: 12px; font-weight: 900; color: #000; margin-top: 5px; }
    .v-firstname { font-size: 10px; color: #000; font-weight: 700; }
    .v-info-box { text-align: left; background: #ecfdf5; padding: 6px; border-radius: 4px; font-size: 8px; border: 1px solid #248a3d; margin-top: 6px; }
    .v-info-row { display: flex; justify-content: space-between; border-bottom: 0.5px solid #248a3d; padding: 2px 0; color: #000; }
    .badge-v-footer { height: 14%; background: #000 !important; color: white !important; padding: 4px 8px; }
    .v-badge-num { font-size: 9px; font-weight: 900; color: #4ade80; }
    .v-date { font-size: 7px; font-weight: bold; }
</style>
@endsection