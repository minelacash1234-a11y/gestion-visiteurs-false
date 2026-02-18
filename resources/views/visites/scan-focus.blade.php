@extends('layouts.principal')

@section('title', 'Mode Scan Caméra')

@section('contenu')
<div class="container-fluid py-4" style="background: #f4f7fa; min-height: 100vh;">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
                <div class="card-header bg-success py-4 text-center border-0">
                    <div class="display-4 text-white mb-2">
                        <i class="bi bi-camera-fill animate__animated animate__pulse animate__infinite"></i>
                    </div>
                    <h2 class="text-white fw-bold mb-0">MODE SCAN CAMÉRA</h2>
                    <p class="text-white-50 mb-0">Validation des sorties - FCPB Sécurité</p>
                </div>

                <div class="card-body p-5 text-center">
                    {{-- Rappel des horaires [cite: 2026-02-09] --}}
                    <div class="mb-3">
                        <span class="badge bg-soft-warning text-dark border p-2">
                            <i class="bi bi-clock me-1"></i> Fermeture : 12h30-13h30 & après 16h00 [cite: 2026-02-09]
                        </span>
                    </div>

                    {{-- ZONE DE SCAN --}}
                    <div id="camera-container" class="mb-4 mx-auto shadow-sm" style="max-width: 450px; border-radius: 20px; overflow: hidden; border: 5px solid #248a3d; background: #000; position: relative; min-height: 300px;">
                        {{-- Le scanner va s'injecter ici --}}
                        <div id="reader" style="width: 100%;"></div>
                        
                        {{-- Overlay de démarrage --}}
                        <div id="camera-placeholder" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.8); display: flex; flex-direction: column; align-items: center; justify-content: center; z-index: 10;">
                            <button type="button" id="btn-start-camera" class="btn btn-success btn-lg rounded-pill px-4 shadow">
                                <i class="bi bi-play-circle-fill me-2"></i> Activer la caméra
                            </button>
                            <p class="text-white-50 mt-3 small">L'accès à la caméra est requis</p>
                        </div>
                    </div>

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

                    <form id="scan-form" action="{{ route('visites.process_scan') }}" method="POST">
                        @csrf
                        <input type="hidden" id="scan-input" name="code_visite">
                    </form>

                    {{-- Historique --}}
                    <div class="mt-4">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="fw-bold text-dark mb-0">Derniers scans</h5>
                            <span class="badge bg-light text-success border">Aujourd'hui</span>
                        </div>
                        <div class="list-group list-group-flush rounded-4 border overflow-hidden shadow-sm">
                            @forelse($visites ?? [] as $index => $v)
                                <div class="list-group-item d-flex justify-content-between align-items-center py-3">
                                    <div class="d-flex align-items-center">
                                        <div class="bg-success-subtle text-success p-2 rounded-circle me-3" style="width: 35px; height: 35px; display: flex; align-items: center; justify-content: center;">
                                            <span class="small fw-bold">{{ $index + 1 }}</span> [cite: 2026-01-31]
                                        </div>
                                        <div class="text-start">
                                            <div class="fw-bold text-dark">{{ $v->visiteur->nom }}</div>
                                            <small class="text-muted">Code: {{ $v->code_visite }}</small>
                                        </div>
                                    </div>
                                    <span class="badge bg-dark">{{ $v->heure_sortie ? \Carbon\Carbon::parse($v->heure_sortie)->format('H:i') : '--:--' }}</span>
                                </div>
                            @empty
                                <div class="list-group-item text-muted py-4">Aucun scan enregistré aujourd'hui.</div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Utilisation d'une librairie plus moderne et stable --}}
<script src="https://unpkg.com/html5-qrcode"></script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const btnStart = document.getElementById('btn-start-camera');
        const placeholder = document.getElementById('camera-placeholder');
        const scanInput = document.getElementById('scan-input');
        const scanForm = document.getElementById('scan-form');

        // Initialisation du scanner
        const html5QrCode = new Html5Qrcode("reader");
        
        const qrCodeSuccessCallback = (decodedText, decodedResult) => {
            html5QrCode.stop(); // Arrête la caméra après détection
            scanInput.value = decodedText;
            document.getElementById('status-message').innerHTML = '<h4 class="text-primary fw-bold">Scan réussi !</h4>';
            scanForm.submit();
        };

        const config = { fps: 10, qrbox: { width: 250, height: 250 } };

        btnStart.addEventListener('click', function() {
            placeholder.style.display = 'none';
            
            // Tente de démarrer avec la caméra arrière par défaut
            html5QrCode.start(
                { facingMode: "environment" }, 
                config, 
                qrCodeSuccessCallback
            ).catch(err => {
                placeholder.style.display = 'flex';
                alert("Erreur caméra : " + err + ". Vérifiez que vous êtes bien en HTTPS.");
                console.error(err);
            });
        });
    });
</script>

<style>
    .bg-success { background-color: #248a3d !important; }
    .bg-success-subtle { background-color: #d1e7dd !important; }
    .bg-soft-warning { background-color: #fff3cd; color: #856404; }
    #reader { background: black; }
    #reader__scan_region video { object-fit: cover !important; }
</style>
@endsection