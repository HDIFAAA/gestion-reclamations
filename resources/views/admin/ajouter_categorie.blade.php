<h1>Ajouter une catégorie</h1>

<form action="/categories" method="POST">
    @csrf

    <label>Libellé :</label>
    <input type="text" name="libelle" required maxlength="100">

    <button type="submit">Ajouter</button>
</form>

<a href="/categories">Retour</a>