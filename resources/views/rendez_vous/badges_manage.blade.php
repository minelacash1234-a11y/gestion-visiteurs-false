@extends('layouts.principal')

@section('contenu')
<div class="container-fluid py-4 bg-light">
    <div class="d-flex justify-content-between align-items-center mb-4 bg-white p-3 rounded-3 shadow-sm no-print">
        <div class="d-flex align-items-center">
            <img src="{{ asset('img/logo-fcpb.png') }}" alt="FCPB" style="height: 50px;" class="me-3">
            <div>
                <h4 class="mb-0 fw-bold text-dark">Gestion & Impression des Badges</h4>
                <p class="text-muted small mb-0">Interface de contrôle d'accès sécurisé - FCPB Burkina</p>
            </div>
        </div>
        <div class="d-flex gap-2">
            <button class="btn btn-dark rounded-pill" onclick="startScanner()">
                <i class="bi bi-qr-code-scan me-2"></i>Scanner Sortie
            </button>
            <a href="{{ route('rendez_vous.index') }}" class="btn btn-outline-secondary rounded-pill px-4">Retour</a>
        </div>
    </div>

    <div class="row no-print">
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-4 text-primary border-bottom pb-2">Détails du Visiteur</h5>
                    
                    @if($rdv)
                    <form id="badgeForm">
                        <div class="row g-3">
                            <div class="col-md-12">
                                <label class="form-label small fw-bold text-uppercase">Nom complet</label>
                                <input type="text" id="form_nom" class="form-control bg-light" value="{{ $rdv->visiteur->nom }} {{ $rdv->visiteur->prenom }}" readonly>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Type de Profil</label>
                                <select id="form_type" class="form-select border-primary shadow-sm">
                                    <option value="VISITEUR" selected>Visiteur</option>
                                    <option value="PRESTATAIRE">Prestataire</option>
                                    <option value="FOURNISSEUR">Fournisseur</option>
                                    <option value="VIP">⭐ VIP</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Niveau d'Accès</label>
                                <select id="form_acces" class="form-select border-primary shadow-sm">
                                    <option value="Standard" selected>Standard</option>
                                    <option value="Limité">Accès Limité</option>
                                    <option value="Total">Accès Total</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Hôte (Rencontre)</label>
                                <input type="text" id="form_hote" class="form-control" value="{{ $rdv->hote }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Service / Bureau</label>
                                <input type="text" id="form_service" class="form-control" value="{{ $rdv->batiment }} - {{ $rdv->salle_bureau }}">
                            </div>
                        </div>
                    </form>
                    @else
                    <div class="alert alert-info border-0 shadow-sm rounded-3">
                        <i class="bi bi-info-circle me-2"></i> Sélectionnez un rendez-vous dans la liste pour générer un badge.
                    </div>
                    @endif
                </div>
            </div>

            <div id="scanner-section" class="card border-0 shadow-sm rounded-4 d-none">
                <div class="card-header bg-dark text-white fw-bold">Scan de Sortie Rapide</div>
                <div class="card-body text-center">
                    <div id="reader" style="width: 100%; border-radius: 10px;"></div>
                    <button class="btn btn-sm btn-danger mt-3" onclick="stopScanner()">Fermer Camera</button>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="sticky-top" style="top: 20px;">
                <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
                    <div class="card-header bg-white py-3 border-0">
                        <h6 class="m-0 fw-bold text-center text-muted">Aperçu Avant Impression</h6>
                    </div>
                    <div class="card-body bg-secondary bg-opacity-10 d-flex flex-column align-items-center py-5">
                        
                        <div id="badge-print-area" class="bg-white shadow-lg position-relative badge-frame">
                            <div class="badge-header d-flex align-items-center p-2 bg-white border-bottom border-success border-2">
                                <img src="{{ asset('img/logo-fcpb.png') }}" style="height: 30px;">
                                <div class="ms-2" style="font-size: 8px; line-height: 1.1; font-weight: 800; color: #008751;">
                                    FAITIERE DES CAISSES POPULAIRES<br>DU BURKINA
                                </div>
                            </div>

                            <div class="d-flex flex-grow-1">
                                <div class="p-2 border-end text-center" style="width: 35%;">
                                    <img id="pv_photo" src="{{ asset($rdv && $rdv->visiteur->photo ? 'storage/'.$rdv->visiteur->photo : 'img/default-avatar.png') }}" 
                                         class="rounded mb-2 border shadow-sm" style="width: 65px; height: 75px; object-fit: cover;">
                                    
                                    <div class="bg-light p-1 rounded">
                                        @if($rdv)
                                            {!! QrCode::size(45)->generate($rdv->qr_code_token) !!}
                                        @else
                                            <div style="font-size: 8px;" class="py-2 text-muted">QR CODE</div>
                                        @endif
                                    </div>
                                </div>

                                <div class="p-2 flex-grow-1 position-relative">
                                    <div class="badge bg-danger text-white px-2 py-1 mb-2 w-100" id="pv_type" style="font-size: 10px; font-weight: 900;">
                                        {{ $rdv ? 'VISITEUR' : 'TYPE' }}
                                    </div>
                                    
                                    <h6 class="fw-bold mb-1 text-uppercase text-truncate" id="pv_nom" style="font-size: 11px; color: #1a1a1a;">
                                        {{ $rdv ? $rdv->visiteur->nom.' '.$rdv->visiteur->prenom : 'NOM DU VISITEUR' }}
                                    </h6>

                                    <div style="font-size: 8.5px; color: #555;">
                                        <div class="mb-1">Hôte: <span class="fw-bold text-dark text-truncate d-inline-block w-75 align-bottom" id="pv_hote">{{ $rdv->hote ?? '-' }}</span></div>
                                        <div class="mb-1">Service: <span class="fw-bold text-dark text-truncate d-inline-block w-75 align-bottom" id="pv_service">{{ $rdv->batiment ?? '-' }}</span></div>
                                        <div>Niveau: <span class="fw-bold text-danger" id="pv_acces">Standard</span></div>
                                    </div>

                                    <div class="position-absolute bottom-0 end-0 p-1">
                                        <span class="badge bg-dark rounded-0" style="font-size: 8px;">N° {{ $rdv ? str_pad($rdv->id, 4, '0', STR_PAD_LEFT) : '0000' }}</span>
                                    </div>
                                </div>
                            </div>

                            <div class="bg-success text-white text-center py-1 mt-auto" style="font-size: 7px; letter-spacing: 0.5px;">
                                CE BADGE DOIT ÊTRE PORTÉ VISIBLEMENT ET RENDU À LA SORTIE
                            </div>
                        </div>

                        <div class="mt-5 w-100 px-4">
                            <button onclick="window.print()" class="btn btn-primary w-100 py-3 rounded-pill fw-bold shadow">
                                <i class="bi bi-printer-fill me-2"></i>LANCER L'IMPRESSION
                            </button>
                            <div class="text-center mt-3">
                                <small class="text-muted"><i class="bi bi-shield-check me-1"></i> Système de traçabilité FCPB</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* Style de l'aperçu écran */
.badge-frame {
    width: 86mm; 
    height: 54mm; 
    border-radius: 8px; 
    border: 1px solid #ddd; 
    overflow: hidden; 
    display: flex; 
    flex-direction: column;
}

/* 🖨️ CONFIGURATION IMPRESSION */
@media print {
    .no-print { display: none !important; }
    body { background-color: white !important; margin: 0; padding: 0; }
    
    #badge-print-area { 
        position: absolute; 
        left: 0; top: 0; 
        width: 86mm !important; 
        height: 54mm !important;
        margin: 0; 
        padding: 0;
        border: none !important;
        box-shadow: none !important;
        visibility: visible !important;
    }
    
    body * { visibility: hidden; }
    #badge-print-area, #badge-print-area * { visibility: visible; }
    
    @page { size: 86mm 54mm; margin: 0; }
}
</style>

<script src="https://unpkg.com/html5-qrcode"></script>
<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Mapping Inputs -> Preview
        const mapping = {
            'form_nom': 'pv_nom',
            'form_hote': 'pv_hote',
            'form_service': 'pv_service'
        };

        // Inputs Texte
        Object.keys(mapping).forEach(id => {
            const el = document.getElementById(id);
            if(el) {
                el.addEventListener('input', function() {
                    document.getElementById(mapping[id]).innerText = this.value;
                });
            }
        });

        // Sélecteurs (Type et Accès)
        const selects = {
            'form_type': 'pv_type',
            'form_acces': 'pv_acces'
        };

        Object.keys(selects).forEach(id => {
            const el = document.getElementById(id);
            if(el) {
                el.addEventListener('change', function() {
                    document.getElementById(selects[id]).innerText = this.value;
                });
            }
        });
    });

    // Gestion du Scanner
    let html5QrcodeScanner;

    function startScanner() {
        document.getElementById('scanner-section').classList.remove('d-none');
        html5QrcodeScanner = new Html5QrcodeScanner("reader", { fps: 10, qrbox: 250 });
        html5QrcodeScanner.render((decodedText) => {
            html5QrcodeScanner.clear();
            axios.post("{{ route('rendez_vous.checkout.qr') }}", { 
                qr_token: decodedText,
                _token: "{{ csrf_token() }}" 
            })
            .then(res => {
                alert(res.data.message);
                location.reload();
            })
            .catch(err => {
                alert("Erreur: " + (err.response?.data?.message || "Erreur inconnue"));
                stopScanner();
            });
        });
    }

    function stopScanner() {
        if(html5QrcodeScanner) html5QrcodeScanner.clear();
        document.getElementById('scanner-section').classList.add('d-none');
    }
</script>
@endsection