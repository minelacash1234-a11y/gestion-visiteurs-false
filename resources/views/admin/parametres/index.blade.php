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
                                default         => 'bi-gear'
                            };

                            $groupLabel = match($group) {
                                'identity'  => 'Identité',
                                'security'  => 'Sécurité & Horaires',
                                'apparence' => 'Apparence',
                                'flux'      => 'Flux Visites',
                                'badge'     => 'Gestion Badges',
                                default     => ucwords(str_replace('_', ' ', $group))
                            };
                        @endphp
                        <button class="list-group-item list-group-item-action p-3 d-flex align-items-center border-0 {{ $loop->first ? 'active' : '' }}" 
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
                    @foreach($settingsGrouped as $group => $settings)
                        <div class="tab-pane fade {{ $loop->first ? 'show active' : '' }}" id="tab-{{ $group }}" role="tabpanel">
                            
                            <input type="hidden" name="group_submitted_{{ $group }}" value="1">

                            <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
                                <div class="d-flex align-items-center mb-4">
                                    <div class="bg-primary bg-opacity-10 p-2 rounded-3 me-3">
                                        <i class="bi {{ $groupIcon }} text-primary fs-4"></i>
                                    </div>
                                    <h5 class="fw-bold mb-0">Réglages {{ $groupLabel }}</h5>
                                </div>

                                <div class="row g-4">
                                    @foreach($settings as $setting)
                                        <div class="col-md-{{ in_array($setting->type, ['image', 'textarea']) ? '12' : '6' }}">
                                            <label class="form-label fw-bold text-dark small mb-1">
                                                {{ $setting->label ?? ucwords(str_replace('_', ' ', $setting->key)) }}
                                            </label>
                                            
                                            @if(in_array($setting->type, ['boolean', 'bool']))
                                                <div class="form-check form-switch p-0 ms-4 mt-2">
                                                    <input type="hidden" name="{{ $setting->key }}" value="0">
                                                    <input class="form-check-input shadow-none" type="checkbox" 
                                                           name="{{ $setting->key }}" value="1" 
                                                           {{ \App\Models\Setting::get($setting->key) == '1' ? 'checked' : '' }}>
                                                    <label class="form-check-label text-muted small ms-2">Activer cette option</label>
                                                </div>

                                            @elseif($setting->type === 'image')
                                                <div class="d-flex align-items-center mt-2 p-3 border rounded-3 bg-light bg-opacity-50">
                                                    @php $currentImg = \App\Models\Setting::get($setting->key); @endphp
                                                    <img src="{{ $currentImg ? asset('storage/' . $currentImg) : asset('img/logo-fcpb.png') }}" 
                                                         class="rounded shadow-sm me-4 border bg-white" 
                                                         style="height: 60px; width: 60px; object-fit: contain;"
                                                         id="preview-{{ $setting->key }}">
                                                    <div class="flex-grow-1">
                                                        <input type="file" name="{{ $setting->key }}" class="form-control form-control-sm shadow-none" 
                                                               onchange="previewImage(this, 'preview-{{ $setting->key }}')">
                                                    </div>
                                                </div>

                                            @elseif($setting->type === 'color' || str_contains($setting->key, 'color'))
                                                <input type="color" name="{{ $setting->key }}" 
                                                       class="form-control form-control-color shadow-none border-0" 
                                                       value="{{ \App\Models\Setting::get($setting->key, '#2d8a42') }}">

                                            @elseif($setting->type === 'time' || str_contains($setting->key, 'hour') || str_contains($setting->key, 'pause'))
                                                @php 
                                                    $rawTime = \App\Models\Setting::get($setting->key);
                                                    $formattedTime = !empty($rawTime) ? \Carbon\Carbon::parse($rawTime)->format('H:i') : '';
                                                @endphp
                                                <input type="time" name="{{ $setting->key }}" class="form-control shadow-none" 
                                                       value="{{ $formattedTime }}">

                                            @else
                                                <input type="text" name="{{ $setting->key }}" class="form-control shadow-none" 
                                                       value="{{ \App\Models\Setting::get($setting->key) }}">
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

                <div class="card border-0 shadow-sm rounded-4 p-3 bg-white sticky-bottom mb-5">
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="text-muted small">FCPB - Gestionnaire de Paramètres v1.0</span>
                        <button type="submit" class="btn btn-primary px-5 rounded-pill fw-bold shadow-sm">
                            <i class="bi bi-save me-2"></i>Mettre à jour le système
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

@php $pCol = \App\Models\Setting::get('primary_color', '#2d8a42'); @endphp
<style>
    :root { --primary-color: {{ $pCol }}; }
    .list-group-item.active { background-color: var(--primary-color) !important; border-color: var(--primary-color) !important; }
    .btn-primary { background-color: var(--primary-color) !important; border-color: var(--primary-color) !important; }
    .text-primary { color: var(--primary-color) !important; }
    .bg-primary { background-color: var(--primary-color) !important; }
    .form-control-color { width: 100%; height: 45px; cursor: pointer; border-radius: 8px; }
    .sticky-bottom { position: sticky; bottom: 20px; z-index: 1000; }
    .form-check-input:checked { background-color: var(--primary-color) !important; border-color: var(--primary-color) !important; }
</style>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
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
                toast: true,
                position: 'top-end',
                icon: 'success',
                title: "{{ session('success') }}",
                showConfirmButton: false,
                timer: 4000,
                timerProgressBar: true
            });
        @endif

        @if(session('error'))
            Swal.fire({
                icon: 'error',
                title: 'Erreur technique',
                text: "{{ session('error') }}",
                confirmButtonColor: '{{ $pCol }}'
            });
        @endif

        const colorInput = document.querySelector('input[name="primary_color"]');
        if(colorInput) {
            colorInput.addEventListener('input', function() {
                document.documentElement.style.setProperty('--primary-color', this.value);
            });
        }
    });
</script>
@endsection