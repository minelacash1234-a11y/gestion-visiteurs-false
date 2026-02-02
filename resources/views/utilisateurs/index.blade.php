@extends('layouts.principal')

@section('contenu')
<h4>Utilisateurs</h4>
<a href="{{ route('utilisateurs.create') }}" class="btn btn-primary mb-2">➕ Nouvel utilisateur</a>
<table class="table table-bordered table-striped">
<thead class="table-dark">
<tr>
<th>Nom</th>
<th>Email</th>
<th>Rôle</th>
<th>Actions</th>
</tr>
</thead>
<tbody>
@foreach($utilisateurs as $u)
<tr>
<td>{{ $u->name }}</td>
<td>{{ $u->email }}</td>
<td>{{ ucfirst($u->role) }}</td>
<td>
<a href="{{ route('utilisateurs.edit',$u->id) }}" class="btn btn-warning btn-sm">✏️</a>
<form action="{{ route('utilisateurs.destroy',$u->id) }}" method="POST" class="d-inline">
@csrf
@method('DELETE')
<button class="btn btn-danger btn-sm">🗑️</button>
</form>
</td>
</tr>
@endforeach
</tbody>
</table>
@endsection
