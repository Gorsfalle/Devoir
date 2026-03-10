@extends('layouts.app')

@section('content')

<h2 class="text-center">

Liste des notes

</h2>

<form method="GET" action="/resultat" class="mb-3">

<input type="text" name="nom" placeholder="Entrer un nom">

<button class="btn btn-primary">

Rechercher

</button>

</form>

<table class="table">

<tr>

<th>Nom</th>

<th>Note</th>

</tr>

@foreach($notes as $note)

<tr>

<td>

{{ $note['nom'] }}

</td>

<td>

{{ $note['note'] }}

</td>

</tr>

@endforeach

</table>

@endsection