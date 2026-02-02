@extends('layouts.principal')

@section('contenu')
<h4>Journaux d'actions</h4>
<table class="table table-striped table-bordered">
<thead class="table-dark">
<tr>
<th>Utilisateur</th>
<th>Action</th>
<th>Module</th>
<th>Date</th>
</tr>
</thead>
<tbody>
@foreach($journaux as $j)
<tr>
<td>{{ $j->utilisateur ? $j->utilisateur->name : 'Système' }}</td>
<td>{{ $j->action }}</td>
<td>{{ $j->module }}</td>
<td>{{ $j->created_at->format('d/m/Y H:i') }}</td>
</tr>
@endforeach
</tbody>
</table>
@endsection
