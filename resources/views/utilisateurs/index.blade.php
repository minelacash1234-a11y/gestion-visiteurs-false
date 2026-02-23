@extends('layouts.principal')

@section('contenu')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="text-success"><i class="fas fa-users me-2"></i>Gestion des Utilisateurs</h4>
    <a href="{{ route('utilisateurs.create') }}" class="btn btn-success rounded-pill px-4 shadow-sm">
        <i class="fas fa-user-plus me-1"></i> Nouvel utilisateur
    </a>
</div>

{{-- Messages Flash --}}
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show shadow-sm border-0" role="alert">
        <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<div class="card shadow-sm border-0">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-3" style="width: 50px;">N°</th> 
                        <th>Nom & Prénom</th>
                        <th>Email</th>
                        <th>Rôle</th>
                        <th>Statut</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($utilisateurs as $u)
                    <tr>
                        <td class="ps-3 fw-bold">
                            {{ ($utilisateurs->currentPage() - 1) * $utilisateurs->perPage() + $loop->iteration }}
                        </td>
                        <td>
                            <div class="d-flex align-items-center">
                                <div class="avatar-sm me-2 bg-light text-success rounded-circle d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">
                                    <i class="fas fa-user"></i>
                                </div>
                                <span class="fw-semibold">{{ $u->name }}</span>
                            </div>
                        </td>
                        <td>{{ $u->email }}</td>
                        <td>
                            <span class="badge rounded-pill {{ $u->role == 'admin' ? 'bg-primary' : 'bg-info text-dark' }}">
                                {{ ucfirst($u->role) }}
                            </span>
                        </td>
                        <td>
                            @if($u->status == 'actif')
                                <span class="badge bg-success-subtle text-success border border-success px-3 rounded-pill">
                                    <i class="fas fa-check-circle me-1"></i> Actif
                                </span>
                            @else
                                <span class="badge bg-secondary-subtle text-secondary border border-secondary px-3 rounded-pill">
                                    <i class="fas fa-times-circle me-1"></i> Inactif
                                </span>
                            @endif
                        </td>
                        <td class="text-center">
                            <div class="d-flex justify-content-center gap-1">
                                {{-- 1. Historique / Audit --}}
                                <a href="{{ route('utilisateurs.show', $u->id) }}" class="btn btn-sm btn-light text-info border" title="Historique d'activité">
                                    <i class="fas fa-history"></i>
                                </a>

                                {{-- 2. Réinitialisation mot de passe --}}
                                <button type="button" class="btn btn-sm btn-light text-secondary border" title="Réinitialiser le mot de passe" onclick="alert('Fonctionnalité : Envoyer un lien de reset à {{ $u->email }}')">
                                    <i class="fas fa-key"></i>
                                </button>

                                {{-- 3. Modifier --}}
                                <a href="{{ route('utilisateurs.edit', $u->id) }}" class="btn btn-sm btn-light text-warning border" title="Modifier">
                                    <i class="fas fa-edit"></i>
                                </a>
                                
                                {{-- 4. Supprimer --}}
                                <form action="{{ route('utilisateurs.destroy', $u->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Attention : Cette action supprimera définitivement l\'accès de {{ $u->name }}. Continuer ?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-light text-danger border" title="Supprimer">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">
                            <i class="fas fa-user-slash fa-2x mb-3 d-block"></i>
                            Aucun utilisateur enregistré.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    
    @if($utilisateurs->hasPages())
    <div class="card-footer bg-white border-0 py-3">
        <div class="d-flex justify-content-center">
            {{ $utilisateurs->links() }}
        </div>
    </div>
    @endif
</div>
@endsection