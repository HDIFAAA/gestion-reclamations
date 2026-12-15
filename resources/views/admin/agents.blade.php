@extends('layouts.app')
@section('titre', 'Agents')

@section('contenu')
<h1>Agents</h1>
<p><a class="btn" href="/agents/create">Créer un agent</a></p>

@if($agents->isEmpty())
    <p class="vide">Aucun agent pour le moment.</p>
@else
<table>
    <tr><th>Nom</th><th>Email</th><th>Spécialité</th><th>Réclamations</th><th>Actions</th></tr>
    @foreach($agents as $agent)
        <tr>
            <td>{{ $agent->user->prenom }} {{ $agent->user->nom }}</td>
            <td>{{ $agent->user->email }}</td>
            <td>{{ $agent->specialite }}</td>
            <td>{{ $agent->reclamations_count }}</td>
            <td>
                <a class="btn btn-clair btn-petit" href="/agents/{{ $agent->user_id }}/edit">Modifier</a>
                <form class="en-ligne" method="POST" action="/agents/{{ $agent->user_id }}"
                      data-confirm="Voulez-vous vraiment supprimer cet agent ?">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-petit">Supprimer</button>
                </form>
            </td>
        </tr>
    @endforeach
</table>
@endif
@endsection
