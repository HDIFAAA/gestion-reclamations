<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Créer un Agent</title>
</head>
<body>

    <h1>Créer un Agent</h1>
   <form method="POST" action="/agents">
    @csrf

    <label>Nom :</label>
    <input type="text" name="nom" required>
    <br><br>

    <label>Prénom :</label>
    <input type="text" name="prenom" required>
    <br><br>

    <label>Email :</label>
    <input type="email" name="email" required>
    <br><br>

    <label>Mot de passe :</label>
    <input type="password" name="mot_de_passe" required>
    <br><br>

    <label>confirmer le mot de passe :</label>
    <input type="password" name="mot_de_passe_confirmation" required>
    <br><br>

    <label>Spécialité :</label>
    <select name="specialite" required>
        <option value="">Choisir une spécialité</option>
        <option value="informatique">Informatique</option>
        <option value="facturation">Facturation</option>
        <option value="livraison">Livraison</option>
        <option value="service">Service</option>
    </select>
    <br><br>

    <button type="submit">Créer Agent</button>
</form>
</body>
</html>