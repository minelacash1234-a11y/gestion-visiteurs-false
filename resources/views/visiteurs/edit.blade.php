@extends('layouts.principal')

@section('contenu')
<div class="container-fluid py-4" style="background: #f4f7fa; min-height: 100vh;">
    {{-- Entête de page --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold text-dark">
                <i class="bi bi-pencil-square me-2 text-primary"></i>Modifier Visiteur
            </h2>
            <p class="text-muted">Mise à jour du profil de <strong>{{ $visiteur->nom }} {{ $visiteur->prenom }}</strong></p>
        </div>
        <div>
            <a href="{{ route('visiteurs.index') }}" class="btn btn-outline-secondary rounded-pill px-4 shadow-sm">
                <i class="bi bi-arrow-left me-2"></i>Retour au répertoire
            </a>
        </div>
    </div>

    {{-- Affichage des erreurs de validation --}}
    @if ($errors->any())
        <div class="alert alert-danger border-0 shadow-sm rounded-4 mb-4">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('visiteurs.update', $visiteur->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="row g-4">
            {{-- Colonne GAUCHE : Gestion de la Photo --}}
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm rounded-4 p-4 text-center h-100">
                    <h6 class="fw-bold mb-3 text-uppercase small text-muted">Photo Visiteur / Pièce</h6>
                    
                    <div class="position-relative mx-auto mb-3" style="width: 250px; height: 200px;">
                        <div id="my_camera" class="rounded-4 border shadow-sm w-100 h-100 overflow-hidden bg-light d-flex align-items-center justify-content-center">
                            @if($visiteur->photo)
                                <img src="{{ asset('storage/' . $visiteur->photo) }}" class="img-fluid w-100 h-100" style="object-fit: cover;" id="current_photo">
                            @else
                                <i class="bi bi-person-bounding-box text-secondary" style="font-size: 4rem;"></i>
                            @endif
                        </div>
                        <span class="badge bg-primary position-absolute top-0 end-0 m-2 shadow-sm" id="cam-indicator" style="display:none;">Caméra active</span>
                    </div>

                    <div class="d-grid gap-2 mb-3">
                        <div class="btn-group shadow-sm rounded-pill overflow-hidden">
                            <button type="button" class="btn btn-primary btn-sm" id="btn-snap" onclick="take_snapshot()" style="display:none;">
                                <i class="bi bi-camera-fill me-1"></i> Capturer
                            </button>
                            <button type="button" class="btn btn-outline-primary btn-sm" id="btn-reprendre" onclick="setupWebcam()">
                                <i class="bi bi-camera me-1"></i> {{ $visiteur->photo ? 'Changer la photo' : 'Activer Caméra' }}
                            </button>
                            <button type="button" class="btn btn-dark btn-sm" onclick="document.getElementById('photo_file').click()">
                                <i class="bi bi-upload me-1"></i> Fichier
                            </button>
                        </div>
                    </div>

                    <input type="hidden" name="photo_base64" id="photo_base64">
                    <input type="file" name="photo" id="photo_file" class="d-none" accept="image/*" onchange="previewFile(event)">

                    <hr class="my-4">

                    <div class="text-start">
                        <label class="form-label fw-bold small text-uppercase">Catégorie du visiteur *</label>
                        <select name="type" class="form-select border-0 bg-light rounded-pill px-3 shadow-sm @error('type') is-invalid @enderror">
                            <option value="externe" {{ old('type', $visiteur->type) == 'externe' ? 'selected' : '' }}>Visiteur Externe</option>
                            <option value="prestataire" {{ old('type', $visiteur->type) == 'prestataire' ? 'selected' : '' }}>Prestataire / Maintenance</option>
                            <option value="interne" {{ old('type', $visiteur->type) == 'interne' ? 'selected' : '' }}>Personnel / Interne</option>
                        </select>
                    </div>
                </div>
            </div>

            {{-- Colonne DROITE : Informations Formulaire --}}
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm rounded-4 p-4">
                    <h5 class="fw-bold mb-4 border-bottom pb-2">Informations personnelles</h5>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted">Nom *</label>
                            <input type="text" name="nom" class="form-control border-0 bg-light rounded-pill shadow-sm" value="{{ old('nom', $visiteur->nom) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted">Prénom(s) *</label>
                            <input type="text" name="prenom" class="form-control border-0 bg-light rounded-pill shadow-sm" value="{{ old('prenom', $visiteur->prenom) }}" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted">Sexe *</label>
                            <div class="input-group">
                                <span class="input-group-text border-0 bg-light rounded-start-pill"><i class="bi bi-gender-ambiguous text-primary"></i></span>
                                <select name="sexe" class="form-select border-0 bg-light rounded-end-pill shadow-sm @error('sexe') is-invalid @enderror" required>
                                    <option value="M" {{ old('sexe', $visiteur->sexe) == 'M' ? 'selected' : '' }}>Masculin</option>
                                    <option value="F" {{ old('sexe', $visiteur->sexe) == 'F' ? 'selected' : '' }}>Féminin</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted">Type de pièce d'identité *</label>
                            <select name="type_piece" class="form-select border-0 bg-light rounded-pill shadow-sm">
                                <option value="CNIB" {{ old('type_piece', $visiteur->type_piece) == 'CNIB' ? 'selected' : '' }}>CNIB</option>
                                <option value="PASSPORT" {{ old('type_piece', $visiteur->type_piece) == 'PASSPORT' ? 'selected' : '' }}>Passeport</option>
                                <option value="PERMIS" {{ old('type_piece', $visiteur->type_piece) == 'PERMIS' ? 'selected' : '' }}>Permis de conduire</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted">Numéro de pièce *</label>
                            <input type="text" name="numero_piece" class="form-control border-0 bg-light rounded-pill shadow-sm" value="{{ old('numero_piece', $visiteur->numero_piece) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted">Téléphone *</label>
                            <div class="input-group">
                                <span class="input-group-text border-0 bg-light rounded-start-pill"><i class="bi bi-telephone text-primary"></i></span>
                                <input type="text" name="telephone" class="form-control border-0 bg-light rounded-end-pill shadow-sm" value="{{ old('telephone', $visiteur->telephone) }}" required>
                            </div>
                        </div>
                        
                        {{-- BLOC CORRIGÉ : Entreprise et Fonction --}}
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted">Entreprise / Organisation</label>
                            <div class="input-group">
                                <span class="input-group-text border-0 bg-light rounded-start-pill"><i class="bi bi-building text-primary"></i></span>
                                <input type="text" name="entreprise" class="form-control border-0 bg-light rounded-end-pill shadow-sm" value="{{ old('entreprise', $visiteur->entreprise) }}">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted">Fonction</label>
                            <div class="input-group">
                                <span class="input-group-text border-0 bg-light rounded-start-pill"><i class="bi bi-briefcase text-primary"></i></span>
                                <input type="text" name="fonction" class="form-control border-0 bg-light rounded-end-pill shadow-sm" value="{{ old('fonction', $visiteur->fonction) }}" placeholder="Ex: Développeur">
                            </div>
                        </div>

                        <div class="col-md-12">
                            <label class="form-label small fw-bold text-muted">Adresse Email</label>
                            <div class="input-group">
                                <span class="input-group-text border-0 bg-light rounded-start-pill"><i class="bi bi-envelope text-primary"></i></span>
                                <input type="email" name="email" class="form-control border-0 bg-light rounded-end-pill shadow-sm" value="{{ old('email', $visiteur->email) }}">
                            </div>
                        </div>
                    </div>

                    <div class="mt-5">
                        <button type="submit" class="btn btn-primary rounded-pill px-5 w-100 shadow-sm fw-bold py-3 transition-all">
                            <i class="bi bi-check-circle me-2"></i>Mettre à jour les informations
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

{{-- Utilisation du fichier local au lieu du CDN --}}
<script src="{{ asset('js/webcam.min.js') }}"></script>

<script>
    Webcam.set({
        width: 250, height: 200, image_format: 'jpeg', jpeg_quality: 90,
        constraints: { facingMode: 'environment' }
    });

    function setupWebcam() {
        document.getElementById('my_camera').innerHTML = '';
        Webcam.attach('#my_camera');
        document.getElementById('btn-snap').style.display = 'inline-block';
        document.getElementById('btn-reprendre').style.display = 'none';
        document.getElementById('cam-indicator').style.display = 'block';
    }

    function take_snapshot() {
        Webcam.snap(function(data_uri) {
            document.getElementById('photo_base64').value = data_uri;
            Webcam.reset();
            document.getElementById('my_camera').innerHTML = '<img src="'+data_uri+'" class="img-fluid w-100 h-100 shadow-inner" style="object-fit: cover;"/>';
            document.getElementById('btn-snap').style.display = 'none';
            document.getElementById('btn-reprendre').style.display = 'inline-block';
            document.getElementById('cam-indicator').style.display = 'none';
            document.getElementById('btn-reprendre').innerHTML = '<i class="bi bi-arrow-clockwise me-1"></i> Reprendre la photo';
        });
    }

    function previewFile(event) {
        var reader = new FileReader();
        reader.onload = function(){
            try { Webcam.reset(); } catch(e) {}
            document.getElementById('my_camera').innerHTML = '<img src="'+reader.result+'" class="img-fluid w-100 h-100" style="object-fit: cover;"/>';
            document.getElementById('photo_base64').value = ""; 
            document.getElementById('btn-snap').style.display = 'none';
            document.getElementById('cam-indicator').style.display = 'none';
            document.getElementById('btn-reprendre').style.display = 'inline-block';
            document.getElementById('btn-reprendre').innerHTML = '<i class="bi bi-camera me-1"></i> Utiliser Caméra';
        };
        reader.readAsDataURL(event.target.files[0]);
    }
</script>

<style>
    .transition-all { transition: all 0.3s ease; }
    .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 4px 12px rgba(13, 110, 253, 0.2) !important; }
    #my_camera img { animation: fadeIn 0.5s; }
    @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
    .bg-light { background-color: #f8f9fa !important; }
</style>
@endsection