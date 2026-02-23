@extends('layouts.principal')

@section('contenu')
<style>
    .single-screen-container { max-height: calc(100vh - 100px); overflow-y: auto; }
    .compact-card { padding: 1.25rem !important; margin-bottom: 1rem !important; border: none !important; }
    .signature-wrapper {
        border: 2px dashed #cbd5e0 !important;
        background: #f8fafc !important;
        cursor: crosshair;
        border-radius: 12px;
        height: 180px !important;
        position: relative;
        overflow: hidden;
    }
    canvas#signature-pad { width: 100% !important; height: 100% !important; touch-action: none; }
    #my_camera, #results { width: 160px !important; height: 160px !important; margin: 0 auto; }
    .form-label { margin-bottom: 0.3rem; font-size: 0.85rem; color: #4a5568; }
    .bg-light-custom { background-color: #f1f5f9 !important; }
    /* Style pour les erreurs sur les inputs */
    .is-invalid-custom { border: 1px solid #dc3545 !important; background-color: #fff5f5 !important; }
</style>

<div class="container-fluid py-3 single-screen-container">
    {{-- BARRE D'ENTÊTE --}}
    <div class="d-flex align-items-center mb-4">
        <a href="{{ route('visiteurs.index') }}" class="btn btn-white rounded-circle shadow-sm me-3 border">
            <i class="bi bi-arrow-left"></i>
        </a>
        <h4 class="fw-bold mb-0">Nouveau Visiteur</h4>
    </div>

    {{-- GESTION DES ERREURS DÉTAILLÉE --}}
    @if ($errors->any())
        <div class="alert alert-danger shadow-sm border-0 rounded-4 mb-4 animate__animated animate__shakeX">
            <h6 class="fw-bold text-danger"><i class="bi bi-exclamation-triangle-fill me-2"></i> Erreur de saisie :</h6>
            <ul class="mb-0 small">
                @if($errors->has('telephone')) 
                    <li><strong>Téléphone :</strong> Ce numéro est déjà utilisé par un autre visiteur.</li> 
                @endif
                @if($errors->has('numero_piece')) 
                    <li><strong>Numéro de pièce :</strong> Ce document (CNIB/Passeport) existe déjà dans la base.</li> 
                @endif
                @if($errors->has('email')) 
                    <li><strong>Email :</strong> Cette adresse email est déjà enregistrée.</li> 
                @endif
                {{-- Autres erreurs génériques --}}
                @foreach ($errors->all() as $error)
                    @if(!in_array($error, [$errors->first('telephone'), $errors->first('numero_piece'), $errors->first('email')]))
                        <li>{{ $error }}</li>
                    @endif
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('visiteurs.store') }}" method="POST" id="visitorForm" enctype="multipart/form-data">
        @csrf
        <div class="row g-3">
            
            {{-- SECTION GAUCHE : PHOTO & TYPES --}}
            <div class="col-md-3">
                <div class="card shadow-sm rounded-4 compact-card text-center h-100">
                    <label class="fw-bold small mb-3 d-block text-uppercase text-muted">Photo Visiteur / Pièce</label>
                    
                    <div class="mx-auto mb-3 position-relative" style="width: 160px; height: 160px;">
                        <div id="my_camera" class="rounded-4 border shadow-sm overflow-hidden"></div>
                        <div id="results" class="d-none rounded-4 border shadow-sm overflow-hidden position-absolute top-0 start-0 bg-white"></div>
                    </div>

                    <div class="btn-group w-100 mb-4 shadow-sm rounded-3">
                        <button type="button" class="btn btn-primary btn-sm" onclick="take_snapshot()">
                            <i class="bi bi-camera-fill me-1"></i> Capturer
                        </button>
                        <label class="btn btn-dark btn-sm mb-0" style="cursor: pointer;">
                            <i class="bi bi-upload me-1"></i> Fichier 
                            <input type="file" id="photo_file" class="d-none" accept="image/*" onchange="previewFile(this)">
                        </label>
                    </div>
                    <input type="hidden" name="photo_base64" id="photo_base64">

                    <div class="text-start border-top pt-3">
                        <div class="mb-3">
                            <label class="form-label fw-bold text-uppercase small">Type de visiteur *</label>
                            <select name="type" class="form-select form-select-sm border-0 bg-light-custom shadow-sm" required>
                                <option value="externe" {{ old('type') == 'externe' ? 'selected' : '' }}>Externe</option>
                                <option value="prestataire" {{ old('type') == 'prestataire' ? 'selected' : '' }}>Prestataire</option>
                                <option value="interne" {{ old('type') == 'interne' ? 'selected' : '' }}>Personnel / Interne</option>
                            </select>
                        </div>

                        <div>
                            <label class="form-label fw-bold text-uppercase small">Sexe *</label>
                            <select name="sexe" class="form-select form-select-sm border-0 bg-light-custom shadow-sm" required>
                                <option value="" selected disabled>Choisir...</option>
                                <option value="M" {{ old('sexe') == 'M' ? 'selected' : '' }}>Masculin</option>
                                <option value="F" {{ old('sexe') == 'F' ? 'selected' : '' }}>Féminin</option>
                                <option value="A" {{ old('sexe') == 'A' ? 'selected' : '' }}>Autre</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            {{-- SECTION DROITE : INFOS & SIGNATURE --}}
            <div class="col-md-9">
                <div class="card shadow-sm rounded-4 compact-card mb-3">
                    <h6 class="fw-bold mb-4 text-primary d-flex align-items-center">
                        <span class="bg-primary text-white rounded-circle me-2 d-inline-flex align-items-center justify-content-center" style="width:24px; height:24px; font-size:12px;">1</span>
                        Informations Générales
                    </h6>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Nom *</label>
                            <input type="text" name="nom" class="form-control form-control-sm border-0 bg-light-custom shadow-sm" value="{{ old('nom') }}" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Prénom(s) *</label>
                            <input type="text" name="prenom" class="form-control form-control-sm border-0 bg-light-custom shadow-sm" value="{{ old('prenom') }}" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Téléphone *</label>
                            <input type="text" name="telephone" class="form-control form-control-sm border-0 bg-light-custom shadow-sm {{ $errors->has('telephone') ? 'is-invalid-custom' : '' }}" value="{{ old('telephone') }}" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Type de pièce *</label>
                            <select name="type_piece" class="form-select form-select-sm border-0 bg-light-custom shadow-sm" required>
                                <option value="CNIB" {{ old('type_piece') == 'CNIB' ? 'selected' : '' }}>CNIB</option>
                                <option value="PASSEPORT" {{ old('type_piece') == 'PASSEPORT' ? 'selected' : '' }}>PASSEPORT</option>
                                <option value="PERMIS" {{ old('type_piece') == 'PERMIS' ? 'selected' : '' }}>PERMIS</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Numéro Pièce *</label>
                            <input type="text" name="numero_piece" class="form-control form-control-sm border-0 bg-light-custom shadow-sm {{ $errors->has('numero_piece') ? 'is-invalid-custom' : '' }}" value="{{ old('numero_piece') }}" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Email</label>
                            <input type="email" name="email" class="form-control form-control-sm border-0 bg-light-custom shadow-sm {{ $errors->has('email') ? 'is-invalid-custom' : '' }}" value="{{ old('email') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Entreprise</label>
                            <input type="text" name="entreprise" class="form-control form-control-sm border-0 bg-light-custom shadow-sm" value="{{ old('entreprise') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Fonction</label>
                            <input type="text" name="fonction" class="form-control form-control-sm border-0 bg-light-custom shadow-sm" value="{{ old('fonction') }}">
                        </div>
                    </div>
                </div>

                <div class="card shadow-sm rounded-4 compact-card">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h6 class="fw-bold mb-0 text-primary d-flex align-items-center">
                            <span class="bg-primary text-white rounded-circle me-2 d-inline-flex align-items-center justify-content-center" style="width:24px; height:24px; font-size:12px;">2</span>
                            Signature (Optionnelle)
                        </h6>
                        <button type="button" class="btn btn-outline-danger btn-sm rounded-pill px-3" onclick="clearSignature()">
                            <i class="bi bi-eraser"></i> Effacer
                        </button>
                    </div>
                    
                    <div class="signature-wrapper mb-4">
                        <canvas id="signature-pad"></canvas>
                    </div>
                    <input type="hidden" name="signature_base64" id="signature_base64">
                    
                    <div class="d-flex gap-3">
                        <a href="{{ route('visiteurs.index') }}" class="btn btn-light rounded-pill px-4 border text-muted fw-bold">ANNULER</a>
                        <button type="submit" class="btn btn-primary rounded-pill fw-bold py-2 shadow-sm flex-grow-1" id="submitBtn">
                            <i class="bi bi-check-circle-fill me-2"></i> ENREGISTRER LE VISITEUR
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

{{-- SCRIPTS --}}
<script src="https://cdnjs.cloudflare.com/ajax/libs/webcamjs/1.0.26/webcam.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/signature_pad@4.1.7/dist/signature_pad.umd.min.js"></script>

<script>
    // Configuration Webcam optimisée pour localhost
    Webcam.set({ 
        width: 160, 
        height: 160, 
        dest_width: 640, 
        dest_height: 480, 
        image_format: 'jpeg', 
        jpeg_quality: 90,
        force_flash: false
    });
    
    // Tentative d'attachement avec gestion d'erreur
    try {
        Webcam.attach('#my_camera');
    } catch (err) {
        console.error("Webcam non disponible : ", err);
    }

    function displayPreview(source) {
        const results = document.getElementById('results');
        results.innerHTML = '<img src="'+source+'" class="w-100 h-100" style="object-fit:cover;"/>';
        results.classList.remove('d-none');
    }

    function take_snapshot() {
        Webcam.snap(function(data_uri) {
            document.getElementById('photo_base64').value = data_uri;
            displayPreview(data_uri);
        });
    }

    function previewFile(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) { 
                document.getElementById('photo_base64').value = e.target.result;
                displayPreview(e.target.result); 
            };
            reader.readAsDataURL(input.files[0]);
        }
    }

    // Signature Pad
    const canvas = document.getElementById('signature-pad');
    const signaturePad = new SignaturePad(canvas, { 
        backgroundColor: 'rgba(255, 255, 255, 0)', 
        penColor: 'rgb(0, 0, 0)' 
    });

    function resizeCanvas() {
        const ratio = Math.max(window.devicePixelRatio || 1, 1);
        canvas.width = canvas.offsetWidth * ratio;
        canvas.height = canvas.offsetHeight * ratio;
        canvas.getContext("2d").scale(ratio, ratio);
        signaturePad.clear(); // Important pour réinitialiser après redimensionnement
    }

    window.addEventListener("load", resizeCanvas);
    function clearSignature() { signaturePad.clear(); }

    document.getElementById('visitorForm').addEventListener('submit', function(e) {
        if (!signaturePad.isEmpty()) {
            document.getElementById('signature_base64').value = signaturePad.toDataURL('image/png');
        }

        const btn = document.getElementById('submitBtn');
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Enregistrement...';
    });
</script>
@endsection