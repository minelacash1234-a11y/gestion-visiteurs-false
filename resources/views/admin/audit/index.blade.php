@extends('layouts.principal')

@section('title', 'Journal d\'Audit')

@section('contenu')
<div class="container-fluid py-4">
    {{-- 1. EN-TÊTE ET ACTIONS --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold text-dark mb-1">🛡️ Journal d'Audit & Sécurité</h2>
            <p class="text-muted small mb-0">Traçabilité complète des actions effectuées sur la plateforme FCPB.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.audit.export', request()->all()) }}" class="btn btn-danger btn-sm rounded-pill px-3 shadow-sm">
                <i class="bi bi-file-earmark-pdf me-1"></i> Exporter PDF
            </a>
        </div>
    </div>

    {{-- 2. BARRE DE FILTRAGE --}}
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body py-3">
            <form action="{{ route('admin.audit.index') }}" method="GET" class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label class="small fw-bold text-dark mb-1">Filtrer par Utilisateur</label>
                    <select name="user_id" class="form-select form-select-sm rounded-pill bg-light border-0" onchange="this.form.submit()">
                        <option value="">Tous les utilisateurs</option>
                        @foreach($users as $user)
                            {{-- Utilisation d'une logique de secours pour le nom de l'utilisateur --}}
                            @php $displayName = $user->nom ?? $user->name ?? $user->username ?? 'Utilisateur #'.$user->id; @endphp
                            <option value="{{ $user->id }}" {{ request('user_id') == $user->id ? 'selected' : '' }}>
                                {{ $displayName }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="small fw-bold text-dark mb-1">Événement</label>
                    <select name="event" class="form-select form-select-sm rounded-pill bg-light border-0" onchange="this.form.submit()">
                        <option value="">Toutes les actions</option>
                        <option value="created" {{ request('event') == 'created' ? 'selected' : '' }}>CRÉATION</option>
                        <option value="updated" {{ request('event') == 'updated' ? 'selected' : '' }}>MODIFICATION</option>
                        <option value="deleted" {{ request('event') == 'deleted' ? 'selected' : '' }}>SUPPRESSION</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <a href="{{ route('admin.audit.index') }}" class="btn btn-light btn-sm rounded-pill w-100 border">
                        <i class="bi bi-arrow-counterclockwise"></i> Effacer
                    </a>
                </div>
            </form>
        </div>
    </div>

    {{-- 3. TABLEAU DES LOGS --}}
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-dark text-white">
                    <tr class="small text-uppercase">
                        <th class="ps-4 py-3 text-white">Date & Heure</th>
                        <th class="text-white">Utilisateur</th>
                        <th class="text-white">Action</th>
                        <th class="text-white">Module / ID</th>
                        <th class="text-white">Adresse IP</th>
                        <th class="text-end pe-4 text-white">Détails</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($logs as $log)
                    @php 
                        $logUser = $log->user->nom ?? $log->user->name ?? $log->user->username ?? 'Système'; 
                    @endphp
                    <tr>
                        <td class="ps-4">
                            <div class="fw-bold text-dark">{{ $log->created_at->format('d/m/Y') }}</div>
                            <div class="text-muted small">{{ $log->created_at->format('H:i:s') }}</div>
                        </td>
                        <td>
                            <div class="d-flex align-items-center">
                                <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 30px; height: 30px; font-size: 0.75rem;">
                                    {{ substr($logUser, 0, 1) }}
                                </div>
                                <span class="fw-bold text-dark">{{ $logUser }}</span>
                            </div>
                        </td>
                        <td>
                            @php
                                $event = strtoupper($log->event);
                                $color = match($event) {
                                    'CREATED', 'CRÉATION' => 'success',
                                    'UPDATED', 'MODIFICATION' => 'warning',
                                    'DELETED', 'SUPPRESSION' => 'danger',
                                    default => 'secondary'
                                };
                            @endphp
                            <span class="badge rounded-pill bg-{{ $color }}-subtle text-{{ $color }} border border-{{ $color }} px-3 py-2 fw-bolder" style="font-size: 0.7rem;">
                                ● {{ $event }}
                            </span>
                        </td>
                        <td>
                            <div class="fw-bold text-dark small">{{ class_basename($log->auditable_type) }}</div>
                            <div class="text-muted small">ID: #{{ $log->auditable_id }}</div>
                        </td>
                        <td>
                            <span class="badge bg-light text-dark fw-normal border">{{ $log->ip_address }}</span>
                        </td>
                        <td class="text-end pe-4">
                            <button class="btn btn-sm btn-outline-primary rounded-pill px-3" data-bs-toggle="modal" data-bs-target="#modalLog{{ $log->id }}">
                                <i class="bi bi-eye me-1"></i> Voir
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">Aucune activité trouvée.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($logs->hasPages())
        <div class="card-footer bg-white border-0 py-3">
            {{ $logs->appends(request()->query())->links() }}
        </div>
        @endif
    </div>
</div>

{{-- 4. MODALES DE DÉTAILS --}}
@foreach($logs as $log)
<div class="modal fade" id="modalLog{{ $log->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-0 p-4 pb-0">
                <h5 class="fw-bold text-dark">Détails de l'Audit #{{ $log->id }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div class="p-3 bg-light rounded-3 mb-4 small">
                    @php $modalUser = $log->user->nom ?? $log->user->name ?? $log->user->username ?? 'Système'; @endphp
                    <div class="row">
                        <div class="col-6 mb-2"><strong>Action :</strong> {{ strtoupper($log->event) }}</div>
                        <div class="col-6 mb-2"><strong>Utilisateur :</strong> {{ $modalUser }}</div>
                        <div class="col-6"><strong>Module :</strong> {{ class_basename($log->auditable_type) }}</div>
                        <div class="col-6"><strong>IP :</strong> {{ $log->ip_address }}</div>
                    </div>
                </div>

                <h6 class="fw-bold mb-3"><i class="bi bi-arrow-left-right me-2 text-primary"></i>Comparaison des données</h6>
                <div class="table-responsive">
                    <table class="table table-bordered align-middle small">
                        <thead class="bg-dark text-white">
                            <tr>
                                <th class="text-white">Champ</th>
                                <th class="bg-danger text-white">Ancienne valeur</th>
                                <th class="bg-success text-white">Nouvelle valeur</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $old = is_array($log->old_values) ? $log->old_values : json_decode($log->old_values, true) ?? [];
                                $new = is_array($log->new_values) ? $log->new_values : json_decode($log->new_values, true) ?? [];
                                $keys = array_unique(array_merge(array_keys($old), array_keys($new)));
                            @endphp
                            @foreach($keys as $key)
                                @if(!in_array($key, ['created_at', 'updated_at', 'id', 'password', 'remember_token']))
                                @php
                                    $oldVal = $old[$key] ?? '—';
                                    $newVal = $new[$key] ?? '—';
                                    $isChanged = ($oldVal != $newVal);
                                @endphp
                                <tr class="{{ $isChanged ? 'table-warning' : '' }}">
                                    <td class="fw-bold text-dark">{{ strtoupper(str_replace('_', ' ', $key)) }}</td>
                                    <td class="text-muted {{ $isChanged ? 'text-decoration-line-through' : '' }}">
                                        {{ is_array($oldVal) ? json_encode($oldVal, JSON_UNESCAPED_UNICODE) : $oldVal }}
                                    </td>
                                    <td class="fw-bold text-dark">
                                        {{ is_array($newVal) ? json_encode($newVal, JSON_UNESCAPED_UNICODE) : $newVal }}
                                    </td>
                                </tr>
                                @endif
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endforeach

<style>
    /* Correction pour s'assurer que le texte est lisible (noir) */
    .table td { color: #000000 !important; font-size: 0.9rem !important; }
    .bg-success-subtle { background-color: #d1e7dd !important; color: #0f5132 !important; }
    .bg-warning-subtle { background-color: #fff3cd !important; color: #664d03 !important; }
    .bg-danger-subtle { background-color: #f8d7da !important; color: #842029 !important; }
    .fw-bolder { font-weight: 800 !important; }
    .modal .table thead th { font-weight: 600; vertical-align: middle; }
    .text-decoration-line-through { color: #dc3545 !important; text-decoration: line-through !important; }
</style>
@endsection