<h1>Mes réclamations</h1>

@if($reclamations->isEmpty())
    <p>Vous n'avez aucune réclamation.</p>
@else
    @foreach($reclamations as $reclamation)
        <div>
            <h3>{{ $reclamation->titre }}</h3>

            <p>Client : {{ $reclamation->client->user->nom }} {{ $reclamation->client->user->prenom }}</p>

            <p>Description : {{ $reclamation->description }}</p>

            <p>Catégorie : {{ $reclamation->categorie->libelle }}</p>

            <p>Statut : {{ $reclamation->statut }}</p>

            <p>Date : {{ $reclamation->created_at }}</p>

            <hr>
        </div>
    @endforeach
@endif