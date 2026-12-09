<h1>Modifier une catégorie</h1>

<form action="/categories/{{ $categorie->id }}" method="POST">
    @csrf
    

    <label>Libellé :</label>
    <input type="text" name="libelle" value="{{ $categorie->libelle }}" required maxlength="100">

    <button type="submit">Enregistrer les modifications</button>
</form>

<a href="/categories">Retour</a>