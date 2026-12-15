@extends('layouts.app')
@section('titre', 'Catégories')

@section('contenu')
<h1>Catégories</h1>
<p><a class="btn" href="/categories/create">Ajouter une catégorie</a></p>

<table>
    <tr><th>Libellé</th><th>Réclamations</th><th>Actions</th></tr>
    @foreach($categories as $categorie)
        <tr>
            <td>{{ $categorie->libelle }}</td>
            <td>{{ $categorie->reclamations_count }}</td>
            <td>
                <a class="btn btn-clair btn-petit" href="/categories/{{ $categorie->id }}/edit">Modifier</a>
                <form class="en-ligne" method="POST" action="/categories/{{ $categorie->id }}"
                      data-confirm="Supprimer la catégorie « {{ $categorie->libelle }} » ?">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-petit">Supprimer</button>
                </form>
            </td>
        </tr>
    @endforeach
</table>
@endsection
