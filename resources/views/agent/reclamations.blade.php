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
             @foreach($reclamation->reponse as $reponse)
    <p>
        {{ $reponse->user->nom }} {{ $reponse->user->prenom }} :
        {{ $reponse->message }}
    </p>
@endforeach

            <p>Date : {{ $reclamation->created_at }}</p>

            <hr>
            @if($reclamation->statut == 'nouvelle')
            <form action="/agent/reclamations/{{ $reclamation->id }}/demarrer" method="POST">
            @csrf
            <button type="submit">Démarrer le traitement</button>
            </form>
            @endif
            @if($reclamation->statut == 'en_cours')
             <form action="/agent/reclamations/{{ $reclamation->id }}/resoudre" method="POST">
            @csrf
            <button type="submit">Résoudre la réclamation</button>
            </form>
            @endif
            @if($reclamation->statut == 'en_cours')
          <form action="/agent/reclamations/{{ $reclamation->id }}/repondre" method="POST">
               @csrf
           <textarea name="message" placeholder="Votre réponse..." required></textarea>
          <button type="submit">Envoyer la réponse</button>
         </form>
@endif
        </div>
       
    @endforeach
    
@endif