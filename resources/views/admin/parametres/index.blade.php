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
                <div class="list-group list-group-flush shadow-none" id="v-pills-tab" role="tablist">
                    @foreach($settingsGrouped as $group => $items)
                        <button class="list-group-item list-group-item-action p-3 d-flex align-items-center border-0 {{ $loop->first ? 'active' : '' }}" 
                                id="tab-{{ $group }}-btn" 
                                data-bs-toggle="pill" 
                                data-bs-target="#tab-{{ $group }}" 
                                type="button" role="tab">
                            @php
                                $icon = match($group) {
                                    'identity', 'general' => 'bi-building-gear',
                                    'visite', 'security', 'horaires' => 'bi-clock-history',
                                    'badge'               => 'bi-qr-code-scan',
                                    'design', 'apparence' => 'bi-palette',
                                    'communication'       => 'bi-envelope-at',
                                    default               => 'bi-gear'
                                };
                            @endphp
                            <i class="bi {{ $icon }} fs-5 me-3"></i>
                            <span class="text-capitalize fw-semibold">
                                {{ $group === 'security' ? 'Horaires & Sécurité' : ($group === 'identity' ? 'Identité' : str_replace('_', ' ', $group)) }}
                            </span>
                        </button>
                    @endforeach
                </div>
            </div>
            
            <div class="alert alert-info border-0 rounded-4 mt-4 small shadow-sm">
                <i class="bi bi-info-circle-fill me-2"></i>
                Les modifications impactent l'ensemble du système en temps réel (Caches synchronisés).
            </div>
        </div>

        <div class="col-lg-9">
            {{-- ATTENTION : Vérifiez que votre route s'appelle bien parametres.update --}}
            <form action="{{ route('admin.parametres.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PATCH')

                <div class="tab-content" id="v-pills-tabContent">
                    @foreach($settingsGrouped as $group => $settings)
                        <div class="tab-pane fade {{ $loop->first ? 'show active' : '' }}" 
                             id="tab-{{ $group }}" 
                             role="tabpanel">
                            
                            <div class="card border-0 shadow-sm rounded-4 p-4">
                                <div class="d-flex align-items-center mb-4">
                                    <div class="bg-primary bg-opacity-10 p-2 rounded-3 me-3">
                                        <i class="bi {{ $icon }} text-primary fs-4"></i>
                                    </div>
                                    <h5 class="fw-bold mb-0 text-capitalize">Réglages {{ str_replace('_', ' ', $group) }}</h5>
                                </div>

                                <div class="row g-4">
                                    @foreach($settings as $setting)
                                        <div class="col-md-{{ in_array($setting->type, ['image', 'textarea']) ? '12' : '6' }}">
                                            <label class="form-label fw-bold text-dark small mb-1">
                                                {{ $setting->label ?? ucwords(str_replace('_', ' ', $setting->key)) }}
                                            </label>
                                            
                                            {{-- Type BOOLEAN --}}
                                            @if($setting->type === 'boolean' || $setting->type === 'bool')
                                                <div class="form-check form-switch p-0 ms-4 mt-2">
                                                    <input class="form-check-input" type="checkbox" 
                                                           name="{{ $setting->key }}" value="1" 
                                                           {{ $setting->value == '1' ? 'checked' : '' }}>
                                                    <label class="form-check-label text-muted small ms-2">Activé</label>
                                                </div>

                                            {{-- Type IMAGE --}}
                                            @elseif($setting->type === 'image' || in_array($setting->key, ['logo', 'favicon']))
                                                <div class="d-flex align-items-center mt-2 p-3 border rounded-3 bg-light bg-opacity-50">
                                                    @php
                                                        $imagePath = str_contains($setting->value, 'http') 
                                                            ? $setting->value 
                                                            : asset('storage/' . $setting->value);
                                                    @endphp
                                                    <img src="{{ $imagePath }}" 
                                                         class="rounded shadow-sm me-4 border bg-white" 
                                                         style="height: 60px; width: 60px; object-fit: contain;"
                                                         onerror="this.src='/img/default-logo.png'">
                                                    <div class="flex-grow-1">
                                                        <input type="file" name="{{ $setting->key }}" class="form-control form-control-sm shadow-none">
                                                    </div>
                                                </div>

                                            {{-- Type COLOR --}}
                                            @elseif($setting->type === 'color' || str_contains($setting->key, 'color'))
                                                <input type="color" name="{{ $setting->key }}" class="form-control form-control-color w-100" value="{{ $setting->value ?? '#2d8a42' }}">

                                            {{-- Type TIME --}}
                                            @elseif($setting->type === 'time' || str_contains($setting->key, 'time') || str_contains($setting->key, 'pause'))
                                                <input type="time" name="{{ $setting->key }}" class="form-control" value="{{ $setting->value }}">

                                            {{-- Type NUMBER --}}
                                            @elseif($setting->type === 'integer' || $setting->type === 'int')
                                                <input type="number" name="{{ $setting->key }}" class="form-control" value="{{ $setting->value }}">

                                            {{-- Type TEXTAREA --}}
                                            @elseif($setting->type === 'textarea')
                                                <textarea name="{{ $setting->key }}" class="form-control" rows="3">{{ $setting->value }}</textarea>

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
                        <span class="text-muted small italic">Identifiant de session : {{ substr(Session::getId(), 0, 8) }}</span>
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
    /* Assurez-vous que la couleur active correspond au vert FCPB si besoin */
    .list-group-item.active {
        background-color: {{ \App\Models\Setting::get('primary_color', '#2d8a42') }} !important;
        border-color: {{ \App\Models\Setting::get('primary_color', '#2d8a42') }} !important;
    }
    .form-control:focus {
        border-color: {{ \App\Models\Setting::get('primary_color', '#2d8a42') }};
        box-shadow: 0 0 0 0.25rem {{ \App\Models\Setting::get('primary_color', '#2d8a42') }}40;
    }
    .form-control-color { height: 45px; cursor: pointer; }
    .tab-pane { animation: fadeIn 0.4s ease-out; }
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }
</style>
@endsection