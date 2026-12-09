<h1>Gestion des catégories</h1>
@if(session('success'))
    <p>{{ session('success') }}</p>
@endif

@if(session('error'))
    <p>{{ session('error') }}</p>
@endif

<a href="/categories/create">Ajouter une catégorie</a>

<table border="1">
    <tr>
        <th>ID</th>
        <th>Libellé</th>
        <th>Actions</th>
    </tr>

    @foreach($categories as $categorie)
        <tr>
            <td>{{ $categorie->id }}</td>
            <td>{{ $categorie->libelle }}</td>
            <td>
                <a href="/categories/{{ $categorie->id }}/edit">Modifier</a>
            <form action="/categories/{{ $categorie->id }}/supprimer" method="POST">
               @csrf
            <button type="submit">Supprimer</button>
            </form>
            </td>
        </tr>
    @endforeach
</table>