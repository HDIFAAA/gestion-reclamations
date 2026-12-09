<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mes réclamations</title>
</head>
<body>

    <h1>Mes réclamations</h1>
    @if($reclamations->isEmpty())
        <p>Vous n'avez aucune réclamation.</p>
    @else

    @foreach($reclamations as $reclamation)
        <div>
            <h3>{{ $reclamation->titre }}</h3>
            <p>Description : {{ $reclamation->description }}</p>

            <p>Catégorie : {{ $reclamation->categorie->libelle }}</p>

            <p>Statut : {{ $reclamation->statut }}</p>
            @foreach($reclamation->reponse as $reponse)
            
            <p> {{ $reponse->user->nom }} {{ $reponse->user->prenom }} :{{ $reponse->message }}</p>
            @endforeach
            @if($reclamation->statut == 'en_cours')
         <form action="/reclamations/{{ $reclamation->id }}/repondre" method="POST">
            @csrf
        <textarea name="message" placeholder="Votre réponse..." required></textarea>
        <button type="submit">Envoyer la réponse</button>
         </form>
            @endif
            @if($reclamation->statut == 'resolue')
    <form action="/reclamations/{{ $reclamation->id }}/confirmer" method="POST">
        @csrf
        <button type="submit">Confirmer la réception</button>
    </form>
    @endif

            <p>Date : {{ $reclamation->created_at }}</p>

        <hr>
        </div>
    @endforeach
@endif

</body>
</html>
