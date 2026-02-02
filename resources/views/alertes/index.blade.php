@extends('layouts.principal')

@section('title', 'Centre de Monitoring - Sécurité')

@push('styles')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
<style>
    .scrollbar-custom::-webkit-scrollbar { width: 6px; }
    .scrollbar-custom::-webkit-scrollbar-thumb { background: #d1d5db; border-radius: 10px; }
    .card-hover { transition: all 0.3s cubic-bezier(.25,.8,.25,1); }
    .card-hover:hover { transform: translateY(-4px); box-shadow: 0 10px 20px rgba(0,0,0,0.08) !important; }
    .font-monospace { font-family: 'Courier New', Courier, monospace; }
    .uppercase-label { text-transform: uppercase; letter-spacing: 0.5px; font-size: 0.65rem; font-weight: 800; }
    .bg-danger-subtle { background-color: #fee2e2 !important; }
</style>
@endpush

@section('contenu')
<div class="container-fluid py-4 px-4" style="background-color: #f8f9fa; min-height: 100vh;">
    
    {{-- 1. ALERTE SURCHARGE --}}
    @if(isset($stats['surcharge']) && $stats['surcharge']['active'])
    <div class="alert alert-danger border-0 shadow-lg rounded-4 d-flex align-items-center animate__animated animate__pulse animate__infinite mb-4">
        <div class="bg-white rounded-circle p-2 me-3">
            <i class="bi bi-people-fill fs-4 text-danger"></i>
        </div>
        <div class="flex-grow-1">
            <h6 class="fw-bold mb-0 text-danger">ALERTE CRITIQUE : Seuil de Surcharge Atteint ({{ $stats['surcharge']['count'] }} personnes)</h6>
            <small class="text-danger">La capacité maximale de sécurité est saturée. Veuillez restreindre les nouveaux accès.</small>
        </div>
    </div>
    @endif

    {{-- 2. BARRE D'OUTILS --}}
    <div class="card border-0 shadow-sm mb-4 rounded-4 overflow-hidden border-top border-4 border-{{ $stats['risque_global']['class'] ?? 'secondary' }}">
        <div class="card-body p-3 bg-white">
            <div class="row align-items-center">
                <div class="col-lg-4">
                    <div class="d-flex align-items-center gap-3">
                        <div class="bg-{{ $stats['risque_global']['class'] ?? 'secondary' }} p-3 rounded-3 text-white shadow">
                            <i class="bi bi-shield-lock-fill fs-3"></i>
                        </div>
                        <div>
                            <h4 class="fw-bold mb-0 text-dark">Centre de Monitoring</h4>
                            <div class="d-flex align-items-center gap-2">
                                <span class="spinner-grow spinner-grow-sm text-success"></span>
                                <small class="text-muted fw-bold">Système Actif : {{ now()->format('H:i') }}</small>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4 my-3 my-lg-0">
                    <div class="input-group shadow-sm rounded-pill border-0 bg-light p-1">
                        <span class="input-group-text bg-transparent border-0"><i class="bi bi-search text-primary"></i></span>
                        <input type="text" id="searchAlerte" class="form-control border-0 bg-transparent px-2" placeholder="Filtrer : Nom, Badge, Zone..." style="box-shadow: none;">
                    </div>
                </div>

                <div class="col-lg-4 text-lg-end text-center">
                    <div class="d-inline-flex gap-2 align-items-center">
                        <div class="px-3 py-2 bg-light rounded-pill border text-start">
                            <small class="text-muted d-block lh-1 mb-1 uppercase-label">ÉTAT GLOBAL</small>
                            <span class="fw-bold text-{{ $stats['risque_global']['class'] ?? 'secondary' }}">{{ $stats['risque_global']['label'] ?? 'ANALYSE...' }}</span>
                        </div>
                        <button onclick="toggleFullScreen()" class="btn btn-white border rounded-circle shadow-sm p-2" title="Plein écran"><i class="bi bi-arrows-fullscreen"></i></button>
                        <button onclick="location.reload()" class="btn btn-primary rounded-circle shadow-sm p-2" title="Actualiser"><i class="bi bi-arrow-clockwise"></i></button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- 3. GRILLE DE VIGILANCE --}}
    <div class="row g-4 mb-5">
        {{-- COLONNE 1 : RETARDS --}}
        <div class="col-xl-4">
            <div class="d-flex align-items-center justify-content-between mb-3 border-bottom pb-2 border-danger border-3">
                <h6 class="fw-bold text-danger mb-0 text-uppercase"><i class="bi bi-clock-history me-2"></i>Retards de Sortie</h6>
                <span class="badge bg-danger rounded-pill">{{ count($retards) }}</span>
            </div>
            <div class="alert-container scrollbar-custom" style="max-height: 60vh; overflow-y: auto;">
                @forelse($retards as $visite)
                    <div class="search-item mb-3">
                        @include('alertes.card', ['visite' => $visite, 'type' => 'danger', 'motif' => 'RETARD'])
                    </div>
                @empty
                    <div class="text-center py-5 bg-white rounded-4 border border-dashed text-muted">Aucun retard critique</div>
                @endforelse
            </div>
        </div>

        {{-- COLONNE 2 : BADGES --}}
        <div class="col-xl-4">
            <div class="d-flex align-items-center justify-content-between mb-3 border-bottom pb-2 border-warning border-3">
                <h6 class="fw-bold text-warning mb-0 text-uppercase"><i class="bi bi-tag-fill me-2"></i>Badges non rendus</h6>
                <span class="badge bg-warning text-dark rounded-pill">{{ count($badgesOublies) }}</span>
            </div>
            <div class="alert-container scrollbar-custom" style="max-height: 60vh; overflow-y: auto;">
                @forelse($badgesOublies as $visite)
                    <div class="search-item mb-3">
                        @include('alertes.card', ['visite' => $visite, 'type' => 'warning', 'motif' => 'BADGE'])
                    </div>
                @empty
                    <div class="text-center py-5 bg-white rounded-4 border border-dashed text-muted">Inventaire conforme</div>
                @endforelse
            </div>
        </div>

        {{-- COLONNE 3 : VIGILANCE ACTIVE --}}
        <div class="col-xl-4">
            <div class="d-flex align-items-center justify-content-between mb-3 border-bottom pb-2 border-primary border-3">
                <h6 class="fw-bold text-primary mb-0 text-uppercase"><i class="bi bi-shield-exclamation me-2"></i>Vigilance Active</h6>
                <span class="badge bg-primary rounded-pill">{{ (count($alertesBlacklist) + count($presencesLongues)) }}</span>
            </div>
            
            <div class="alert-container scrollbar-custom" style="max-height: 60vh; overflow-y: auto;">
                @foreach($alertesBlacklist as $v)
                    <div class="card border-0 bg-dark text-white shadow rounded-4 mb-3 animate__animated animate__shakeX search-item">
                        <div class="card-body p-3 border-start border-danger border-5 rounded-start">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="fw-bold text-danger mb-0 small uppercase-label">TENTATIVE BLOQUÉE</h6>
                                    <div class="fw-bold">{{ strtoupper($v->nom ?? 'Inconnu') }}</div>
                                </div>
                                <span class="badge bg-danger">BLACKLIST</span>
                            </div>
                        </div>
                    </div>
                @endforeach

                @foreach($presencesLongues as $visite)
                    <div class="search-item mb-3">
                        @include('alertes.card', ['visite' => $visite, 'type' => 'info', 'motif' => 'SÉJOUR LONG'])
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

{{-- MODAL D'ESCALADE --}}
<div class="modal fade" id="modalEscalade" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header bg-warning text-dark border-0">
                <h5 class="modal-title fw-bold">Protocole d'Escalade</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="formEscalade" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted uppercase-label">Responsable :</label>
                        <select name="destinataire" class="form-select border-0 bg-light p-3" required>
                            <option value="chef_poste">Chef de Poste</option>
                            <option value="direction">Direction de permanence</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted uppercase-label">Rapport d'incident :</label>
                        <textarea name="commentaire" class="form-control border-0 bg-light p-3" rows="3" required placeholder="Décrivez la situation..."></textarea>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-warning rounded-pill px-4 fw-bold">Lancer l'escalade</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Filtrage dynamique des cartes
    document.getElementById('searchAlerte').addEventListener('input', function() {
        const filter = this.value.toLowerCase();
        document.querySelectorAll('.search-item').forEach(item => {
            const text = item.innerText.toLowerCase();
            item.style.display = text.includes(filter) ? '' : 'none';
        });
    });

    // Correction de la fonction d'escalade
    function escaladerAlerte(id) {
        const form = document.getElementById('formEscalade');
        // Génère l'URL proprement en remplaçant le placeholder
        let url = "{{ route('alertes.escalader', ':id') }}";
        form.action = url.replace(':id', id);
        
        let modal = new bootstrap.Modal(document.getElementById('modalEscalade'));
        modal.show();
    }

    // Fonction Plein écran
    function toggleFullScreen() {
        if (!document.fullscreenElement) {
            document.documentElement.requestFullscreen().catch(err => {
                console.error(`Erreur plein écran: ${err.message}`);
            });
        } else {
            if (document.exitFullscreen) {
                document.exitFullscreen();
            }
        }
    }

    // Auto-actualisation intelligente (60s)
    setInterval(() => {
        const searchInput = document.getElementById('searchAlerte');
        const isTyping = document.activeElement === searchInput && searchInput.value !== '';
        const isModalOpen = document.querySelector('.modal.show') !== null;
        
        if(!isTyping && !isModalOpen) {
            window.location.reload();
        }
    }, 60000);
</script>
@endpush