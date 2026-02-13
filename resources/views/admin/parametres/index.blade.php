@extends('layouts.principal')

@section('title', 'Paramètres Système')

@section('contenu')
<div class="container-fluid py-4 px-4">
    <div class="row mb-4">
        <div class="col-12">
            <h4 class="fw-bold text-dark mb-1">Configuration du Système</h4>
            <p class="text-muted small">Gérez l'identité de l'institution, les règles de sécurité et les flux visiteurs.</p>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-3 mb-4">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="list-group list-group-flush shadow-none" id="v-pills-tab" role="tablist" aria-orientation="vertical">
                    @foreach($settingsGrouped as $group => $items)
                        <button class="list-group-item list-group-item-action p-3 d-flex align-items-center border-0 {{ $loop->first ? 'active' : '' }}" 
                                id="tab-{{ $group }}-btn" 
                                data-bs-toggle="pill" 
                                data-bs-target="#tab-{{ $group }}" 
                                type="button" role="tab">
                            @php
                                $icon = match($group) {
                                    'identity', 'general' => 'bi-building-gear',
                                    'visite', 'security'  => 'bi-clock-history',
                                    'badge'               => 'bi-qr-code-scan',
                                    'design'              => 'bi-palette',
                                    'communication'       => 'bi-envelope-at',
                                    default               => 'bi-gear'
                                };
                            @endphp
                            <i class="bi {{ $icon }} fs-5 me-3"></i>
                            <span class="text-capitalize fw-semibold">
                                {{ $group === 'security' ? 'Horaires & Sécurité' : ($group === 'identity' ? 'Identité' : $group) }}
                            </span>
                        </button>
                    @endforeach
                </div>
            </div>
            
            <div class="alert alert-info border-0 rounded-4 mt-4 small shadow-sm">
                <i class="bi bi-info-circle-fill me-2"></i>
                Les modifications impactent l'ensemble du système en temps réel.
            </div>
        </div>

        <div class="col-lg-9">
            <form action="{{ route('parametres.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PATCH')

                <div class="tab-content" id="v-pills-tabContent">
                    @foreach($settingsGrouped as $group => $settings)
                        <div class="tab-pane fade {{ $loop->first ? 'show active' : '' }}" 
                             id="tab-{{ $group }}" 
                             role="tabpanel" 
                             tabindex="0">
                            
                            <div class="card border-0 shadow-sm rounded-4 p-4">
                                <div class="d-flex align-items-center mb-4">
                                    <div class="bg-primary bg-opacity-10 p-2 rounded-3 me-3">
                                        {{-- On réutilise l'icône définie au dessus --}}
                                        <i class="bi {{ $icon }} text-primary fs-4"></i>
                                    </div>
                                    <h5 class="fw-bold mb-0 text-capitalize">Réglages {{ $group }}</h5>
                                </div>

                                <div class="row g-4">
                                    @foreach($settings as $setting)
                                        <div class="col-md-{{ in_array($setting->type, ['image', 'textarea']) ? '12' : '6' }}">
                                            <label class="form-label fw-bold text-dark small mb-1">
                                                {{ $setting->label ?? ucwords(str_replace('_', ' ', $setting->key)) }}
                                            </label>
                                            
                                            {{-- Type BOOLEAN (Switch) --}}
                                            @if($setting->type === 'boolean' || $setting->key === 'email_notifications')
                                                <div class="form-check form-switch p-0 ms-4 mt-2">
                                                    <input class="form-check-input" type="checkbox" 
                                                           name="{{ $setting->key }}" value="1" 
                                                           {{ $setting->value == '1' ? 'checked' : '' }}>
                                                    <label class="form-check-label text-muted small ms-2">Activer cette option</label>
                                                </div>

                                            {{-- Type IMAGE (Logo) --}}
                                            @elseif($setting->type === 'image' || $setting->key === 'logo')
                                                <div class="d-flex align-items-center mt-2 p-3 border rounded-3 bg-light bg-opacity-50">
                                                    <img src="{{ str_contains($setting->value, 'http') ? $setting->value : Storage::url($setting->value) }}" 
                                                         class="rounded shadow-sm me-4 border bg-white" 
                                                         style="height: 60px; width: 60px; object-fit: contain;">
                                                    <div class="flex-grow-1">
                                                        <input type="file" name="{{ $setting->key }}" class="form-control form-control-sm shadow-none">
                                                    </div>
                                                </div>

                                            {{-- Type COLOR --}}
                                            @elseif($setting->type === 'color' || str_contains($setting->key, 'color'))
                                                <input type="color" name="{{ $setting->key }}" class="form-control form-control-color w-100" value="{{ $setting->value }}">

                                            {{-- Type TIME (Horaires) --}}
                                            @elseif($setting->type === 'time' || str_contains($setting->key, 'hour') || str_contains($setting->key, 'pause'))
                                                <input type="time" name="{{ $setting->key }}" class="form-control" value="{{ $setting->value }}">

                                            {{-- Type INTEGER --}}
                                            @elseif($setting->type === 'integer')
                                                <input type="number" name="{{ $setting->key }}" class="form-control" value="{{ $setting->value }}">

                                            {{-- Type TEXT (Default) --}}
                                            @else
                                                <input type="text" name="{{ $setting->key }}" class="form-control" value="{{ $setting->value }}">
                                            @endif

                                            @if($setting->description)
                                                <div class="form-text small opacity-75"><i>{{ $setting->description }}</i></div>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="card border-0 shadow-sm rounded-4 mt-4 p-3 bg-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="text-muted small italic">Dernière synchronisation : {{ date('d/m/Y H:i') }}</span>
                        <button type="submit" class="btn btn-primary px-5 rounded-pill fw-bold shadow-sm">
                            <i class="bi bi-check-circle me-2"></i>Enregistrer les modifications
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    .list-group-item.active {
        background-color: var(--bs-primary) !important;
        border-color: var(--bs-primary) !important;
    }
    .form-control-color { height: 45px; }
    .tab-pane { animation: fadeIn 0.3s ease-in-out; }
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(5px); }
        to { opacity: 1; transform: translateY(0); }
    }
</style>
@endsection