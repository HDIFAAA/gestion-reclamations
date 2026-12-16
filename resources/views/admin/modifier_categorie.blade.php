
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier une catégorie</title>
    <link rel="stylesheet" href="{{ asset('css/modifier_categorie.css') }}">
</head>
<body>

    <div class="page-container">
        <div class="form-card">

            <h1>Modifier une catégorie</h1>

            <p class="description">
                Modifiez le libellé de cette catégorie.
            </p>

            <form action="/categories/{{ $categorie->id }}" method="POST">
                @csrf

                <div class="form-group">
                    <label>Libellé :</label>

                    <input
                        type="text"
                        name="libelle"
                        value="{{ $categorie->libelle }}"
                        required
                        maxlength="100"
                    >
                </div>

                <button type="submit">Enregistrer les modifications</button>
            </form>

            <a href="/categories" class="back-link">Retour aux catégories</a>

        </div>
    </div>

</body>
</html>
