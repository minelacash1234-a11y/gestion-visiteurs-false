@extends('layouts.principal')

@section('contenu')
<div class="container-fluid py-4 bg-light">
    {{-- Header --}}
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
        {{-- Section Gauche : Formulaire --}}
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-4 text-primary border-bottom pb-2">Détails du Visiteur</h5>
                    
                    @if(isset($rdv))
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
                                <input type="text" id="form_hote" class="form-control" value="{{ $rdv->agent->nom_complet ?? $rdv->nom_hote }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Service / Bureau</label>
                                <input type="text" id="form_service" class="form-control" value="{{ $rdv->batiment }} - {{ $rdv->salle_bureau }}">
                            </div>
                        </div>
                    </form>
                    @else
                    <div class="alert alert-info border-0 shadow-sm rounded-3">
                        <i class="bi bi-info-circle me-2"></i> Aucun rendez-vous sélectionné pour l'impression.
                    </div>
                    @endif
                </div>
            </div>

            {{-- Scanner Section --}}
            <div id="scanner-section" class="card border-0 shadow-sm rounded-4 d-none">
                <div class="card-header bg-dark text-white fw-bold d-flex justify-content-between">
                    <span>Scan de Sortie Rapide</span>
                    <button class="btn btn-sm btn-outline-light border-0" onclick="stopScanner()">✖</button>
                </div>
                <div class="card-body text-center">
                    <div id="reader" style="width: 100%; border-radius: 10px;"></div>
                </div>
            </div>
        </div>

        {{-- Section Droite : Aperçu Badge --}}
        <div class="col-lg-5">
            <div class="sticky-top" style="top: 20px;">
                <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
                    <div class="card-header bg-white py-3 border-0">
                        <h6 class="m-0 fw-bold text-center text-muted text-uppercase small">Aperçu Avant Impression (Format CR80)</h6>
                    </div>
                    <div class="card-body bg-secondary bg-opacity-10 d-flex flex-column align-items-center py-5">
                        
                        <div id="badge-print-area" class="bg-white shadow-lg position-relative badge-frame">
                            {{-- Header Badge --}}
                            <div class="badge-header d-flex align-items-center p-2 bg-white border-bottom border-success border-2">
                                <img src="{{ asset('img/logo-fcpb.png') }}" style="height: 30px;">
                                <div class="ms-2" style="font-size: 8px; line-height: 1.1; font-weight: 800; color: #008751;">
                                    FAITIERE DES CAISSES POPULAIRES<br>DU BURKINA
                                </div>
                            </div>

                            <div class="d-flex flex-grow-1 overflow-hidden">
                                {{-- Colonne Photo + QR --}}
                                <div class="p-2 border-end text-center bg-light bg-opacity-50" style="width: 35%;">
                                    <img id="pv_photo" src="{{ asset($rdv && $rdv->visiteur->photo ? 'storage/'.$rdv->visiteur->photo : 'img/default-avatar.png') }}" 
                                         class="rounded mb-2 border shadow-sm" style="width: 65px; height: 75px; object-fit: cover; background: white;">
                                    
                                    <div class="bg-white p-1 rounded border">
                                        @if(isset($rdv) && $rdv->qr_code_token)
                                            {!! QrCode::size(45)->generate($rdv->qr_code_token) !!}
                                        @else
                                            <div style="font-size: 8px;" class="py-2 text-muted">QR CODE</div>
                                        @endif
                                    </div>
                                </div>

                                {{-- Colonne Infos --}}
                                <div class="p-2 flex-grow-1 position-relative">
                                    <div class="badge bg-danger text-white px-2 py-1 mb-2 w-100" id="pv_type" style="font-size: 10px; font-weight: 900; letter-spacing: 1px;">
                                        {{ $rdv ? 'VISITEUR' : 'TYPE' }}
                                    </div>
                                    
                                    <h6 class="fw-bold mb-1 text-uppercase" id="pv_nom" style="font-size: 11px; color: #1a1a1a; line-height: 1.2;">
                                        {{ $rdv ? $rdv->visiteur->nom.' '.$rdv->visiteur->prenom : 'NOM DU VISITEUR' }}
                                    </h6>

                                    <div style="font-size: 8.5px; color: #444;">
                                        <div class="mb-1 text-truncate">Hôte: <span class="fw-bold text-dark" id="pv_hote">{{ $rdv->agent->nom_complet ?? $rdv->nom_hote ?? '-' }}</span></div>
                                        <div class="mb-1 text-truncate">Service: <span class="fw-bold text-dark" id="pv_service">{{ $rdv->batiment ?? '-' }}</span></div>
                                        <div>Niveau: <span class="fw-bold text-danger text-uppercase" id="pv_acces">Standard</span></div>
                                    </div>

                                    <div class="position-absolute bottom-0 end-0 p-1">
                                        <span class="badge bg-dark rounded-0" style="font-size: 8px;">ID: {{ $rdv ? str_pad($rdv->id, 5, '0', STR_PAD_LEFT) : '00000' }}</span>
                                    </div>
                                </div>
                            </div>

                            {{-- Footer Badge --}}
                            <div class="bg-success text-white text-center py-1 mt-auto" style="font-size: 7px; font-weight: bold; letter-spacing: 0.3px;">
                                CE BADGE DOIT ÊTRE RENDU À LA SORTIE
                            </div>
                        </div>

                        <div class="mt-5 w-100 px-4">
                            <button onclick="window.print()" class="btn btn-primary w-100 py-3 rounded-pill fw-bold shadow">
                                <i class="bi bi-printer-fill me-2"></i>LANCER L'IMPRESSION
                            </button>
                            <div class="text-center mt-3">
                                <small class="text-muted"><i class="bi bi-shield-check me-1"></i> Système certifié FCPB</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* Design spécifique au format Badge (86x54mm) */
.badge-frame {
    width: 86mm; 
    height: 54mm; 
    border-radius: 6px; 
    border: 1px solid #ccc; 
    overflow: hidden; 
    display: flex; 
    flex-direction: column;
    background: white;
}

@media print {
    /* Cacher tout sauf le badge */
    .no-print, nav, footer, header, .sidebar { display: none !important; }
    body { background: white !important; margin: 0; padding: 0; }
    
    .container-fluid { padding: 0 !important; margin: 0 !important; }
    .row { margin: 0 !important; }
    .col-lg-5 { width: 100% !important; padding: 0 !important; margin: 0 !important; }

    #badge-print-area { 
        position: fixed;
        top: 0;
        left: 0;
        width: 86mm !important; 
        height: 54mm !important;
        margin: 0; 
        padding: 0;
        border: none !important;
        box-shadow: none !important;
        visibility: visible !important;
        z-index: 9999;
    }
    
    /* Forcer la visibilité du badge et de ses enfants */
    body * { visibility: hidden; }
    #badge-print-area, #badge-print-area * { visibility: visible; }
    
    @page { 
        size: 86mm 54mm; 
        margin: 0; 
    }
}
</style>

<script src="https://unpkg.com/html5-qrcode"></script>
<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // 1. Synchronisation temps réel Formulaire -> Badge
    const textMappings = {
        'form_nom': 'pv_nom',
        'form_hote': 'pv_hote',
        'form_service': 'pv_service'
    };

    Object.keys(textMappings).forEach(inputId => {
        const input = document.getElementById(inputId);
        if(input) {
            input.addEventListener('input', function() {
                document.getElementById(textMappings[inputId]).innerText = this.value.toUpperCase();
            });
        }
    });

    const selectMappings = {
        'form_type': 'pv_type',
        'form_acces': 'pv_acces'
    };

    Object.keys(selectMappings).forEach(selectId => {
        const select = document.getElementById(selectId);
        if(select) {
            select.addEventListener('change', function() {
                const target = document.getElementById(selectMappings[selectId]);
                target.innerText = this.value;
                // Petit effet visuel si accès spécial
                if(this.value === 'Total') target.className = 'fw-bold text-success';
                else if(this.value === 'Limité') target.className = 'fw-bold text-warning';
            });
        }
    });
});

// 2. Logique Scanner
let html5QrcodeScanner;

function startScanner() {
    document.getElementById('scanner-section').classList.remove('d-none');
    html5QrcodeScanner = new Html5QrcodeScanner("reader", { 
        fps: 15, 
        qrbox: {width: 250, height: 250} 
    });
    
    html5QrcodeScanner.render((decodedText) => {
        html5QrcodeScanner.clear();
        axios.post("{{ route('rendez_vous.checkout.qr') }}", { 
            qr_token: decodedText,
            _token: "{{ csrf_token() }}" 
        })
        .then(res => {
            alert("Sortie validée : " + res.data.message);
            location.reload();
        })
        .catch(err => {
            alert("Erreur: " + (err.response?.data?.message || "Le badge n'est pas reconnu"));
            stopScanner();
        });
    });
}

function stopScanner() {
    if(html5QrcodeScanner) {
        html5QrcodeScanner.clear();
    }
    document.getElementById('scanner-section').classList.add('d-none');
}
</script>
@endsection