@extends('layouts.principal')

@section('contenu')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="text-success"><i class="fas fa-users me-2"></i>Gestion des Utilisateurs</h4>
    <a href="{{ route('utilisateurs.create') }}" class="btn btn-success rounded-pill px-4">
        <i class="fas fa-user-plus me-1"></i> Nouvel utilisateur
    </a>
</div>

{{-- Affichage des messages de succès/erreur --}}
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<div class="card shadow-sm border-0">
    <div class="card-body p-0">
        <table class="table table-hover align-middle mb-0">
            <thead class="bg-light">
                <tr>
                    <th class="ps-3" style="width: 50px;">N°</th> {{-- La numérotation demandée --}}
                    <th>Nom & Prénom</th>
                    <th>Email</th>
                    <th>Rôle</th>
                    <th>Statut</th>
                    <th class="text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($utilisateurs as $u)
                <tr>
                    <td class="ps-3 fw-bold">
                        {{-- Calcul pour que la numérotation commence à 1 même avec la pagination --}}
                        {{ ($utilisateurs->currentPage() - 1) * $utilisateurs->perPage() + $loop->iteration }}
                    </td>
                    <td>
                        <div class="d-flex align-items-center">
                            <div class="avatar-sm me-2 bg-light text-success rounded-circle d-flex align-items-center justify-content-center" style="width: 30px; height: 30px;">
                                <i class="fas fa-user-circle"></i>
                            </div>
                            {{ $u->name }}
                        </div>
                    </td>
                    <td>{{ $u->email }}</td>
                    <td>
                        <span class="badge rounded-pill {{ $u->role == 'admin' ? 'bg-danger' : 'bg-info text-dark' }}">
                            {{ ucfirst($u->role) }}
                        </span>
                    </td>
                    <td>
                        @if($u->status == 'actif')
                            <span class="badge bg-success-soft text-success border border-success">
                                <i class="fas fa-check-circle me-1"></i> Actif
                            </span>
                        @else
                            <span class="badge bg-secondary-soft text-secondary border border-secondary">
                                <i class="fas fa-times-circle me-1"></i> Inactif
                            </span>
                        @endif
                    </td>
                    <td class="text-center">
                        <div class="btn-group shadow-sm" role="group">
                            <a href="{{ route('utilisateurs.edit', $u->id) }}" class="btn btn-outline-warning btn-sm" title="Modifier">
                                <i class="fas fa-edit"></i>
                            </a>
                            
                            {{-- Protection : Empêcher la suppression de soi-même --}}
                            @if($u->id !== auth()->id())
                                <form action="{{ route('utilisateurs.destroy', $u->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Confirmer la suppression de cet agent ?');">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-outline-danger btn-sm" title="Supprimer">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    
    {{-- Pagination pour la performance (indispensable si beaucoup d'utilisateurs) --}}
    <div class="card-footer bg-white border-0 py-3">
        {{ $utilisateurs->links() }}
    </div>
</div>
@endsection