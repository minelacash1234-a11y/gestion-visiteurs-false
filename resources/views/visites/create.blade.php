@extends('layouts.principal')
@section('title', 'Enregistrer une Visite')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/select2.min.css') }}" />
<link rel="stylesheet" href="{{ asset('css/select2-bootstrap-5-theme.min.css') }}" />
<style>
    :root { 
        /* Couleurs Officielles FCPB */
        --fcpb-primary: #008751; 
        --fcpb-primary-rgb: 0, 135, 81;
        --fcpb-light: #f1f4f9; 
        --fcpb-purple: #6f42c1; 
        --fcpb-success: #008751; 
    }
    
    /* Select2 Customization */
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
        box-shadow: 0 0 0 0.25rem rgba(var(--fcpb-primary-rgb), 0.15) !important;
    }

    .select2-container--bootstrap-5 .select2-results__option--highlighted[aria-selected] {
        background-color: var(--fcpb-primary) !important;
        color: #ffffff !important;
    }

    .select2-container { z-index: 1060 !important; }
    
    /* UI Components */
    .card-step { border-left: 4px solid var(--fcpb-primary); }
    
    .highlight-input {
        border: 2px solid var(--fcpb-success) !important;
        background-color: #e8f5e9 !important;
        transition: all 0.5s ease;
    }
    
    .dest-toggle .btn-check:checked + .btn {
        background-color: var(--fcpb-primary) !important;
        border-color: var(--fcpb-primary) !important;
        color: white !important;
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

    .motif-area {
        border-radius: 12px !important;
        border: 1px solid #dee2e6 !important;
        background-color: #f8f9fa !important;
        padding: 12px !important;
    }

    .animated.fadeIn {
        animation: fadeIn 0.3s ease-in-out;
    }
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }
</style>
@endpush

@section('contenu')
<div class="container-fluid py-4">
    {{-- ENTÊTE --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold text-dark mb-1">
                <i class="bi bi-person-plus-fill me-2" style="color: var(--fcpb-primary);"></i>Enregistrer une Visite
            </h4>
            <p class="text-muted small mb-0">Accueil FCPB — Identification & Orientation</p>
        </div>
        <a href="{{ route('visites.index') }}" class="btn btn-outline-secondary text-dark shadow-sm">
            <i class="fas fa-arrow-left me-1"></i> Retour au Journal
        </a>
    </div>

    {{-- GESTION DES HORAIRES --}}
    @php
        $settings = \App\Models\Setting::whereIn('key', ['start_hour', 'end_hour', 'pause_start', 'pause_end', 'block_weekend'])->pluck('value', 'key');
        $maintenant = now();
        $heureActuelle = $maintenant->format('H:i');
        
        $estWeekend = (($settings['block_weekend'] ?? '1') == '1' && $maintenant->isWeekend());
        $estPause = ($heureActuelle >= ($settings['pause_start'] ?? '12:30') && $heureActuelle < ($settings['pause_end'] ?? '13:30'));
        $estFerme = ($heureActuelle < ($settings['start_hour'] ?? '08:00') || $heureActuelle >= ($settings['end_hour'] ?? '16:00') || $estWeekend);
    @endphp

    @if($estPause || $estFerme)
        <div class="alert alert-warning border-0 shadow-sm rounded-4 mb-4 text-center animated fadeIn">
            <i class="bi bi-clock-fill me-2"></i>
            <strong>Accès restreint :</strong> 
            @if($estPause)
                Pause déjeuner en cours ({{ $settings['pause_start'] ?? '12:30' }} - {{ $settings['pause_end'] ?? '13:30' }}). Personne n'est au travail.
            @elseif($estWeekend)
                Bureau fermé le week-end (Samedi/Dimanche). Personne n'est au travail.
            @else
                L'accueil est fermé (Ouvert de {{ $settings['start_hour'] ?? '08:00' }} à {{ $settings['end_hour'] ?? '16:00' }}).
            @endif
        </div>
    @endif

    {{-- AFFICHAGE DES ERREURS DE SESSION --}}
    @if(session('error'))
        <div class="alert alert-danger border-0 shadow-sm rounded-4 mb-4 animated fadeIn">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>
            {{ session('error') }}
        </div>
    @endif

    {{-- AFFICHAGE DES ERREURS DE VALIDATION --}}
    @if ($errors->any())
        <div class="alert alert-warning border-0 shadow-sm rounded-4 mb-4 animated fadeIn">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('visites.store') }}" method="POST" id="formVisite" enctype="multipart/form-data">
        @csrf

        {{-- 1. IDENTIFICATION --}}
        <div class="card border-0 shadow-sm rounded-4 mb-4 card-step">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="fw-bold m-0 text-uppercase small" style="color: var(--fcpb-primary);">
                        <span class="badge rounded-circle me-2" style="background-color: var(--fcpb-primary);">1</span> Identification du Visiteur
                    </h6>
                    <a href="{{ route('visiteurs.create') }}" class="btn btn-outline-success btn-sm rounded-pill px-3">
                        <i class="bi bi-plus-circle me-1"></i> Nouveau profil
                    </a>
                </div>
                <select name="visiteur_id" id="visiteur_select" class="form-select" required>
                    <option value=""></option>
                </select>
                @error('visiteur_id') <span class="text-danger small">{{ $message }}</span> @enderror
            </div>
        </div>

        {{-- 2. DÉLÉGATION --}}
        <div class="card border-0 shadow-sm rounded-4 mb-4 card-step" style="border-left-color: var(--fcpb-purple);">
            <div class="card-body p-4">
                <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
                    <h6 class="fw-bold m-0 text-dark text-uppercase small">
                        <span class="badge rounded-circle me-2" style="background-color: var(--fcpb-purple);">2</span> Accompagnants / Délégation
                    </h6>
                    <div class="d-flex align-items-center gap-2">
                        <button type="button" id="btn-cleanup" class="btn btn-sm btn-outline-warning rounded-pill px-3 d-none">
                            <i class="bi bi-eraser-fill me-1"></i> Nettoyer vides
                        </button>
                        <div class="d-flex align-items-center bg-light p-1 rounded-pill border">
                            <input type="number" id="nb_multi" class="form-control form-control-sm border-0 bg-transparent text-center" value="1" min="1" max="10" style="width: 50px; font-weight: bold;">
                            <button type="button" id="btn-generate-multi" class="btn btn-sm rounded-pill px-3 text-white" style="background-color: var(--fcpb-primary);">
                                <i class="bi bi-plus-circle-fill me-1"></i> Ajouter
                            </button>
                        </div>
                    </div>
                </div>
                <div id="accompagnants-container"></div>
                <div id="empty-msg" class="text-center py-3 text-muted small border border-dashed rounded-3">
                    <i class="bi bi-people me-1"></i> Aucun accompagnant pour cette visite.
                </div>
            </div>
        </div>

        {{-- 3. DESTINATION & BADGE --}}
        <div class="card border-0 shadow-sm rounded-4 card-step">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h6 class="fw-bold m-0 text-uppercase small" style="color: var(--fcpb-primary);">
                        <span class="badge rounded-circle me-2" style="background-color: var(--fcpb-primary);">3</span> Destination & Attribution
                    </h6>
                    <div class="dest-toggle shadow-sm border">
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
                                    {{ $agent->name }} ({{ $agent->service->nom ?? 'Standard' }})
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
                                                data-chef="{{ $service->chef->name ?? 'Non défini' }}"
                                                data-salle="{{ $service->chef->salle_id ?? '' }}">
                                            {{ $service->nom }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="small fw-bold mb-1" style="color: var(--fcpb-primary);">Responsable</label>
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
                                        data-agents="{{ $salle->agents_count }}" 
                                        data-occupe="{{ $salle->places_occupees }}"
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
                        <div class="p-3 rounded-4 bg-opacity-10 border border-opacity-25" style="background-color: rgba(var(--fcpb-primary-rgb), 0.1); border-color: var(--fcpb-primary);">
                            <label class="small fw-bold mb-1" style="color: var(--fcpb-primary);">Badge assigné *</label>
                            <select name="badge_id" id="badge_select" class="form-select border-0 bg-white py-2 fw-bold" style="color: var(--fcpb-primary);" required>
                                <option value="">-- Sélectionner le numéro --</option>
                                @foreach($badgesDisponibles as $badge)
                                    <option value="{{ $badge->id }}">{{ $badge->code_badge }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="d-flex gap-2 h-100 align-items-end">
                            <a href="{{ route('visites.index') }}" class="btn btn-light border btn-lg flex-grow-1 rounded-pill py-3 fw-bold shadow-sm">
                                <i class="bi bi-x-circle me-2"></i>ANNULER
                            </a>
                            <button type="submit" id="btnSubmit" class="btn btn-lg flex-grow-1 rounded-pill py-3 fw-bold shadow-sm text-white" 
                                style="background-color: var(--fcpb-primary);"
                                {{ ($badgesDisponibles->isEmpty() || $estPause || $estFerme) ? 'disabled' : '' }}>
                                <i class="bi bi-shield-check me-2"></i>CONFIRMER
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

{{-- TEMPLATE JS --}}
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
                <input type="text" name="accompagnants[IDX][nom_complet]" class="form-control form-control-sm acc-name" placeholder="Nom et Prénom" required>
            </div>
            <div class="col-md-2">
                <label class="small fw-bold text-muted">Type Pièce</label>
                <select name="accompagnants[IDX][type_piece]" class="form-select form-select-sm">
                    <option value="CNIB">CNIB</option>
                    <option value="PASSEPORT">PASSEPORT</option>
                    <option value="CARTE_PRO">CARTE PRO</option>
                    <option value="AUTRES">AUTRES</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="small fw-bold text-muted">N° Pièce</label>
                <input type="text" name="accompagnants[IDX][numero_piece]" class="form-control form-control-sm" placeholder="Numéro">
            </div>
            <div class="col-md-4">
                <label class="small fw-bold text-muted">Photo Pièce *</label>
                <input type="file" name="accompagnants[IDX][photo_cnib]" class="form-control form-control-sm" accept="image/*" required>
            </div>
        </div>
    </div>
</template>
@endsection

@push('scripts')
<script src="{{ asset('js/jquery.min.js') }}"></script>
<script src="{{ asset('js/select2.min.js') }}"></script>
<script>
    $(document).ready(function() {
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
                    return { results: $.map(data, function (item) {
                        return { id: item.id, text: `${item.nom.toUpperCase()} ${item.prenom} | 📱 ${item.telephone}` }
                    })};
                }
            },
            minimumInputLength: 2
        });

        $('#btn-generate-multi').click(function() {
            let nb = parseInt($('#nb_multi').val());
            if(nb < 1 || nb > 10) return alert("Veuillez choisir entre 1 et 10");

            $('#empty-msg').addClass('d-none');
            $('#btn-cleanup').removeClass('d-none');
            let template = $('#template-accompagnant').html();
            
            for(let i = 0; i < nb; i++) {
                let currentIndex = $('.accompagnant-item').length;
                let html = template.replace(/IDX/g, currentIndex);
                let $node = $(html);
                $node.find('.member-index').text(currentIndex + 1);
                $('#accompagnants-container').append($node);
            }
            $('#nb_multi').val(1); 
        });

        $('#btn-cleanup').click(function() {
            $('.accompagnant-item').each(function() {
                if ($(this).find('.acc-name').val().trim() === "") $(this).remove();
            });
            renumberMembers();
            checkEmptyState();
        });

        $(document).on('click', '.remove-acc', function() {
            $(this).closest('.accompagnant-item').fadeOut(300, function() {
                $(this).remove();
                renumberMembers();
                checkEmptyState();
            });
        });

        function checkEmptyState() {
            if($('.accompagnant-item').length === 0) {
                $('#empty-msg').removeClass('d-none');
                $('#btn-cleanup').addClass('d-none');
            }
        }

        function renumberMembers() {
            $('.accompagnant-item').each(function(index) {
                $(this).find('.member-index').text(index + 1);
                $(this).find('input, select').each(function() {
                    let name = $(this).attr('name');
                    if(name) {
                        let newName = name.replace(/accompagnants\[\d+\]/, 'accompagnants[' + index + ']');
                        $(this).attr('name', newName);
                    }
                });
            });
        }

        $('input[name="type_destination"]').change(function() {
            if (this.value === 'agent') {
                $('#bloc_agent').removeClass('d-none');
                $('#bloc_service').addClass('d-none');
                $('#service_select').val(null).trigger('change');
            } else {
                $('#bloc_service').removeClass('d-none');
                $('#bloc_agent').addClass('d-none');
                $('#agent_select').val(null).trigger('change');
            }
        });

        $('#agent_select, #service_select').on('change', function() {
            let selected = $(this).find(':selected');
            if(this.id === 'service_select') $('#chef_service_display').val(selected.data('chef') || 'Non défini');
            
            let salleId = selected.data('salle');
            if (salleId) {
                $('#salle_select').val(salleId).trigger('change').addClass('highlight-input');
                setTimeout(() => $('#salle_select').removeClass('highlight-input'), 800);
            }
        });

       $('#salle_select').on('change', function() {
            let selected = $(this).find(':selected');
            if (!selected.val()) { $('#salle_status_msg').html(''); return; }
            
            let nbAgents = parseInt(selected.data('agents')) || 0;
            let nbOccupe = parseInt(selected.data('occupe')) || 0;
            let etage    = selected.data('etage');

            let dispo = nbAgents - nbOccupe;

            if (nbAgents > 0 && dispo <= 0) {
                $('#salle_status_msg').html(`<span class="text-danger">⚠️ Salle complète (${etage})</span>`);
                $('#btnSubmit').prop('disabled', true);
            } else {
                let texteLibre = nbAgents > 0 ? `${dispo} agent(s) libre(s)` : "Libre";
                $('#salle_status_msg').html(`<span class="text-success">✅ ${etage} (${texteLibre})</span>`);
                
                @if(!$estPause && !$estFerme) 
                    $('#btnSubmit').prop('disabled', false); 
                @endif
            }
        });
    });
</script>
@endpush