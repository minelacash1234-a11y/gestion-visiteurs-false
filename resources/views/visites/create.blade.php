@extends('layouts.principal')

@section('title', 'Enregistrer une Visite')

@push('styles')
{{-- Assets Select2 --}}
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" />
<style>
    .select2-container--bootstrap-5 .select2-selection {
        border: 1px solid #dee2e6 !important;
        background-color: #f8f9fa !important;
        min-height: 3.5rem !important;
        border-radius: 0.8rem !important;
        display: flex; 
        align-items: center;
    }
    .select2-container { z-index: 1060 !important; } /* S'assure que le menu est au-dessus de tout */
    .transition-all { transition: all 0.3s ease; }
    .transition-all:hover:not(:disabled) { transform: translateY(-2px); filter: brightness(1.1); }
</style>
@endpush

@section('contenu')
<div class="container-fluid py-4">
    {{-- ENTÊTE --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold text-dark">
            <i class="bi bi-person-plus-fill me-2 text-primary"></i>Enregistrer une Visite
        </h4>
        <a href="{{ route('visites.index') }}" class="btn btn-outline-secondary rounded-pill px-4 shadow-sm bg-white border-0">
            <i class="bi bi-arrow-left me-1"></i> Retour au journal
        </a>
    </div>

    {{-- ALERTES RESSOURCES MANQUANTES --}}
    @if($badgesDisponibles->isEmpty() || $sallesDisponibles->isEmpty())
        <div class="alert alert-warning border-0 shadow-sm rounded-4 mb-4">
            <i class="bi bi-exclamation-octagon-fill me-2"></i>
            <strong>Attention :</strong> 
            @if($badgesDisponibles->isEmpty()) Aucun badge disponible. @endif
            @if($sallesDisponibles->isEmpty()) Aucune salle libre. @endif
            L'enregistrement est temporairement bloqué.
        </div>
    @endif

    {{-- AFFICHAGE DES ERREURS LARAVEL --}}
    @if ($errors->any())
        <div class="alert alert-danger border-0 shadow-sm rounded-4 mb-4">
            <ul class="mb-0 small">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('visites.store') }}" method="POST" id="formVisite">
        @csrf

        {{-- 1. SÉLECTION DU VISITEUR --}}
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="fw-bold m-0 text-primary">
                        <span class="badge bg-primary rounded-circle me-2">1</span> 
                        Sélection du Visiteur
                    </h6>
                    <a href="{{ route('visiteurs.create') }}" class="btn btn-primary btn-sm rounded-pill px-3 shadow-sm">
                        <i class="bi bi-plus-lg me-1"></i> Nouveau visiteur
                    </a>
                </div>
                
                <div class="form-group" id="visiteur_container">
                    <label class="small fw-bold text-muted mb-2">Rechercher par nom, téléphone ou pièce d'identité</label>
                    <select name="visiteur_id" id="visiteur_select" class="form-select">
                        <option value=""></option>
                    </select>
                    <div id="visiteur-error" class="text-danger small mt-1 d-none">Veuillez sélectionner un visiteur.</div>
                </div>
            </div>
        </div>

        {{-- 2. DÉTAILS DE LA DESTINATION --}}
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-4">
                <h6 class="fw-bold mb-4 text-primary">
                    <span class="badge bg-primary rounded-circle me-2">2</span> 
                    Détails de la destination & Attribution
                </h6>
                
                <div class="row g-4">
                    <div class="col-md-6">
                        <label class="small fw-bold text-muted mb-1">Direction / Service visité</label>
                        <select name="service_visite" class="form-select border-0 bg-light py-2" required>
                            <option value="" disabled selected>-- Choisir un service --</option>
                            @foreach(['DIRECTION INFORMATIQUE (DSI)', 'COMPTABILITÉ & FINANCES', 'RESSOURCES HUMAINES', 'DIRECTION GÉNÉRALE', 'SERVICE TECHNIQUE', 'COMMUNICATION'] as $service)
                                <option value="{{ $service }}" {{ old('service_visite') == $service ? 'selected' : '' }}>{{ $service }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="small fw-bold text-muted mb-1">Agent visité</label>
                        <input type="text" name="agent_visite" value="{{ old('agent_visite') }}" class="form-control border-0 bg-light py-2" placeholder="Ex: MR OUEDRAOGO" required>
                    </div>

                    <div class="col-md-12">
                        <label class="small fw-bold text-muted mb-1">Motif de la visite</label>
                        <input type="text" name="motif" value="{{ old('motif') }}" class="form-control border-0 bg-light py-2" placeholder="Ex: RÉUNION DE TRAVAIL" required>
                    </div>

                    <div class="col-md-6">
                        <label class="small fw-bold text-muted mb-1">Lieu de la visite (Salle)</label>
                        <select name="salle_id" class="form-select border-0 bg-light py-2 fw-bold" required>
                            <option value="">-- Sélectionner une salle --</option>
                            @foreach($sallesDisponibles as $salle)
                                <option value="{{ $salle->id }}" {{ old('salle_id') == $salle->id ? 'selected' : '' }}>{{ $salle->nom }} (Étage {{ $salle->etage }})</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="small fw-bold text-muted mb-1">Badge à assigner</label>
                        <select name="numero_badge" class="form-select border-0 bg-light py-2 text-primary fw-bold" required>
                            <option value="">-- Sélectionner un badge --</option>
                            @foreach($badgesDisponibles as $badge)
                                <option value="{{ $badge->code }}" {{ old('numero_badge') == $badge->code ? 'selected' : '' }}>{{ $badge->code }} ({{ $badge->type }})</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="text-center mt-5">
                    <button type="submit" id="btnSubmit" class="btn btn-success btn-lg rounded-pill px-5 py-3 fw-bold shadow-sm transition-all" 
                        {{ ($badgesDisponibles->isEmpty() || $sallesDisponibles->isEmpty()) ? 'disabled' : '' }}>
                        <i class="bi bi-check2-circle me-2"></i>CONFIRMER L'ENREGISTREMENT
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
    $(document).ready(function() {
        // Template pour l'affichage dans la liste déroulante
        function formatVisiteurResult(v) {
            if (!v.id) return v.text;
            let photoUrl = v.photo ? v.photo : "{{ asset('images/default-avatar.png') }}";
            return $(`
                <div class="d-flex align-items-center py-1">
                    <img src="${photoUrl}" class="rounded-circle me-3" style="width:35px; height:35px; object-fit:cover; border: 1px solid #ddd;" />
                    <div>
                        <div class="fw-bold text-dark" style="font-size: 0.9rem;">${v.text}</div>
                        <div class="text-muted" style="font-size: 0.75rem;"><i class="bi bi-card-text me-1"></i>${v.piece || 'Pas de pièce'}</div>
                    </div>
                </div>
            `);
        }

        // Template pour l'affichage une fois sélectionné
        function formatVisiteurSelection(v) {
            return v.text || "Rechercher un visiteur...";
        }

        $('#visiteur_select').select2({
            theme: 'bootstrap-5',
            placeholder: 'Commencez à taper un nom ou un numéro...',
            allowClear: true,
            dropdownParent: $('#visiteur_container'), // Fixe le bug du clic sur certains layouts
            ajax: {
                url: "{{ route('visites.search') }}",
                dataType: 'json',
                delay: 300,
                data: function (params) { return { q: params.term }; },
                processResults: function (data) { return { results: data }; },
                cache: true
            },
            templateResult: formatVisiteurResult,
            templateSelection: formatVisiteurSelection
        });

        // Validation et effet de chargement au submit
        $('#formVisite').on('submit', function(e) {
            if (!$('#visiteur_select').val()) {
                e.preventDefault();
                $('#visiteur-error').removeClass('d-none');
                $('html, body').animate({ scrollTop: 0 }, 'fast');
                return false;
            }

            if (this.checkValidity()) {
                $('#btnSubmit').prop('disabled', true)
                             .html('<span class="spinner-border spinner-border-sm me-2"></span>Traitement en cours...');
            }
        });
    });
</script>
@endpush