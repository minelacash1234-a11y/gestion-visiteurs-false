@extends('layouts.principal')

@section('contenu')
<h3>Modifier utilisateur</h3>

<form method="POST" action="{{ route('utilisateurs.update', $utilisateur->id) }}">
@csrf
@method('PUT')

<label>Nom</label>
<input type="text" name="name" value="{{ $utilisateur->name }}" required>

<label>Email</label>
<input type="email" name="email" value="{{ $utilisateur->email }}" required>

<label>Rôle</label>
<select name="role">
    <option value="agent" @selected($utilisateur->role=='agent')>Agent</option>
    <option value="responsable" @selected($utilisateur->role=='responsable')>Responsable</option>
    <option value="admin" @selected($utilisateur->role=='admin')>Administrateur</option>
</select>

<button>Mettre à jour</button>
</form>
@endsection
