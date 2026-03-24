@extends('layouts.principal')

@section('contenu')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="text-success mb-0"><i class="fa-solid fa-users-gear me-2"></i>Gestion des Utilisateurs</h4>
    
    <div class="d-flex gap-3">
        <form action="{{ route('utilisateurs.index') }}" method="GET" class="d-flex">
            <div class="input-group shadow-sm">
                <input type="text" name="search" class="form-control border-success rounded-start-pill ps-3" 
                       placeholder="Nom ou email..." value="{{ request('search') }}">
                <button class="btn btn-success rounded-end-pill px-3" type="submit">
                    <i class="fa-solid fa-magnifying-glass"></i>
                </button>
            </div>
            @if(request('search'))
                <a href="{{ route('utilisateurs.index') }}" class="btn btn-link text-muted align-self-center ms-1">Effacer</a>
            @endif
        </form>

        <a href="{{ route('utilisateurs.create') }}" class="btn btn-success rounded-pill px-4 shadow-sm">
            <i class="fa-solid fa-plus-circle me-1"></i> Nouvel utilisateur
        </a>
    </div>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-3" style="width: 60px;">#</th> 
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
                        <td class="ps-3 fw-bold text-muted">
                            {{ ($utilisateurs->currentPage() - 1) * $utilisateurs->perPage() + $loop->iteration }}
                        </td>
                        <td>
                            <div class="d-flex align-items-center">
                                <div class="avatar-sm me-2 bg-success-subtle text-success rounded-circle d-flex align-items-center justify-content-center" style="width: 35px; height: 35px;">
                                    <i class="fa-solid fa-user-shield"></i>
                                </div>
                                <div>
                                    <span class="fw-bold d-block text-dark">{{ $u->name }}</span>
                                    <small class="text-muted">Inscrit le {{ $u->created_at->format('d/m/Y') }}</small>
                                </div>
                            </div>
                        </td>
                        <td>{{ $u->email }}</td>
                        <td>
                            <span class="badge rounded-pill {{ $u->role == 'admin' ? 'bg-primary' : 'bg-info text-dark' }}">
                                <i class="fa-solid fa-shield me-1"></i> {{ ucfirst($u->role) }}
                            </span>
                        </td>
                        <td>
                            {{-- Correction détection statut (insensible à la casse) --}}
                            @if(strtolower($u->status) === 'actif')
                                <span class="badge bg-success-subtle text-success border border-success px-3 rounded-pill">
                                    <i class="fa-solid fa-circle-check me-1"></i> Actif
                                </span>
                            @else
                                <span class="badge bg-danger-subtle text-danger border border-danger px-3 rounded-pill">
                                    <i class="fa-solid fa-circle-xmark me-1"></i> Inactif
                                </span>
                            @endif
                        </td>
                        <td class="text-center">
                            <div class="d-flex justify-content-center gap-2">
                                <a href="{{ route('utilisateurs.show', $u->id) }}" class="btn btn-sm btn-outline-info shadow-sm" title="Audit">
                                    <i class="fa-solid fa-eye"></i>
                                </a>

                                <a href="{{ route('utilisateurs.edit', $u->id) }}" class="btn btn-sm btn-outline-warning shadow-sm" title="Modifier">
                                    <i class="fa-solid fa-user-pen"></i>
                                </a>
                                
                                @if($u->id !== Auth::id())
                                <form action="{{ route('utilisateurs.destroy', $u->id) }}" method="POST" class="d-inline">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger shadow-sm" title="Supprimer" onclick="return confirm('Supprimer cet utilisateur ?')">
                                        <i class="fa-solid fa-trash-can"></i>
                                    </button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">
                            <i class="fa-solid fa-users-slash fa-3x mb-3 opacity-25"></i><br>
                            Aucun utilisateur trouvé.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    
    @if($utilisateurs->hasPages())
    <div class="card-footer bg-white border-top py-3">
        <div class="d-flex justify-content-between align-items-center">
            <small class="text-muted">Affichage de {{ $utilisateurs->firstItem() }} à {{ $utilisateurs->lastItem() }}</small>
            {{ $utilisateurs->appends(request()->input())->links() }}
        </div>
    </div>
    @endif
</div>
@endsection