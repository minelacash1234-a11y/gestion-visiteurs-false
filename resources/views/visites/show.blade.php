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
                    
                    @if($visite->statut === 'en_cours')
                        <form action="{{ route('visites.terminer', $visite->id) }}" method="POST">
                            @csrf @method('PATCH')
                            <button type="submit" class="btn btn-success rounded-pill px-4 shadow-sm" onclick="return confirm('Confirmer la sortie du visiteur ?')">
                                <i class="bi bi-check-circle me-2"></i>Marquer la sortie
                            </button>
                        </form>
                    @endif
                </div>
            </div>

            {{-- 2. ZONE D'AFFICHAGE ÉCRAN (Invisible à l'impression) --}}
            <div class="row g-4 d-print-none">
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
                            <p class="small mb-2 text-secondary fw-bold text-uppercase">Coordonnées</p>
                            <p class="mb-2"><i class="bi bi-telephone me-2 text-primary"></i>{{ $visite->visiteur->telephone ?? 'N/A' }}</p>
                            <p class="mb-2"><i class="bi bi-card-heading me-2 text-primary"></i><span class="text-muted">Pièce :</span> {{ $visite->visiteur->numero_piece ?? 'N/A' }}</p>
                            <p class="mb-0"><i class="bi bi-building me-2 text-primary"></i>{{ $visite->visiteur->societe ?? 'Particulier' }}</p>
                        </div>
                    </div>
                </div>

                <div class="col-md-8">
                    <div class="card border-0 shadow-sm rounded-4 h-100">
                        <div class="card-body p-4">
                            <div class="row g-4">
                                <div class="col-md-6">
                                    <label class="small text-muted fw-bold text-uppercase d-block mb-2">Statut Actuel</label>
                                    @if($visite->statut == 'en_cours')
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
                                        <p class="h6 fw-bold mb-0 text-dark">{{ $visite->agent_visite ?? 'Agent inconnu' }}</p>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="p-3 rounded-4 border-start border-4 border-info shadow-sm" style="background-color: #f0faff;">
                                        <label class="small text-info fw-bold text-uppercase d-block mb-2">Localisation</label>
                                        <div class="d-flex flex-wrap gap-3 mt-2">
                                            <div class="bg-white px-3 py-2 rounded-pill border shadow-sm">
                                                Bureau : <span class="fw-bold">{{ $visite->salle->nom ?? 'N/A' }}</span>
                                            </div>
                                            <div class="bg-white px-3 py-2 rounded-pill border shadow-sm">
                                                Étage : <span class="fw-bold">{{ isset($visite->salle) ? ($visite->salle->etage == 0 ? 'RDC' : $visite->salle->etage) : 'N/A' }}</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <label class="small text-muted fw-bold text-uppercase">Motif</label>
                                    <div class="mt-2 p-3 bg-light rounded-4 border">
                                        <p class="mb-0">{{ $visite->motif }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- 3. BADGE VERTICAL FCPB --}}
            <div id="badge-fcpb-reel">
                <div class="badge-v-container">
                    <div class="badge-v-header">
                        <div class="cordon-hole"></div>
                        <img src="{{ asset('img/logo-fcpb.png') }}" class="v-logo">
                        <div class="v-brand">FCPB</div>
                    </div>

                    <div class="badge-v-body">
                        <div class="v-pass-title">PASS VISITEUR</div>
                        
                        <div class="v-photo-wrapper">
                            @if(isset($photoBase64))
                                <img src="{{ $photoBase64 }}" class="v-photo-img">
                            @else
                                <div class="v-photo-placeholder">PHOTO</div>
                            @endif
                        </div>

                        <div class="v-name-section">
                            <div class="v-lastname">{{ strtoupper($visite->visiteur->nom) }}</div>
                            <div class="v-firstname">{{ $visite->visiteur->prenom }}</div>
                        </div>

                        <div class="v-info-box">
                            <div class="v-info-row"><span>HÔTE:</span> <strong>{{ $visite->agent_visite }}</strong></div>
                            <div class="v-info-row"><span>BUREAU:</span> <strong>{{ $visite->salle->nom ?? 'N/A' }}</strong></div>
                        </div>
                    </div>

                    {{-- ZONE CORRIGÉE : AJOUT DE WRAPPERS POUR LE DÉCOLLAGE --}}
                    <div class="badge-v-footer">
                        <div class="v-footer-content">
                            <div class="v-footer-text">
                                <span class="v-badge-num">BADGE N° {{ $visite->numero_badge }}</span>
                                <span class="v-date">{{ date('d/m/Y') }}</span>
                            </div>
                            <div class="v-qr-wrapper">
                                @if(isset($qrCodeBase64))
                                    <img src="data:image/svg+xml;base64,{{ $qrCodeBase64 }}" class="v-qr-img">
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<style>
    /* UI Helpers (Ecran) */
    .pulse-dot { animation: pulse-green 2s infinite; font-size: 0.6rem; vertical-align: middle; color: #198754; }
    @keyframes pulse-green { 0% { opacity: 1; } 50% { opacity: 0.3; } 100% { opacity: 1; } }
    .bg-success-subtle { background-color: #d1e7dd !important; color: #0f5132 !important; }
    .bg-danger-subtle { background-color: #f8d7da !important; color: #842029 !important; }

    /* DESIGN DU BADGE VERTICAL */
    #badge-fcpb-reel { display: none; }

    @media print {
        @page { size: portrait; margin: 0; }
        body * { visibility: hidden; }
        #badge-fcpb-reel, #badge-fcpb-reel * { visibility: visible; }
        #badge-fcpb-reel {
            display: block !important;
            position: absolute; left: 50%; top: 15mm;
            transform: translateX(-50%);
            width: 54mm; height: 86mm;
            background: white;
            border: 1px solid #248a3d;
            border-radius: 8px;
            overflow: hidden;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }
    }

    .badge-v-container { display: flex; flex-direction: column; height: 100%; font-family: 'Segoe UI', Arial, sans-serif; }
    
    .badge-v-header { 
        background-color: #248a3d !important; height: 20%; 
        display: flex; flex-direction: column; align-items: center; justify-content: center; 
        color: white; position: relative; 
    }
    .cordon-hole { width: 8mm; height: 2mm; background: white; border-radius: 10px; position: absolute; top: 2mm; opacity: 0.3; }
    .v-logo { width: 30px; margin-top: 5px; }
    .v-brand { font-size: 10px; font-weight: bold; }

    .badge-v-body { flex: 1; padding: 10px; text-align: center; display: flex; flex-direction: column; justify-content: space-between; }
    .v-pass-title { color: #248a3d; font-weight: 900; font-size: 13px; margin-bottom: 5px; border-bottom: 1.5px solid #248a3d; display: inline-block; padding: 0 8px; }
    
    .v-photo-img { width: 70px; height: 70px; border-radius: 8px; border: 2px solid #248a3d; object-fit: cover; }
    .v-photo-placeholder { width: 70px; height: 70px; border-radius: 8px; background: #f0f0f0; margin: 0 auto; display: flex; align-items: center; justify-content: center; font-size: 10px; color: #999; border: 1px dashed #ccc; }

    .v-lastname { font-size: 12px; font-weight: 900; color: #000; margin-top: 5px; }
    .v-firstname { font-size: 10px; color: #444; }

    .v-info-box { text-align: left; background: #f8f9fa; padding: 6px; border-radius: 5px; font-size: 9px; border: 1px solid #eee; margin-bottom: 5px; }
    .v-info-row { display: flex; justify-content: space-between; padding: 1px 0; }

    /* CORRECTION DU FOOTER POUR DÉCOLLER LES ÉLÉMENTS */
    .badge-v-footer { 
        height: 18%; 
        background: #f1f1f1 !important; 
        border-top: 1px solid #ddd;
        padding: 10px; /* Padding pour décoller du bord */
    }

    .v-footer-content {
        display: flex;
        align-items: center;
        justify-content: space-between;
        height: 100%;
    }

    .v-footer-text { 
        display: flex; 
        flex-direction: column; 
        justify-content: center;
        gap: 2px;
    }

    .v-badge-num { font-size: 8px; font-weight: 800; color: #248a3d !important; }
    .v-date { font-size: 7px; color: #666; }

    .v-qr-wrapper {
        background: white;
        padding: 3px;
        border-radius: 4px;
        border: 1px solid #ddd;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .v-qr-img { width: 35px; height: 35px; }
</style>
@endsection