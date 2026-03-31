@extends('layouts.principal')

@section('contenu')
<div class="container-fluid py-4">
    {{-- Entête avec bouton retour --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="text-success mb-0 fw-bold">
                <i class="fas fa-user-shield me-2"></i>Détails du Compte
            </h4>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb small mb-0">
                    {{-- Correction : Ajout du préfixe 'admin.' --}}
                    <li class="breadcrumb-item"><a href="{{ route('admin.utilisateurs.index') }}" class="text-decoration-none text-muted">Utilisateurs</a></li>
                    <li class="breadcrumb-item active text-success fw-medium">{{ $utilisateur->nom_complet }}</li>
                </ol>
            </nav>
        </div>
        {{-- Correction : Ajout du préfixe 'admin.' --}}
        <a href="{{ route('admin.utilisateurs.index') }}" class="btn btn-outline-secondary rounded-pill px-3 shadow-sm bg-white">
            <i class="fas fa-arrow-left me-1"></i> Retour à la liste
        </a>
    </div>

    {{-- Messages d'alerte --}}
    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm mb-4 d-flex align-items-center" role="alert">
            <i class="fas fa-check-circle me-3 fa-lg"></i>
            <div>
                <span class="fw-bold">Opération réussie</span><br>
                {{ session('success') }}
            </div>
        </div>
    @endif

    <div class="row">
        {{-- Colonne GAUCHE : Profil --}}
        <div class="col-xl-4 col-lg-5">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body text-center pt-5">
                    <div class="position-relative d-inline-block mb-3">
                        <div class="avatar-xl bg-success text-white rounded-circle d-flex align-items-center justify-content-center mx-auto shadow" style="width: 100px; height: 100px; font-size: 2.5rem; font-weight: bold; border: 4px solid #fff;">
                            {{ strtoupper(substr($utilisateur->nom_complet, 0, 1)) }}
                        </div>
                        {{-- Correction : Vérification du statut 'active' --}}
                        <span class="position-absolute bottom-0 end-0 badge rounded-pill {{ strtolower($utilisateur->status) === 'active' ? 'bg-success' : 'bg-danger' }} border border-3 border-white p-2" title="Statut : {{ ucfirst($utilisateur->status) }}">
                            <span class="visually-hidden">Statut</span>
                        </span>
                    </div>
                    
                    <h5 class="fw-bold mb-1 text-dark">{{ $utilisateur->nom_complet }}</h5>
                    <p class="text-muted small mb-3">{{ $utilisateur->email }}</p>
                    
                    <div class="d-flex justify-content-center gap-2 mb-4">
                        <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-2">
                            <i class="fas fa-user-tag me-1"></i> {{ ucfirst($utilisateur->role) }}
                        </span>
                        <span class="badge bg-light text-dark border px-3 py-2">
                            <i class="fas fa-fingerprint me-1"></i> ID: #{{ $utilisateur->id }}
                        </span>
                    </div>

                    <hr class="my-4 opacity-25">

                    <div class="text-start px-3">
                        <h6 class="text-uppercase text-muted small fw-bold mb-3">Informations Système</h6>
                        <div class="d-flex justify-content-between mb-2 small">
                            <span class="text-muted">Créé le :</span>
                            <span class="fw-medium text-dark">{{ $utilisateur->created_at->format('d/m/Y à H:i') }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2 small">
                            <span class="text-muted">Dernière MAJ :</span>
                            <span class="fw-medium text-dark">{{ $utilisateur->updated_at->format('d/m/Y à H:i') }}</span>
                        </div>
                    </div>

                    <div class="d-grid gap-2 mt-4 px-3">
                        <a href="{{ route('admin.utilisateurs.edit', $utilisateur->id) }}" class="btn btn-success shadow-sm rounded-pill py-2">
                            <i class="fas fa-user-edit me-1"></i> Modifier le profil
                        </a>
                        
                        <form action="{{ route('admin.utilisateurs.reset-password', $utilisateur->id) }}" method="POST" onsubmit="return confirm('Générer un nouveau mot de passe pour cet utilisateur ?')">
                            @csrf
                            <button type="submit" class="btn btn-outline-success w-100 rounded-pill shadow-sm mt-2 py-2 fw-medium">
                                <i class="fas fa-key me-1"></i> Réinitialiser le mot de passe
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        {{-- Colonne DROITE : Journal d'audit --}}
        <div class="col-xl-8 col-lg-7">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 py-3 d-flex align-items-center justify-content-between">
                    <h6 class="mb-0 fw-bold text-success">
                        <i class="fas fa-history me-2"></i>Journal d'Audit Récent
                    </h6>
                    <span class="badge bg-success-subtle text-success fw-medium">{{ $logs->count() }} dernières actions</span>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light text-muted small">
                                <tr>
                                    <th class="ps-4 border-0">DATE & HEURE</th>
                                    <th class="border-0">ACTION</th>
                                    <th class="border-0">TABLE</th>
                                    <th class="border-0">ADRESSE IP</th>
                                    <th class="text-end pe-4 border-0">APPAREIL</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($logs as $log)
                                <tr>
                                    <td class="ps-4">
                                        <div class="small fw-medium">{{ $log->created_at->format('d/m/Y') }}</div>
                                        <div class="text-muted" style="font-size: 0.75rem;">{{ $log->created_at->format('H:i:s') }}</div>
                                    </td>
                                    <td>
                                        @php
                                            $badgeClass = match($log->action) {
                                                'CREATE_USER' => 'bg-success',
                                                'UPDATE_USER' => 'bg-warning text-dark',
                                                'DELETE_USER' => 'bg-danger',
                                                'RESET_PASSWORD' => 'bg-info text-dark',
                                                'LOGIN' => 'bg-primary',
                                                default => 'bg-secondary'
                                            };
                                        @endphp
                                        <span class="badge {{ $badgeClass }} opacity-75 fw-normal" style="font-size: 0.65rem;">
                                            {{ $log->action }}
                                        </span>
                                    </td>
                                    <td class="small text-muted text-uppercase" style="font-size: 0.7rem;">{{ $log->table_name }}</td>
                                    <td class="small font-monospace text-muted" style="font-size: 0.75rem;">{{ $log->ip_address }}</td>
                                    <td class="text-end pe-4">
                                        <button class="btn btn-sm btn-light border-0 rounded-circle" 
                                                data-bs-toggle="tooltip" 
                                                data-bs-placement="left"
                                                title="{{ $log->user_agent }}">
                                            <i class="fas fa-desktop text-success opacity-50"></i>
                                        </button>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="text-center py-5">
                                        <div class="opacity-25 mb-3">
                                            <i class="fas fa-clipboard-list fa-3x text-success"></i>
                                        </div>
                                        <p class="text-muted mb-0">Aucun historique d'activité.</p>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl)
        });
    });
</script>
@endsection