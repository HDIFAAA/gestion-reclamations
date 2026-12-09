<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Toutes les réclamations</title>
</head>
<body>

    <h1>Toutes les réclamations</h1>
    @if($reclamations->isEmpty())
        <p>Aucune réclamation n'a été trouvée.</p>
    @else
    @foreach($reclamations as $reclamation)
        <div>
            <h3>{{ $reclamation->titre }}</h3>
            <p>Client : {{ $reclamation->client->user->nom }}</p>

            <p>Description : {{ $reclamation->description }}</p>

            <p>Catégorie : {{ $reclamation->categorie->libelle }}</p>

            <p>Statut : {{ $reclamation->statut }}</p>

            <p>Date : {{ $reclamation->created_at }}</p>

            <p>Agent : {{ $reclamation->agent?->user?->nom ?? 'Non assigné' }}</p>

        <hr>
        </div>
    @endforeach
 @endif

</body>
</html>