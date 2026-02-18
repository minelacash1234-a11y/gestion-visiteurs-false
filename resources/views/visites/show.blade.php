@extends('layouts.principal')

@section('contenu')
<div class="container-fluid py-4 d-print-none" style="background: #f4f7fa; min-height: 100vh;">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            
            {{-- 1. EN-TÊTE --}}
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
                <div>
                    <h3 class="fw-bold text-dark mb-1">Détails de la Visite</h3>
                    <p class="text-muted mb-0">Référence : <span class="fw-bold text-primary">{{ $visite->code_visite ?? 'N/A' }}</span></p>
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ route('visites.index') }}" class="btn btn-light border text-secondary fw-bold">
                        <i class="fas fa-undo-alt me-1"></i> Retour
                    </a>

                    <button onclick="window.print()" class="btn btn-primary rounded-pill px-4 shadow-sm">
                        <i class="bi bi-printer me-2"></i>Imprimer le Badge
                    </button>
                    
                    @if($visite->statut === 'en_cours')
                        {{-- Correction : Appel de la route visites.terminer définie dans web.php --}}
                        <form action="{{ route('visites.terminer', $visite->id) }}" method="POST">
                            @csrf @method('PATCH')
                            <button type="submit" class="btn btn-success rounded-pill px-4 shadow-sm" onclick="return confirm('Confirmer la sortie du visiteur ?')">
                                <i class="bi bi-check-circle me-2"></i>Marquer la sortie
                            </button>
                        </form>
                    @endif
                </div>
            </div>

            {{-- 2. ZONE D'AFFICHAGE ÉCRAN --}}
            <div class="row g-4">
                {{-- Profil Visiteur --}}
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
                            <p class="mb-2 small"><i class="bi bi-telephone me-2 text-primary"></i>{{ $visite->visiteur->telephone ?? 'N/A' }}</p>
                            <p class="mb-2 small"><i class="bi bi-card-heading me-2 text-primary"></i><span class="text-muted">Pièce :</span> {{ $visite->visiteur->numero_piece ?? 'N/A' }}</p>
                            <p class="mb-0 small"><i class="bi bi-building me-2 text-primary"></i>{{ $visite->visiteur->societe ?? 'Particulier' }}</p>
                        </div>
                    </div>
                </div>

                {{-- Détails Visite & Accompagnants --}}
                <div class="col-md-8">
                    <div class="card border-0 shadow-sm rounded-4 mb-4">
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
                                    <label class="small text-muted fw-bold text-uppercase">Agent Rencontré</label>
                                    <div class="d-flex align-items-center mt-2">
                                        <div class="bg-light p-2 rounded-3 me-3 text-primary shadow-sm"><i class="bi bi-person-badge fs-5"></i></div>
                                        <p class="h6 fw-bold mb-0 text-dark">{{ $visite->agent->nom_complet ?? 'Agent inconnu' }}</p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label class="small text-muted fw-bold text-uppercase">Bureau / Salle</label>
                                    <div class="d-flex align-items-center mt-2">
                                        <div class="bg-light p-2 rounded-3 me-3 text-info shadow-sm"><i class="bi bi-door-open fs-5"></i></div>
                                        <p class="h6 fw-bold mb-0 text-dark">
                                            {{ $visite->salle->nom ?? 'N/A' }} 
                                            <small class="text-muted text-capitalize">({{ isset($visite->salle) ? ($visite->salle->etage == 0 ? 'RDC' : $visite->salle->etage.'e étage') : '' }})</small>
                                        </p>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <label class="small text-muted fw-bold text-uppercase">Motif de la visite</label>
                                    <div class="mt-2 p-3 bg-light rounded-4 border">
                                        <p class="mb-0 italic">{{ $visite->motif }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- NOUVEAU : Bloc Délégation (Accompagnants) --}}
                    @if($visite->accompagnants && $visite->accompagnants->count() > 0)
                    <div class="card border-0 shadow-sm rounded-4">
                        <div class="card-header bg-white border-0 py-3">
                            <h6 class="fw-bold mb-0 text-dark">
                                <i class="bi bi-people-fill me-2 text-primary"></i>Délégation / Accompagnants ({{ $visite->accompagnants->count() }})
                            </h6>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0">
                                    <thead class="bg-light">
                                        <tr>
                                            <th class="ps-4 border-0 small text-muted">NOM COMPLET</th>
                                            <th class="border-0 small text-muted">PIÈCE</th>
                                            <th class="text-end pe-4 border-0 small text-muted">ACTION</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($visite->accompagnants as $accompagnant)
                                        <tr>
                                            <td class="ps-4 fw-bold text-dark">{{ $accompagnant->nom_complet }}</td>
                                            <td>
                                                <span class="badge bg-light text-dark border small">{{ $accompagnant->type_piece }}</span>
                                                <small class="ms-1 text-muted">{{ $accompagnant->numero_piece ?? 'N/A' }}</small>
                                            </td>
                                            <td class="text-end pe-4">
                                                @if($accompagnant->photo_cnib)
                                                    <a href="{{ asset('storage/' . $accompagnant->photo_cnib) }}" target="_blank" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                                                        <i class="bi bi-image me-1"></i> CNIB
                                                    </a>
                                                @else
                                                    <span class="text-muted small">Aucun justificatif</span>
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

{{-- 3. STRUCTURE DU BADGE POUR L'IMPRESSION --}}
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
                @if($visite->visiteur && $visite->visiteur->photo)
                    <img src="{{ asset('storage/' . $visite->visiteur->photo) }}" class="v-photo-img">
                @else
                    <div class="v-photo-placeholder">PHOTO</div>
                @endif
            </div>

            <div class="v-name-section">
                <div class="v-lastname">{{ strtoupper($visite->visiteur->nom ?? 'N/A') }}</div>
                <div class="v-firstname">{{ $visite->visiteur->prenom ?? '' }}</div>
            </div>

            <div class="v-info-box">
                <div class="v-info-row"><span>HÔTE:</span> <strong>{{ $visite->agent->nom_complet ?? 'N/A' }}</strong></div>
                <div class="v-info-row"><span>BUREAU:</span> <strong>{{ $visite->salle->nom ?? 'N/A' }}</strong></div>
            </div>
        </div>

        <div class="badge-v-footer">
            <div class="v-footer-content">
                <div class="v-footer-text">
                    <span class="v-badge-num">BADGE N° {{ $visite->numero_badge ?? 'N/A' }}</span>
                    <span class="v-date">{{ date('d/m/Y H:i') }}</span>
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

<style>
    /* --- Styles Interface Écran --- */
    .pulse-dot { animation: pulse-green 2s infinite; font-size: 0.6rem; vertical-align: middle; color: #198754; }
    @keyframes pulse-green { 0% { opacity: 1; } 50% { opacity: 0.3; } 100% { opacity: 1; } }
    .bg-success-subtle { background-color: #d1e7dd !important; color: #0f5132 !important; }
    .bg-danger-subtle { background-color: #f8d7da !important; color: #842029 !important; }

    /* --- Styles Impression / Badge --- */
    #badge-fcpb-reel { display: none; }

    @media print {
        @page { size: portrait; margin: 0; }
        body * { visibility: hidden; }
        #badge-fcpb-reel, #badge-fcpb-reel * { visibility: visible; }
        #badge-fcpb-reel {
            display: block !important;
            position: absolute; left: 50%; top: 10mm;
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

    .badge-v-container { display: flex; flex-direction: column; height: 100%; font-family: 'Segoe UI', sans-serif; }
    
    .badge-v-header { 
        background-color: #248a3d !important; height: 20%; 
        display: flex; flex-direction: column; align-items: center; justify-content: center; 
        color: white; position: relative; 
    }
    .cordon-hole { width: 10mm; height: 3mm; background: white; border-radius: 5px; position: absolute; top: 2mm; opacity: 0.2; }
    .v-logo { width: 28px; margin-top: 4px; }
    .v-brand { font-size: 10px; font-weight: bold; letter-spacing: 1px; }

    .badge-v-body { flex: 1; padding: 8px; text-align: center; display: flex; flex-direction: column; justify-content: space-around; }
    .v-pass-title { color: #248a3d; font-weight: 900; font-size: 12px; border-bottom: 2px solid #248a3d; display: inline-block; padding-bottom: 2px; margin-bottom: 5px;}
    
    .v-photo-wrapper { margin: 0 auto; }
    .v-photo-img { width: 65px; height: 65px; border-radius: 6px; border: 1.5px solid #248a3d; object-fit: cover; }
    .v-photo-placeholder { width: 65px; height: 65px; border-radius: 6px; background: #f0f0f0; margin: 0 auto; display: flex; align-items: center; justify-content: center; font-size: 10px; border: 1px dashed #ccc; }

    .v-lastname { font-size: 11px; font-weight: 900; color: #000; margin-top: 4px; line-height: 1; }
    .v-firstname { font-size: 9px; color: #555; }

    .v-info-box { text-align: left; background: #f8f9fa; padding: 6px; border-radius: 4px; font-size: 8px; border: 1px solid #eee; margin-top: 5px; }
    .v-info-row { display: flex; justify-content: space-between; margin-bottom: 2px; border-bottom: 0.5px solid #eee; }

    .badge-v-footer { 
        height: 18%; 
        background: #f4f4f4 !important; 
        border-top: 1px solid #ddd;
        padding: 5px 10px;
    }

    .v-footer-content {
        display: flex;
        align-items: center;
        justify-content: space-between;
        height: 100%;
        width: 100%;
    }

    .v-footer-text { 
        display: flex; 
        flex-direction: column; 
        justify-content: center;
        text-align: left;
    }

    .v-badge-num { font-size: 8px; font-weight: 800; color: #248a3d !important; display: block; }
    .v-date { font-size: 7px; color: #666; font-weight: 500; }

    .v-qr-wrapper {
        background: white;
        padding: 3px;
        border-radius: 3px;
        border: 1px solid #ccc;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .v-qr-img { width: 32px; height: 32px; }
</style>
@endsection