@extends('layouts.principal')

@section('title', 'Enregistrer une Visite')

@push('styles')
{{-- Assets Select2 --}}
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" />
<style>
    :root { --fcpb-primary: #0d6efd; --fcpb-light: #f1f4f9; }
    
    .select2-container--bootstrap-5 .select2-selection {
        border: 1px solid #dee2e6 !important;
        background-color: #f8f9fa !important;
        min-height: 3.5rem !important;
        border-radius: 0.8rem !important;
        display: flex; 
        align-items: center;
        transition: border-color 0.2s ease-in-out;
    }
    .select2-container--bootstrap-5.select2-container--focus .select2-selection {
        border-color: var(--fcpb-primary) !important;
        box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.15) !important;
    }
    .select2-container--bootstrap-5 .select2-selection--single .select2-selection__rendered {
        line-height: normal !important; /* Corrigé pour éviter le décalage vertical */
        padding-left: 1rem !important;
        color: #495057;
    }
    .select2-container { z-index: 1060 !important; }
    .transition-all { transition: all 0.3s ease; }
    .transition-all:hover:not(:disabled) { transform: translateY(-2px); filter: brightness(1.1); }
    .bg-light-custom { background-color: var(--fcpb-light); }
    .card-step { border-left: 4px solid var(--fcpb-primary); }
    
    .highlight-input {
        border: 2px solid #0d6efd !important;
        background-color: #e7f1ff !important;
        transition: all 0.5s ease;
    }
</style>
@endpush

@section('contenu')
<div class="container-fluid py-4">
    {{-- ENTÊTE --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold text-dark mb-1">
                <i class="bi bi-person-plus-fill me-2 text-primary"></i>Enregistrer une Visite
            </h4>
            <p class="text-muted small mb-0">Interface de gestion des flux d'accueil FCPB</p>
        </div>
        <a href="{{ route('visites.index') }}" class="btn btn-outline-secondary rounded-pill px-4 shadow-sm bg-white border">
            <i class="bi bi-arrow-left me-1"></i> Retour au Journal
        </a>
    </div>

    {{-- ALERTES RESSOURCES --}}
    @if($badgesDisponibles->isEmpty() || $sallesDisponibles->isEmpty())
        <div class="alert alert-danger border-0 shadow-sm rounded-4 mb-4">
            <div class="d-flex align-items-center">
                <i class="bi bi-exclamation-triangle-fill fs-4 me-3"></i>
                <div>
                    <h6 class="alert-heading fw-bold mb-1">Blocage opérationnel</h6>
                    @if($badgesDisponibles->isEmpty()) <span class="badge bg-white text-danger me-2">Stock Badges : Épuisé</span> @endif
                    @if($sallesDisponibles->isEmpty()) <span class="badge bg-white text-danger">Stock Salles : Épuisé</span> @endif
                    <p class="small mb-0 mt-1">Veuillez libérer des ressources ou régulariser les sorties avant de continuer.</p>
                </div>
            </div>
        </div>
    @endif

    <form action="{{ route('visites.store') }}" method="POST" id="formVisite">
        @csrf

        {{-- 1. SÉLECTION DU VISITEUR --}}
        <div class="card border-0 shadow-sm rounded-4 mb-4 card-step">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="fw-bold m-0 text-primary text-uppercase small">
                        <span class="badge bg-primary rounded-circle me-2">1</span> Identification du Visiteur
                    </h6>
                    <a href="{{ route('visiteurs.create') }}" class="btn btn-outline-primary btn-sm rounded-pill px-3">
                        <i class="bi bi-plus-circle me-1"></i> Nouveau profil
                    </a>
                </div>
                
                <div class="form-group">
                    <select name="visiteur_id" id="visiteur_select" class="form-select @error('visiteur_id') is-invalid @enderror" required>
                        <option value=""></option>
                    </select>
                    @error('visiteur_id') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                </div>
            </div>
        </div>

        {{-- 2. DÉTAILS DE LA DESTINATION --}}
        <div class="card border-0 shadow-sm rounded-4 card-step">
            <div class="card-body p-4">
                <h6 class="fw-bold mb-4 text-primary text-uppercase small">
                    <span class="badge bg-primary rounded-circle me-2">2</span> Destination & Attribution
                </h6>
                
                <div class="row g-4">
                    {{-- Agent --}}
                    <div class="col-md-6">
                        <label class="small fw-bold text-muted mb-1"><i class="bi bi-person-badge me-1"></i>Agent à rencontrer *</label>
                        <select name="agent_id" id="agent_select" class="form-select border-0 bg-light-custom py-2" required>
                            <option value="">-- Choisir un collaborateur --</option>
                            @foreach($agents as $agent)
                                <option value="{{ $agent->id }}" {{ old('agent_id') == $agent->id ? 'selected' : '' }}>
                                    {{ $agent->nom_complet }} — {{ $agent->fonction }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Salle --}}
                    <div class="col-md-6">
                        <label class="small fw-bold text-muted mb-1"><i class="bi bi-door-open me-1"></i>Bureau / Salle *</label>
                        <select name="salle_id" id="salle_select" class="form-select border-0 bg-light-custom py-2 fw-bold" required>
                            <option value="">-- Sélectionner un lieu --</option>
                            @foreach($sallesDisponibles as $salle)
                                @php $dispo = $salle->capacite - $salle->places_occupees; @endphp
                                <option value="{{ $salle->id }}" 
                                        data-dispo="{{ $dispo }}" 
                                        data-etage="{{ $salle->etage }}"
                                        {{ old('salle_id') == $salle->id ? 'selected' : '' }}>
                                    {{ $salle->nom }} (Étage: {{ $salle->etage }} | {{ $dispo }} places)
                                </option>
                            @endforeach
                        </select>
                        <div id="salle_status_msg" class="small mt-1 fw-bold"></div>
                    </div>

                    {{-- Motif --}}
                    <div class="col-md-12">
                        <label class="small fw-bold text-muted mb-1"><i class="bi bi-chat-left-text me-1"></i>Motif de la visite *</label>
                        <textarea name="motif" rows="2" class="form-control border-0 bg-light-custom" placeholder="Décrivez l'objet de la visite..." required>{{ old('motif') }}</textarea>
                    </div>

                    {{-- Badge --}}
                    <div class="col-md-6">
                        <div class="p-3 rounded-4 bg-primary bg-opacity-10 border border-primary border-opacity-25">
                            <label class="small fw-bold text-primary mb-1"><i class="bi bi-pci-card me-1"></i>Badge Physique *</label>
                            <select name="numero_badge" id="badge_select" class="form-select border-0 bg-white py-2 text-primary fw-bold" required>
                                <option value="">-- Assigner un badge --</option>
                                @foreach($badgesDisponibles as $badge)
                                    <option value="{{ $badge->code }}" {{ old('numero_badge') == $badge->code ? 'selected' : '' }}>
                                        {{ $badge->code }} [{{ strtoupper($badge->type) }}]
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    {{-- Bouton Submit --}}
                    <div class="col-md-6 d-flex align-items-end">
                        <button type="submit" id="btnSubmit" class="btn btn-success btn-lg w-100 rounded-pill py-3 fw-bold shadow-sm transition-all" 
                            {{ ($badgesDisponibles->isEmpty() || $sallesDisponibles->isEmpty()) ? 'disabled' : '' }}>
                            <i class="bi bi-shield-check me-2"></i>CONFIRMER L'ARRIVÉE
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
    $(document).ready(function() {
        // Configuration CSRF pour les requêtes AJAX
        $.ajaxSetup({
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
        });

        // 1. SELECT2 VISITEUR (Recherche dynamique)
        $('#visiteur_select').select2({
            theme: 'bootstrap-5',
            placeholder: '🔍 Rechercher un visiteur (Nom ou Téléphone)...',
            allowClear: true,
            ajax: {
                url: "{{ route('visiteurs.search') }}", 
                dataType: 'json',
                delay: 350,
                data: function (params) { return { q: params.term }; },
                processResults: function (data) {
                    return {
                        results: $.map(data, function (item) {
                            return {
                                id: item.id,
                                text: item.nom.toUpperCase() + ' ' + (item.prenom || '') + (item.telephone ? ' (' + item.telephone + ')' : '')
                            }
                        })
                    };
                },
                cache: true
            },
            minimumInputLength: 2,
            language: {
                inputTooShort: function() { return "Entrez au moins 2 caractères..."; },
                noResults: function() { return "Aucun visiteur trouvé"; },
                searching: function() { return "Recherche en cours..."; }
            }
        });

        // 2. SELECT2 AGENT
        $('#agent_select').select2({ 
            theme: 'bootstrap-5',
            placeholder: "-- Sélectionner un collaborateur --"
        });

        // 3. AUTOMATISATION : Bureau de l'agent
        $('#agent_select').on('change', function() {
            let agentId = $(this).val();
            let salleSelect = $('#salle_select');
            
            if (agentId) {
                // Correction de l'URL pour correspondre à vos routes Laravel
                $.get(`/administration/agents/details/${agentId}`, function(data) {
                    if (data && data.salle_id) {
                        salleSelect.val(data.salle_id).trigger('change');
                        salleSelect.addClass('highlight-input');
                        setTimeout(() => { salleSelect.removeClass('highlight-input'); }, 1500);
                        $('#salle_status_msg').html(`<i class="bi bi-info-circle me-1"></i> Bureau affecté automatiquement.`).attr('class', 'small text-primary mt-1 d-block');
                    }
                }).fail(function() {
                    console.log("Détails de l'agent non trouvés ou route manquante.");
                });
            }
        });

        // 4. GESTION DYNAMIQUE DES CAPACITÉS
        $('#salle_select').on('change', function() {
            let selected = $(this).find(':selected');
            if (!$(this).val()) {
                $('#salle_status_msg').text("");
                return;
            }

            let dispo = parseInt(selected.data('dispo'));
            let etage = selected.data('etage');
            let msg = $('#salle_status_msg');
            let btn = $('#btnSubmit');

            if (dispo <= 0) {
                msg.text("⚠️ Cette salle est actuellement complète !").attr('class', 'fw-bold mt-1 d-block text-danger');
                btn.prop('disabled', true).addClass('btn-secondary').removeClass('btn-success');
            } else {
                let etageText = (etage == 0) ? "RDC" : etage + (etage == 1 ? "er" : "ème") + " étage";
                msg.html(`<i class="bi bi-check-circle me-1"></i> ${dispo} places libres (${etageText})`).attr('class', 'fw-bold mt-1 d-block text-success');
                // On ne réactive le bouton que si les badges sont aussi dispos
                @if(!$badgesDisponibles->isEmpty())
                    btn.prop('disabled', false).addClass('btn-success').removeClass('btn-secondary');
                @endif
            }
        });

        // 5. SÉCURITÉ AU SUBMIT (Empêcher les doubles clics et vérifier les champs)
        $('#formVisite').on('submit', function(e) {
            let visiteur = $('#visiteur_select').val();
            let agent = $('#agent_select').val();
            let badge = $('#badge_select').val();

            if (!visiteur || !agent || !badge) {
                e.preventDefault();
                alert('Attention : Vous devez sélectionner un Visiteur, un Agent et un Badge.');
                return false;
            }

            // Désactivation du bouton pour éviter les doublons en base de données
            $('#btnSubmit').prop('disabled', true)
                         .html('<span class="spinner-border spinner-border-sm me-2"></span>Enregistrement...');
        });
    });
</script>
@endpush