@extends('layouts.principal')

@section('title', 'Paramètres Système')

@section('contenu')
<div class="container-fluid py-4 px-4">
    <div class="row mb-4">
        <div class="col-12 text-center text-lg-start">
            <h4 class="fw-bold text-dark mb-1">Configuration du Système</h4>
            <p class="text-muted small">Gérez l'identité de l'institution, les règles de sécurité et les flux visiteurs.</p>
        </div>
    </div>

    <div class="row">
        {{-- Navigation latérale --}}
        <div class="col-lg-3 mb-4">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden sticky-top" style="top: 20px;">
                <div class="list-group list-group-flush shadow-none" id="v-pills-tab" role="tablist">
                    @foreach($settingsGrouped as $group => $items)
                        @php
                            $groupIcon = match($group) {
                                'identity'      => 'bi-building-gear',
                                'security'      => 'bi-shield-lock',
                                'flux'          => 'bi-person-walking',
                                'badge'         => 'bi-qr-code-scan',
                                'apparence'     => 'bi-palette',
                                'communication' => 'bi-envelope-at',
                                'maintenance'   => 'bi-tools',
                                default         => 'bi-gear'
                            };

                            $groupLabel = match($group) {
                                'identity'  => 'Identité',
                                'security'  => 'Sécurité & Horaires',
                                'apparence' => 'Apparence',
                                'flux'      => 'Flux Visites',
                                'badge'     => 'Gestion Badges',
                                'maintenance' => 'Maintenance',
                                default     => ucwords(str_replace('_', ' ', $group))
                            };
                        @endphp
                        <button class="list-group-item list-group-item-action p-3 d-flex align-items-center border-0 nav-link-fcpb {{ $loop->first ? 'active' : '' }}" 
                                id="tab-{{ $group }}-btn" 
                                data-bs-toggle="pill" 
                                data-bs-target="#tab-{{ $group }}" 
                                type="button" role="tab">
                            <i class="bi {{ $groupIcon }} fs-5 me-3"></i>
                            <span class="fw-semibold">{{ $groupLabel }}</span>
                        </button>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Formulaire --}}
        <div class="col-lg-9">
            <form action="{{ route('admin.parametres.update') }}" method="POST" enctype="multipart/form-data" id="settingsForm">
                @csrf
                @method('PATCH')

                <div class="tab-content" id="v-pills-tabContent">
                    @foreach($settingsGrouped as $group => $groupSettings)
                        <div class="tab-pane fade {{ $loop->first ? 'show active' : '' }}" id="tab-{{ $group }}" role="tabpanel">
                            
                            <input type="hidden" name="group_submitted_{{ $group }}" value="1">

                            <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
                                <div class="d-flex align-items-center mb-4">
                                    @php
                                        $currentIcon = match($group) {
                                            'identity' => 'bi-building-gear', 'security' => 'bi-shield-lock',
                                            'flux' => 'bi-person-walking', 'badge' => 'bi-qr-code-scan',
                                            'apparence' => 'bi-palette', default => 'bi-gear'
                                        };
                                        $currentLabel = match($group) {
                                            'identity' => 'Identité', 'security' => 'Sécurité & Horaires',
                                            'apparence' => 'Apparence', 'flux' => 'Flux Visites', default => ucwords($group)
                                        };
                                    @endphp
                                    {{-- Utilisation du fond vert opacité FCPB --}}
                                    <div class="p-2 rounded-3 me-3" style="background-color: rgba(0, 135, 81, 0.1);">
                                        <i class="bi {{ $currentIcon }} fs-4" style="color: var(--primary-color);"></i>
                                    </div>
                                    <h5 class="fw-bold mb-0">Réglages {{ $currentLabel }}</h5>
                                </div>

                                <div class="row g-4">
                                    @foreach($groupSettings as $setting)
                                        <div class="col-md-{{ in_array($setting->type, ['image', 'textarea']) ? '12' : '6' }}">
                                            <label class="form-label fw-bold text-dark small mb-1">
                                                {{ $setting->label ?? ucwords(str_replace('_', ' ', $setting->key)) }}
                                            </label>
                                            
                                            @if(in_array($setting->type, ['boolean', 'bool']))
                                                <div class="form-check form-switch p-0 ms-4 mt-2">
                                                    <input class="form-check-input shadow-none custom-switch" type="checkbox" 
                                                           name="{{ $setting->key }}" value="1" 
                                                           {{ $setting->value == '1' ? 'checked' : '' }}>
                                                    <label class="form-check-label text-muted small ms-2">Activé</label>
                                                </div>

                                            @elseif($setting->type === 'image')
                                                <div class="d-flex align-items-center mt-2 p-3 border rounded-3 bg-light bg-opacity-50">
                                                    <img src="{{ $setting->value ? asset('storage/' . $setting->value) : asset('img/logo-fcpb.png') }}" 
                                                         class="rounded shadow-sm me-4 border bg-white" 
                                                         style="height: 60px; width: 60px; object-fit: contain;"
                                                         id="preview-{{ $setting->key }}">
                                                    <div class="flex-grow-1">
                                                        <input type="file" name="{{ $setting->key }}" class="form-control form-control-sm shadow-none custom-focus" 
                                                               onchange="previewImage(this, 'preview-{{ $setting->key }}')">
                                                        <div class="form-text small">JPG, PNG ou SVG (Max. 2Mo)</div>
                                                    </div>
                                                </div>

                                            @elseif($setting->type === 'color')
                                                <div class="input-group">
                                                    <input type="color" name="{{ $setting->key }}" 
                                                           class="form-control form-control-color shadow-none border-0" 
                                                           value="{{ $setting->value ?? '#008751' }}" style="width: 60px;">
                                                    <input type="text" class="form-control shadow-none bg-white custom-focus" readonly value="{{ $setting->value ?? '#008751' }}">
                                                </div>

                                            @elseif(in_array($setting->type, ['time', 'hour']))
                                                @php 
                                                    $formattedTime = !empty($setting->value) ? \Carbon\Carbon::parse($setting->value)->format('H:i') : '';
                                                @endphp
                                                <input type="time" name="{{ $setting->key }}" class="form-control shadow-none custom-focus" 
                                                       value="{{ $formattedTime }}">

                                            @elseif($setting->type === 'textarea')
                                                <textarea name="{{ $setting->key }}" class="form-control shadow-none custom-focus" rows="3">{{ $setting->value }}</textarea>

                                            @else
                                                <input type="text" name="{{ $setting->key }}" class="form-control shadow-none custom-focus" 
                                                       value="{{ $setting->value }}">
                                            @endif
                                            
                                            @if($setting->description)
                                                <div class="form-text small text-muted">{{ $setting->description }}</div>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- Barre d'action collante --}}
                <div class="card border-0 shadow-sm rounded-4 p-3 bg-white sticky-bottom mb-5">
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="text-muted small">
                            <i class="bi bi-info-circle me-1"></i> FCPB - Système de Gestion
                        </span>
                        <button type="submit" class="btn btn-fcpb-primary px-5 rounded-pill fw-bold shadow-sm border-0">
                            <i class="bi bi-save me-2"></i>Mettre à jour le système
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Couleurs Dynamiques basées sur le vert FCPB par défaut --}}
@php $pCol = $settings['primary_color'] ?? '#008751'; @endphp
<style>
    :root { 
        --primary-color: {{ $pCol }}; 
        --fcpb-green-dark: #006837;
    }

    /* Style des items de navigation */
    .nav-link-fcpb.active {
        background-color: var(--primary-color) !important;
        color: white !important;
    }

    .nav-link-fcpb:not(.active):hover {
        background-color: rgba(0, 135, 81, 0.05);
        color: var(--primary-color);
    }

    /* Bouton principal */
    .btn-fcpb-primary {
        background-color: var(--primary-color) !important;
        color: white !important;
        transition: all 0.3s ease;
    }

    .btn-fcpb-primary:hover {
        background-color: var(--fcpb-green-dark) !important;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 135, 81, 0.2) !important;
    }

    /* Focus des champs */
    .custom-focus:focus {
        border-color: var(--primary-color) !important;
        box-shadow: 0 0 0 0.25rem rgba(0, 135, 81, 0.1) !important;
    }

    /* Switch */
    .custom-switch:checked {
        background-color: var(--primary-color) !important;
        border-color: var(--primary-color) !important;
    }

    .form-control-color { height: 45px; cursor: pointer; border-radius: 8px 0 0 8px; padding: 5px; }
    .sticky-bottom { position: sticky; bottom: 20px; z-index: 1020; border: 1px solid rgba(0,0,0,0.1) !important; }
</style>

<script src="{{ asset('js/sweetalert2@11.js') }}"></script>
<script>
    function previewImage(input, previewId) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById(previewId).setAttribute('src', e.target.result);
            }
            reader.readAsDataURL(input.files[0]);
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        @if(session('success'))
            Swal.fire({
                toast: true, position: 'top-end', icon: 'success',
                title: "{{ session('success') }}",
                showConfirmButton: false, timer: 3000, timerProgressBar: true
            });
        @endif

        @if(session('error'))
            Swal.fire({
                icon: 'error', title: 'Erreur',
                text: "{{ session('error') }}",
                confirmButtonColor: '{{ $pCol }}'
            });
        @endif

        const colorInputs = document.querySelectorAll('input[type="color"]');
        colorInputs.forEach(input => {
            if(input.name === 'primary_color') {
                input.addEventListener('input', function() {
                    document.documentElement.style.setProperty('--primary-color', this.value);
                    if(this.nextElementSibling) this.nextElementSibling.value = this.value;
                });
            }
        });
    });
</script>
@endsection