<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Nouvelle réclamation</title>
</head>
<body>

    <h1>Créer une réclamation</h1>
    
    @if(session('success'))
    <p>{{ session('success') }}</p>
    @endif

    <form method="POST" action="/reclamations">
        @csrf

        <label for="titre">Titre :</label>
        <input type="text" id="titre" name="titre" required>

        <br><br>

        <label for="description">Description :</label>
        <textarea id="description" name="description" required></textarea>

        <br><br>

        <label for="categorie_id">Catégorie :</label>
        <select id="categorie_id" name="categorie_id" required>

        <option value="">Choisir une catégorie</option>

         @foreach($categories as $categorie)
        <option value="{{ $categorie->id }}">
            {{ $categorie->libelle }}
        </option>
        @endforeach

</select>

        <br><br>

        <button type="submit">Envoyer</button>

    </form>

</body>
</html>