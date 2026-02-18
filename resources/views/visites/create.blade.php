@extends('layouts.principal')

@section('title', 'Enregistrer une Visite')

@push('styles')
{{-- Assets Select2 --}}
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" />
<style>
    :root { --fcpb-primary: #0d6efd; --fcpb-light: #f1f4f9; --fcpb-purple: #6f42c1; --fcpb-success: #198754; }
    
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
        line-height: normal !important;
        padding-left: 1rem !important;
        color: #495057;
    }
    .select2-container { z-index: 1060 !important; }
    .transition-all { transition: all 0.3s ease; }
    .transition-all:hover:not(:disabled) { transform: translateY(-2px); filter: brightness(1.1); }
    .bg-light-custom { background-color: var(--fcpb-light); }
    .card-step { border-left: 4px solid var(--fcpb-primary); }
    
    .highlight-input {
        border: 2px solid #198754 !important;
        background-color: #e8f5e9 !important;
        transition: all 0.5s ease;
    }
    
    .accompagnant-row { 
        background-color: #fcfaff;
        border: 1px solid #e9ecef;
        border-radius: 12px;
        padding: 15px;
        margin-bottom: 15px;
    }
    .bg-purple-light { background-color: rgba(111, 66, 193, 0.1); }

    .dest-toggle {
        background: #f8f9fa;
        padding: 5px;
        border-radius: 50px;
        display: inline-flex;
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
            <p class="text-muted small mb-0">Gestion des flux d'accueil — FCPB</p>
        </div>
        <a href="{{ route('visites.index') }}" class="btn btn-outline-secondary text-dark shadow-sm">
            <i class="fas fa-arrow-left me-1"></i> Retour au Journal
        </a>
    </div>

    {{-- ALERTES HORAIRES [cite: 2026-02-09] --}}
    @php
        $heureActuelle = now()->format('H:i');
        $estPause = ($heureActuelle >= '12:30' && $heureActuelle <= '13:30');
        $estFerme = ($heureActuelle >= '16:00' || $heureActuelle < '08:00' || now()->isWeekend());
    @endphp

    @if($estPause || $estFerme)
        <div class="alert alert-warning border-0 shadow-sm rounded-4 mb-4">
            <i class="bi bi-clock-fill me-2"></i>
            <strong>Attention :</strong> Les rendez-vous ne sont pas possibles actuellement. Personne n'est au travail entre 12h30-13h30, après 16h00 ou les weekends. [cite: 2026-02-09]
        </div>
    @endif

    @if($badgesDisponibles->isEmpty() || $sallesDisponibles->isEmpty())
        <div class="alert alert-danger border-0 shadow-sm rounded-4 mb-4">
            <div class="d-flex align-items-center">
                <i class="bi bi-exclamation-triangle-fill fs-4 me-3"></i>
                <div>
                    <h6 class="alert-heading fw-bold mb-1">Blocage opérationnel</h6>
                    @if($badgesDisponibles->isEmpty()) <span class="badge bg-white text-danger me-2">Badges épuisés</span> @endif
                    @if($sallesDisponibles->isEmpty()) <span class="badge bg-white text-danger">Salles complètes</span> @endif
                    <p class="small mb-0 mt-1">Libérez des ressources avant de continuer.</p>
                </div>
            </div>
        </div>
    @endif

    <form action="{{ route('visites.store') }}" method="POST" id="formVisite" enctype="multipart/form-data">
        @csrf

        {{-- 1. IDENTIFICATION --}}
        <div class="card border-0 shadow-sm rounded-4 mb-4 card-step">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="fw-bold m-0 text-primary text-uppercase small">
                        <span class="badge bg-primary rounded-circle me-2">1</span> Identification du Visiteur Principal
                    </h6>
                    <a href="{{ route('visiteurs.create') }}" class="btn btn-outline-primary btn-sm rounded-pill px-3">
                        <i class="bi bi-plus-circle me-1"></i> Nouveau profil
                    </a>
                </div>
                <div class="form-group">
                    <select name="visiteur_id" id="visiteur_select" class="form-select @error('visiteur_id') is-invalid @enderror" required>
                        <option value=""></option>
                    </select>
                </div>
            </div>
        </div>

        {{-- 2. DÉLÉGATION --}}
        <div class="card border-0 shadow-sm rounded-4 mb-4 card-step" style="border-left-color: var(--fcpb-purple);">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="fw-bold m-0 text-dark text-uppercase small">
                        <span class="badge rounded-circle me-2" style="background-color: var(--fcpb-purple);">2</span> Délégation (Facultatif)
                    </h6>
                    <button type="button" id="add-accompagnant" class="btn btn-sm btn-outline-purple rounded-pill" style="color: var(--fcpb-purple); border-color: var(--fcpb-purple);">
                        <i class="bi bi-person-plus me-1"></i> Accompagnant
                    </button>
                </div>
                <div id="accompagnants-container"></div>
            </div>
        </div>

        {{-- 3. DESTINATION & ATTRIBUTION --}}
        <div class="card border-0 shadow-sm rounded-4 card-step">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h6 class="fw-bold m-0 text-primary text-uppercase small">
                        <span class="badge bg-primary rounded-circle me-2">3</span> Destination & Attribution
                    </h6>
                    <div class="dest-toggle shadow-sm">
                        <input type="radio" class="btn-check" name="type_destination" id="type_agent" value="agent" checked autocomplete="off">
                        <label class="btn btn-sm btn-rounded rounded-pill px-3" for="type_agent">👤 Agent</label>

                        <input type="radio" class="btn-check" name="type_destination" id="type_service" value="service" autocomplete="off">
                        <label class="btn btn-sm btn-rounded rounded-pill px-3" for="type_service">🏛️ Service</label>
                    </div>
                </div>
                
                <div class="row g-4">
                    {{-- BLOC AGENT --}}
                    <div class="col-md-6" id="bloc_agent">
                        <label class="small fw-bold text-muted mb-1"><i class="bi bi-person-badge me-1"></i>Agent à rencontrer *</label>
                        <select name="agent_id" id="agent_select" class="form-select border-0 bg-light-custom py-2">
                            <option value="">-- Choisir un collaborateur --</option>
                            @foreach($agents as $agent)
                                <option value="{{ $agent->id }}" data-salle="{{ $agent->salle_id }}">
                                    {{ $agent->nom_complet }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- BLOC SERVICE --}}
                    <div class="col-md-6 d-none" id="bloc_service">
                        <div class="row g-2">
                            <div class="col-md-6">
                                <label class="small fw-bold text-muted mb-1"><i class="bi bi-building me-1"></i>Service *</label>
                                <select name="service_id" id="service_select" class="form-select border-0 bg-light-custom py-2">
                                    <option value="">-- Sélectionner --</option>
                                    @foreach($services as $service)
                                        <option value="{{ $service->id }}" 
                                               
                                                data-chef="{{ $service->chef_service_nom }}">
                                            {{ $service->nom }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="small fw-bold text-success mb-1"><i class="bi bi-person-workspace me-1"></i>Responsable</label>
                                <input type="text" id="chef_service_display" class="form-control border-0 bg-light fw-bold py-2" readonly placeholder="Non défini">
                            </div>
                        </div>
                    </div>

                    {{-- BUREAU / SALLE (SÉLECTION AUTOMATIQUE) --}}
                    <div class="col-md-6">
                        <label class="small fw-bold text-muted mb-1"><i class="bi bi-door-open me-1"></i>Bureau / Salle *</label>
                        <select name="salle_id" id="salle_select" class="form-select border-0 bg-light-custom py-2 fw-bold" required>
                            <option value="">-- Sélectionner un lieu --</option>
                            @foreach($sallesDisponibles as $salle)
                                @php $dispo = $salle->capacite - $salle->places_occupees; @endphp
                                <option value="{{ $salle->id }}" data-dispo="{{ $dispo }}" data-etage="{{ $salle->etage }}">
                                    {{ $salle->nom }} ({{ $salle->etage == 0 ? 'RDC' : $salle->etage.'e' }} | {{ $dispo }} pl.)
                                </option>
                            @endforeach
                        </select>
                        <div id="salle_status_msg" class="small mt-1 fw-bold"></div>
                    </div>

                    <div class="col-md-12">
                        <label class="small fw-bold text-muted mb-1"><i class="bi bi-chat-left-text me-1"></i>Motif de la visite *</label>
                        <textarea name="motif" rows="2" class="form-control border-0 bg-light-custom" required>{{ old('motif') }}</textarea>
                    </div>

                    <div class="col-md-6">
                        <div class="p-3 rounded-4 bg-primary bg-opacity-10 border border-primary border-opacity-25">
                            <label class="small fw-bold text-primary mb-1"><i class="bi bi-pci-card me-1"></i>Badge *</label>
                            <select name="numero_badge" id="badge_select" class="form-select border-0 bg-white py-2 text-primary fw-bold" required>
                                <option value="">-- Assigner --</option>
                                @foreach($badgesDisponibles as $badge)
                                    <option value="{{ $badge->code }}">{{ $badge->code }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="col-md-6 d-flex align-items-end">
                        <button type="submit" id="btnSubmit" class="btn btn-success btn-lg w-100 rounded-pill py-3 fw-bold shadow-sm transition-all" 
                            {{ ($badgesDisponibles->isEmpty() || $sallesDisponibles->isEmpty() || $estPause || $estFerme) ? 'disabled' : '' }}>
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
        let accompagnantCount = 0;

        // BASCULE AGENT / SERVICE
        $('input[name="type_destination"]').change(function() {
            if (this.value === 'service') {
                $('#bloc_service').removeClass('d-none');
                $('#bloc_agent').addClass('d-none');
                $('#agent_select').val('').trigger('change');
            } else {
                $('#bloc_agent').removeClass('d-none');
                $('#bloc_service').addClass('d-none');
                $('#service_select').val('').trigger('change');
                $('#chef_service_display').val('Non défini');
            }
        });

        // AUTO-REMPLISSAGE (SERVICE -> RESPONSABLE & BUREAU)
        $('#service_select').on('change', function() {
            let selected = $(this).find(':selected');
            let chef = selected.data('chef');
            let salleId = selected.data('salle');

            $('#chef_service_display').val(chef || 'Non défini');

            if (salleId) {
                $('#salle_select').val(salleId).trigger('change');
                forceHighlight();
            }
        });

        // AUTO-REMPLISSAGE (AGENT -> BUREAU)
        $('#agent_select').on('change', function() {
            let salleId = $(this).find(':selected').data('salle');
            if (salleId) {
                $('#salle_select').val(salleId).trigger('change');
                forceHighlight();
            }
        });

        function forceHighlight() {
            $('#salle_select').addClass('highlight-input');
            setTimeout(() => $('#salle_select').removeClass('highlight-input'), 1200);
        }

        // AJOUT ACCOMPAGNANT (Numérotation commence à 1 [cite: 2026-01-31])
        $('#add-accompagnant').click(function() {
            accompagnantCount++;
            let row = `
            <div class="accompagnant-row" id="acc-row-${accompagnantCount}">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="badge bg-purple-light text-dark">Membre n°${accompagnantCount}</span>
                    <button type="button" class="btn btn-sm text-danger remove-acc" data-id="${accompagnantCount}"><i class="bi bi-x-circle"></i></button>
                </div>
                <div class="row g-2">
                    <div class="col-md-4"><input type="text" name="accompagnants[${accompagnantCount}][nom_complet]" class="form-control form-control-sm" placeholder="Nom complet" required></div>
                    <div class="col-md-4"><input type="text" name="accompagnants[${accompagnantCount}][numero_piece]" class="form-control form-control-sm" placeholder="N° Pièce"></div>
                    <div class="col-md-4"><input type="file" name="accompagnants[${accompagnantCount}][photo_cnib]" class="form-control form-control-sm" accept="image/*" required></div>
                </div>
            </div>`;
            $('#accompagnants-container').append(row);
        });

        $(document).on('click', '.remove-acc', function() {
            $(`#acc-row-${$(this).data('id')}`).remove();
        });

        // SELECT2 VISITEUR
        $('#visiteur_select').select2({
            theme: 'bootstrap-5',
            placeholder: 'Rechercher un visiteur (Nom ou Téléphone)...',
            ajax: {
                url: "{{ route('visiteurs.search') }}",
                dataType: 'json',
                processResults: data => ({ results: $.map(data, item => ({ id: item.id, text: item.nom.toUpperCase() + ' ' + item.prenom + ' (' + item.telephone + ')' })) })
            }
        });

        // LOGIQUE CAPACITÉ BUREAU
        $('#salle_select').on('change', function() {
            let selected = $(this).find(':selected');
            if (!$(this).val()) return $('#salle_status_msg').text("");
            
            let dispo = parseInt(selected.data('dispo'));
            let etage = selected.data('etage') == 0 ? "RDC" : selected.data('etage') + "e Étage";

            if (dispo <= 0) {
                $('#salle_status_msg').text("⚠️ Bureau complet ("+etage+")").attr('class', 'text-danger small');
                $('#btnSubmit').prop('disabled', true);
            } else {
                $('#salle_status_msg').text("✅ Localisation : " + etage + " (" + dispo + " places libres)").attr('class', 'text-success small');
                @if(!$badgesDisponibles->isEmpty() && !$estPause && !$estFerme) $('#btnSubmit').prop('disabled', false); @endif
            }
        });
    });
</script>
@endpush