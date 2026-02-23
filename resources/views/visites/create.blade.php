@extends('layouts.principal')

@section('title', 'Enregistrer une Visite')

@push('styles')
{{-- Assets Select2 Locaux --}}
<link rel="stylesheet" href="{{ asset('css/select2.min.css') }}" />
<link rel="stylesheet" href="{{ asset('css/select2-bootstrap-5-theme.min.css') }}" />
<style>
    :root { 
        --fcpb-primary: #0d6efd; 
        --fcpb-light: #f1f4f9; 
        --fcpb-purple: #6f42c1; 
        --fcpb-success: #198754; 
    }
    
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
    .select2-container { z-index: 1060 !important; }
    .card-step { border-left: 4px solid var(--fcpb-primary); }
    
    .highlight-input {
        border: 2px solid var(--fcpb-success) !important;
        background-color: #e8f5e9 !important;
        transition: all 0.5s ease;
    }
    
    .accompagnant-item { 
        background-color: #ffffff;
        border: 1px solid #e0e0e0;
        border-radius: 12px;
        padding: 1.25rem;
        margin-bottom: 1rem;
        box-shadow: 0 2px 4px rgba(0,0,0,0.02);
    }
    .member-title {
        color: var(--fcpb-primary);
        font-weight: 700;
        text-transform: uppercase;
        font-size: 0.85rem;
        letter-spacing: 0.5px;
    }
    
    .dest-toggle {
        background: #f8f9fa;
        padding: 5px;
        border-radius: 50px;
        display: inline-flex;
    }
    .motif-area {
        border-radius: 12px !important;
        border: 1px solid #dee2e6 !important;
        background-color: #f8f9fa !important;
        padding: 12px !important;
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
            <p class="text-muted small mb-0">Accueil FCPB — Identification & Orientation</p>
        </div>
        <a href="{{ route('visites.index') }}" class="btn btn-outline-secondary text-dark shadow-sm">
            <i class="fas fa-arrow-left me-1"></i> Retour au Journal
        </a>
    </div>

    {{-- GESTION DES HORAIRES [2026-02-09] --}}
    @php
        $heureActuelle = now()->format('H:i');
        $estPause = ($heureActuelle >= '12:30' && $heureActuelle <= '13:30');
        $estFerme = ($heureActuelle >= '16:00' || $heureActuelle < '08:00' || now()->isWeekend());
    @endphp

    @if ($errors->any())
        <div class="alert alert-danger border-0 shadow-sm rounded-4 mb-3">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if($estPause || $estFerme)
        <div class="alert alert-warning border-0 shadow-sm rounded-4 mb-4">
            <i class="bi bi-clock-fill me-2"></i>
            <strong>Accès restreint :</strong> Pas d'enregistrement possible (Pause: 12h30-13h30, Fermeture: 16h00 ou Weekend).
        </div>
    @endif

    <form action="{{ route('visites.store') }}" method="POST" id="formVisite" enctype="multipart/form-data">
        @csrf

        {{-- 1. IDENTIFICATION --}}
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
                <select name="visiteur_id" id="visiteur_select" class="form-select" required>
                    <option value=""></option>
                </select>
            </div>
        </div>

        {{-- 2. DÉLÉGATION --}}
        <div class="card border-0 shadow-sm rounded-4 mb-4 card-step" style="border-left-color: var(--fcpb-purple);">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="fw-bold m-0 text-dark text-uppercase small">
                        <span class="badge rounded-circle me-2" style="background-color: var(--fcpb-purple);">2</span> Accompagnants / Délégation
                    </h6>
                    <button type="button" id="add-accompagnant" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                        <i class="bi bi-person-plus me-1"></i> Ajouter un membre
                    </button>
                </div>
                <div id="accompagnants-container"></div>
            </div>
        </div>

        {{-- 3. DESTINATION & BADGE --}}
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
                    <div class="col-md-6" id="bloc_agent">
                        <label class="small fw-bold text-muted mb-1">Agent à rencontrer *</label>
                        <select name="agent_id" id="agent_select" class="form-select select2-search">
                            <option value="">-- Rechercher un collaborateur --</option>
                            @foreach($agents as $agent)
                                <option value="{{ $agent->id }}" data-salle="{{ $agent->salle_id }}">
                                    {{ $agent->nom_complet }} ({{ $agent->service->nom ?? 'Direction' }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6 d-none" id="bloc_service">
                        <div class="row g-2">
                            <div class="col-md-6">
                                <label class="small fw-bold text-muted mb-1">Service *</label>
                                <select name="service_id" id="service_select" class="form-select select2-search">
                                    <option value="">-- Rechercher un service --</option>
                                    @foreach($services as $service)
                                        <option value="{{ $service->id }}" 
                                                data-chef="{{ $service->agent->nom_complet ?? 'Non défini' }}"
                                                data-salle="{{ $service->agent->salle_id ?? '' }}">
                                            {{ $service->nom }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="small fw-bold text-success mb-1">Responsable</label>
                                <input type="text" id="chef_service_display" class="form-control border-0 bg-light fw-bold py-2" readonly placeholder="Non défini">
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label class="small fw-bold text-muted mb-1">Bureau / Salle *</label>
                        <select name="salle_id" id="salle_select" class="form-select border-0 bg-light py-2 fw-bold" required>
                            <option value="">-- Préciser la salle --</option>
                            @foreach($sallesDisponibles as $salle)
                                <option value="{{ $salle->id }}" 
                                        data-dispo="{{ $salle->capacite - $salle->places_occupees }}" 
                                        data-etage="{{ ($salle->etage == 0) ? 'RDC' : $salle->etage.'e étage' }}">
                                    {{ ($salle->etage == 0) ? 'RDC' : $salle->etage.'e étage' }} | {{ $salle->nom }}
                                </option>
                            @endforeach
                        </select>
                        <div id="salle_status_msg" class="small mt-1 fw-bold"></div>
                    </div>

                    <div class="col-md-6">
                        <label class="small fw-bold text-muted mb-1">Motif de la visite *</label>
                        <textarea name="motif" rows="2" class="form-control motif-area" placeholder="Ex: Entretien professionnel..." required>{{ old('motif') }}</textarea>
                    </div>

                    <div class="col-md-6">
                        <div class="p-3 rounded-4 bg-primary bg-opacity-10 border border-primary border-opacity-25">
                            <label class="small fw-bold text-primary mb-1">Badge assigné *</label>
                            <select name="badge_id" id="badge_select" class="form-select border-0 bg-white py-2 text-primary fw-bold" required>
                                <option value="">-- Sélectionner le numéro --</option>
                                @foreach($badgesDisponibles as $badge)
                                    <option value="{{ $badge->id }}">{{ $badge->code_badge }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="col-md-6 d-flex align-items-end">
                        <button type="submit" id="btnSubmit" class="btn btn-success btn-lg w-100 rounded-pill py-3 fw-bold shadow-sm" 
                            {{ ($badgesDisponibles->isEmpty() || $estPause || $estFerme) ? 'disabled' : '' }}>
                            <i class="bi bi-shield-check me-2"></i>CONFIRMER L'ARRIVÉE
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

{{-- TEMPLATE CORRIGÉ : L'indexation est cruciale pour éviter le N/A --}}
<template id="template-accompagnant">
    <div class="accompagnant-item animated fadeIn">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <span class="member-title">
                <i class="bi bi-person-fill me-1"></i>Membre n°<span class="member-index"></span>
            </span>
            <button type="button" class="btn btn-sm btn-outline-danger border-0 remove-acc">
                <i class="bi bi-trash3-fill"></i> Supprimer
            </button>
        </div>
        <div class="row g-3">
            <div class="col-md-3">
                <label class="small fw-bold text-muted">Nom Complet *</label>
                <input type="text" name="accompagnants[{idx}][nom_complet]" class="form-control form-control-sm" placeholder="Nom et Prénom" required>
            </div>
            <div class="col-md-2">
                <label class="small fw-bold text-muted">Type Pièce</label>
                <select name="accompagnants[{idx}][type_piece]" class="form-select form-select-sm">
                    <option value="CNIB">CNIB</option>
                    <option value="PASSEPORT">PASSEPORT</option>
                    <option value="CARTE_PRO">CARTE PROFESSIONNELLE</option>
                    <option value="AUTRES">AUTRES</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="small fw-bold text-muted">N° Pièce</label>
                <input type="text" name="accompagnants[{idx}][numero_piece]" class="form-control form-control-sm" placeholder="Numéro de pièce">
            </div>
            <div class="col-md-4">
                <label class="small fw-bold text-muted">Scan/Photo Pièce *</label>
                <input type="file" name="accompagnants[{idx}][photo_cnib]" class="form-control form-control-sm" accept="image/*" required>
            </div>
        </div>
    </div>
</template>
@endsection

@push('scripts')
{{-- Scripts Locaux --}}
<script src="{{ asset('js/jquery.min.js') }}"></script>
<script src="{{ asset('js/select2.min.js') }}"></script>
<script>
    $(document).ready(function() {
        let accCount = 0;

        // --- 1. SELECT2 INITIALISATION ---
        $('.select2-search').select2({ theme: 'bootstrap-5', width: '100%' });

        $('#visiteur_select').select2({
            theme: 'bootstrap-5',
            placeholder: '🔍 Rechercher un visiteur...',
            allowClear: true,
            ajax: {
                url: "{{ route('visiteurs.search') }}",
                dataType: 'json',
                delay: 250,
                processResults: function (data) {
                    return {
                        results: $.map(data, function (item) {
                            return {
                                id: item.id,
                                text: `${item.nom.toUpperCase()} ${item.prenom} | 📱 ${item.telephone}`
                            }
                        })
                    };
                }
            },
            minimumInputLength: 2
        });

        // --- 2. GESTION ACCOMPAGNANTS (Correction numérotation et index) ---
        $('#add-accompagnant').click(function() {
            let template = $('#template-accompagnant').html();
            // On utilise le nombre total d'items actuels comme index technique {idx}
            let technicalIndex = $('.accompagnant-item').length; 
            
            let html = template.replace(/{idx}/g, technicalIndex);
            let $node = $(html);
            
            // Affichage visuel partant de 1
            $node.find('.member-index').text(technicalIndex + 1);
            
            $('#accompagnants-container').append($node);
        });

        $(document).on('click', '.remove-acc', function() {
            $(this).closest('.accompagnant-item').remove();
            renumberMembers();
        });

        function renumberMembers() {
            $('.accompagnant-item').each(function(index) {
                // Mise à jour de la numérotation visuelle (1, 2, 3...)
                $(this).find('.member-index').text(index + 1);
                
                // Mise à jour des index name pour PHP (0, 1, 2...)
                // On cible tous les inputs/selects pour s'assurer que les données se suivent
                $(this).find('input, select').each(function() {
                    let name = $(this).attr('name');
                    if(name) {
                        let newName = name.replace(/accompagnants\[\d+\]/, 'accompagnants[' + index + ']');
                        $(this).attr('name', newName);
                    }
                });
            });
        }

        // --- 3. BASCULEMENT AGENT / SERVICE ---
        $('input[name="type_destination"]').change(function() {
            const type = this.value;
            $('#bloc_agent, #bloc_service').addClass('d-none');
            $('#salle_select').val('').trigger('change');

            if (type === 'agent') {
                $('#bloc_agent').removeClass('d-none');
                $('#service_select').val(null).trigger('change');
            } else {
                $('#bloc_service').removeClass('d-none');
                $('#agent_select').val(null).trigger('change');
            }
        });

        // --- 4. AUTO-COMPLÉTION SALLE ---
        $('#agent_select, #service_select').on('change', function() {
            let selected = $(this).find(':selected');
            if(this.id === 'service_select') {
                $('#chef_service_display').val(selected.data('chef') || 'Non défini');
            }
            let salleId = selected.data('salle');
            if (salleId) {
                $('#salle_select').val(salleId).trigger('change').addClass('highlight-input');
                setTimeout(() => $('#salle_select').removeClass('highlight-input'), 800);
            }
        });

        // --- 5. VÉRIFICATION DISPONIBILITÉ SALLE ---
        $('#salle_select').on('change', function() {
            let selected = $(this).find(':selected');
            if (!selected.val()) return;

            let dispo = parseInt(selected.data('dispo'));
            let etage = selected.data('etage');

            if (dispo <= 0) {
                $('#salle_status_msg').html(`<span class="text-danger">⚠️ Salle complète (${etage})</span>`);
                $('#btnSubmit').prop('disabled', true);
            } else {
                $('#salle_status_msg').html(`<span class="text-success">✅ Localisation : ${etage} (${dispo} places libres)</span>`);
                @if(!$estPause && !$estFerme) 
                    $('#btnSubmit').prop('disabled', false);
                @endif
            }
        });
    });
</script>
@endpush