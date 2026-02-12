@extends('layouts.principal')

@section('contenu')
<div class="container-fluid py-4" style="background: #f4f7fa; min-height: 100vh;">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            {{-- CARTE PRINCIPALE DE SCAN --}}
            <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
                <div class="card-header bg-success py-4 text-center border-0">
                    <div class="display-4 text-white mb-2">
                        <i class="bi bi-camera-fill animate__animated animate__pulse animate__infinite"></i>
                    </div>
                    <h2 class="text-white fw-bold mb-0">MODE SCAN CAMÉRA</h2>
                    <p class="text-white-50 mb-0">Validation des sorties - FCPB Sécurité</p>
                </div>

                <div class="card-body p-5 text-center">
                    {{-- 1. ZONE DE LA CAMÉRA --}}
                    <div id="camera-container" class="mb-4 mx-auto shadow-sm" style="max-width: 450px; border-radius: 20px; overflow: hidden; border: 5px solid #248a3d; background: #000; position: relative; min-height: 300px;">
                        <video id="preview" style="width: 100%; height: auto; display: block;"></video>
                        
                        {{-- Overlay de démarrage --}}
                        <div id="camera-placeholder" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.8); display: flex; flex-direction: column; align-items: center; justify-content: center; z-index: 10;">
                            <button type="button" id="btn-start-camera" class="btn btn-success btn-lg rounded-pill px-4 shadow animate__animated animate__pulse animate__infinite">
                                <i class="bi bi-play-circle-fill me-2"></i> Activer la caméra
                            </button>
                            <p class="text-white-50 mt-3 small">L'accès à la caméra est requis pour scanner</p>
                        </div>

                        {{-- Overlay de visée --}}
                        <div id="reticule" style="display:none; position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); width: 220px; height: 220px; border: 2px solid rgba(255,255,255,0.6); border-radius: 20px; pointer-events: none; box-shadow: 0 0 0 1000px rgba(0,0,0,0.3);"></div>
                    </div>

                    {{-- Zone d'alerte visuelle --}}
                    <div id="visual-feedback" class="mb-4">
                        @if(session('success'))
                            <div class="alert alert-success border-0 rounded-4 py-3 animate__animated animate__bounceIn">
                                <h4 class="alert-heading fw-bold mb-1"><i class="bi bi-check-all me-2"></i>SORTIE VALIDÉE</h4>
                                <p class="mb-0 fs-5 text-dark fw-bold">{{ session('success') }}</p>
                            </div>
                        @elseif(session('error'))
                            <div class="alert alert-danger border-0 rounded-4 py-3 animate__animated animate__shakeX">
                                <h4 class="alert-heading fw-bold mb-1"><i class="bi bi-exclamation-triangle-fill me-2"></i>ERREUR</h4>
                                <p class="mb-0 fs-5 text-dark fw-bold">{{ session('error') }}</p>
                            </div>
                        @else
                            <div class="py-2" id="status-message">
                                <h4 class="text-muted fw-light">Prêt pour le scan...</h4>
                            </div>
                        @endif
                    </div>

                    {{-- Formulaire invisible --}}
                    <form id="scan-form" action="{{ route('visites.scan-process') }}" method="POST">
                        @csrf
                        <input type="hidden" id="scan-input" name="code_visite">
                    </form>

                    {{-- Historique Rapide --}}
                    <div class="mt-4">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="fw-bold text-dark mb-0">Derniers scans</h5>
                            <span class="badge bg-light text-success border">Aujourd'hui</span>
                        </div>
                        <div class="list-group list-group-flush rounded-4 border overflow-hidden shadow-sm">
                            @forelse($dernieresVisites ?? [] as $v)
                                <div class="list-group-item d-flex justify-content-between align-items-center py-3">
                                    <div class="d-flex align-items-center">
                                        <div class="bg-success-subtle text-success p-2 rounded-circle me-3">
                                            <i class="bi bi-person-check-fill"></i>
                                        </div>
                                        <div class="text-start">
                                            <div class="fw-bold text-dark">{{ $v->visiteur->nom }} {{ $v->visiteur->prenom }}</div>
                                            <small class="text-muted">Badge: {{ $v->numero_badge }}</small>
                                        </div>
                                    </div>
                                    <div class="text-end">
                                        <span class="badge bg-dark rounded-pill">{{ \Carbon\Carbon::parse($v->heure_sortie)->format('H:i') }}</span>
                                    </div>
                                </div>
                            @empty
                                <div class="list-group-item text-muted py-4">Aucun scan enregistré.</div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="text-center mt-4">
                <a href="{{ route('visites.index') }}" class="text-decoration-none text-secondary">
                    <i class="bi bi-arrow-left"></i> Quitter le mode scan
                </a>
            </div>
        </div>
    </div>
</div>

<audio id="sound-success" src="https://assets.mixkit.co/active_storage/sfx/2568/2568-preview.mp3" preload="auto"></audio>
<audio id="sound-error" src="https://assets.mixkit.co/active_storage/sfx/2573/2573-preview.mp3" preload="auto"></audio>

<script src="https://rawgit.com/schmich/instascan-builds/master/instascan.min.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const successSound = document.getElementById('sound-success');
        const errorSound = document.getElementById('sound-error');
        const btnStart = document.getElementById('btn-start-camera');
        const placeholder = document.getElementById('camera-placeholder');
        const reticule = document.getElementById('reticule');
        const scanInput = document.getElementById('scan-input');
        const scanForm = document.getElementById('scan-form');

        let scanner = new Instascan.Scanner({ 
            video: document.getElementById('preview'),
            mirror: false 
        });

        scanner.addListener('scan', function (content) {
            successSound.play().catch(e => console.log("Audio bloqué"));
            scanInput.value = content;
            scanForm.submit();
        });

        function launchCamera() {
            Instascan.Camera.getCameras().then(function (cameras) {
                if (cameras.length > 0) {
                    placeholder.style.display = 'none';
                    reticule.style.display = 'block';
                    
                    // Priorité à la caméra arrière (index 1) sur mobile
                    let selectedCam = cameras.length > 1 ? cameras[1] : cameras[0];
                    scanner.start(selectedCam);
                } else {
                    alert('Erreur : Aucune caméra détectée.');
                }
            }).catch(function (e) {
                console.error(e);
                alert('Erreur : Accès caméra refusé. Vérifiez vos permissions ou utilisez HTTPS.');
            });
        }

        btnStart.addEventListener('click', launchCamera);

        @if(session('success'))
            successSound.play().catch(e => {});
        @endif
        @if(session('error'))
            errorSound.play().catch(e => {});
        @endif

        setTimeout(() => {
            const statusMsg = document.getElementById('status-message');
            if (statusMsg) statusMsg.innerHTML = '<h4 class="text-muted fw-light">Prêt pour le prochain scan...</h4>';
        }, 5000);
    });
</script>

<style>
    .bg-success { background-color: #248a3d !important; }
    .bg-success-subtle { background-color: #d1e7dd !important; }
    #preview { width: 100%; height: 100%; object-fit: cover; }
    #btn-start-camera { transition: transform 0.2s; }
    #btn-start-camera:hover { transform: scale(1.1); }
</style>
@endsection