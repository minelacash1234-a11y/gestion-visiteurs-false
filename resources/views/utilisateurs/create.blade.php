@extends('layouts.principal')

@section('contenu')
<h3>Créer un utilisateur</h3>

<form method="POST" action="{{ route('utilisateurs.store') }}">
@csrf

<label>Nom</label>
<input type="text" name="name" required>

<label>Email</label>
<input type="email" name="email" required>

<label>Rôle</label>
<select name="role" required>
    <option value="agent">Agent</option>
    <option value="responsable">Responsable</option>
    <option value="admin">Administrateur</option>
</select>

<label>Mot de passe</label>
<input type="password" name="password" required>

<label>Confirmer mot de passe</label>
<input type="password" name="password_confirmation" required>

<button>Créer</button>
</form>
@endsection
