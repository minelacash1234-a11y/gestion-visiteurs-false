@extends('layouts.principal')

@section('title', 'Gestion des Utilisateurs')

@section('contenu')
<div class="container-fluid py-4 px-4">
    <div class="row mb-4 align-items-center">
        <div class="col-md-6">
            <h4 class="fw-bold text-dark mb-1">Utilisateurs & Accès</h4>
            <p class="text-muted small">Gérez les comptes des agents de sécurité et des administrateurs.</p>
        </div>
        <div class="col-md-6 text-md-end">
            <button class="btn btn-primary rounded-pill px-4 shadow-sm fw-bold" data-bs-toggle="modal" data-bs-target="#modalCreateUser">
                <i class="bi bi-person-plus-fill me-2"></i>Nouvel Utilisateur
            </button>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr class="small text-uppercase text-muted fw-bolder">
                        <th class="ps-4 py-3">Identité</th>
                        <th>Rôle</th>
                        <th>Dernière Connexion</th>
                        <th>Statut</th>
                        <th class="text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $user)
                    <tr class="{{ !$user->is_active ? 'bg-light opacity-75' : '' }}">
                        <td class="ps-4">
                            <div class="d-flex align-items-center">
                                <div class="avatar-sm me-3 bg-{{ $user->isAdmin() ? 'danger' : 'primary' }} bg-opacity-10 text-{{ $user->isAdmin() ? 'danger' : 'primary' }} rounded-circle d-flex align-items-center justify-content-center fw-bold" style="width: 40px; height: 40px;">
                                    {{ strtoupper(substr($user->name, 0, 2)) }}
                                </div>
                                <div>
                                    <div class="fw-bold text-dark">{{ $user->name }}</div>
                                    <div class="text-muted small">{{ $user->email }}</div>
                                </div>
                            </div>
                        </td>
                        <td>
                            @php
                                $roleClass = match($user->role) {
                                    'admin' => 'bg-danger',
                                    'superviseur' => 'bg-warning text-dark',
                                    default => 'bg-info text-white'
                                };
                            @endphp
                            <span class="badge {{ $roleClass }} rounded-pill border-0 px-3">
                                {{ ucfirst($user->role) }}
                            </span>
                        </td>
                        <td class="small text-muted">
                            {{ $user->last_login_at ? $user->last_login_at->diffForHumans() : 'Jamais connecté' }}
                        </td>
                        <td>
                            <div class="form-check form-switch">
                                <form action="{{ route('utilisateurs.toggle', $user->id) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <input class="form-check-input" type="checkbox" role="switch" 
                                           {{ $user->is_active ? 'checked' : '' }} 
                                           {{ auth()->id() == $user->id ? 'disabled' : '' }}
                                           onchange="this.form.submit()">
                                </form>
                            </div>
                        </td>
                        <td class="text-end pe-4">
                            <div class="btn-group shadow-none">
                                <button class="btn btn-sm btn-light border rounded-pill me-2" 
                                        data-bs-toggle="modal" 
                                        data-bs-target="#modalEditUser{{ $user->id }}" title="Modifier">
                                    <i class="bi bi-pencil-square"></i>
                                </button>
                                @if(auth()->id() !== $user->id)
                                <form action="{{ route('utilisateurs.destroy', $user->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-light border rounded-pill text-danger" 
                                            onclick="return confirm('Supprimer définitivement cet utilisateur ?')">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>

                    @include('admin.utilisateurs.partials.modal-edit', ['user' => $user])

                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-5 text-muted">Aucun utilisateur trouvé.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-footer bg-white border-0 py-3">
            {{ $users->links() }}
        </div>
    </div>
</div>

<div class="modal fade" id="modalCreateUser" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form action="{{ route('utilisateurs.store') }}" method="POST" class="modal-content border-0 shadow rounded-4">
            @csrf
            <div class="modal-header border-0 pb-0">
                <h5 class="fw-bold">Créer un nouveau compte</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div class="mb-3">
                    <label class="form-label small fw-bold">Nom complet</label>
                    <input type="text" name="name" class="form-control rounded-3" placeholder="Ex: Jean Dupont" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-bold">Email</label>
                    <input type="email" name="email" class="form-control rounded-3" placeholder="agent@institution.com" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-bold">Rôle</label>
                    <select name="role" class="form-select rounded-3">
                        <option value="agent">Agent (Accès standard)</option>
                        <option value="superviseur">Superviseur (Rapports)</option>
                        <option value="admin">Administrateur (Tout accès)</option>
                    </select>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label small fw-bold">Mot de passe</label>
                        <input type="password" name="password" class="form-control rounded-3" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label small fw-bold">Confirmation</label>
                        <input type="password" name="password_confirmation" class="form-control rounded-3" required>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-0 pt-0">
                <button type="button" class="btn btn-light rounded-pill px-4" data-bs-toggle="modal">Annuler</button>
                <button type="submit" class="btn btn-primary rounded-pill px-4 fw-bold">Créer le compte</button>
            </div>
        </form>
    </div>
</div>

@endsection