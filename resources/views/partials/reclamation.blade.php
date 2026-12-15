{{-- Carte d'une réclamation, commune aux trois espaces. Variables : $reclamation, $role --}}
<article class="carte" data-statut="{{ $reclamation->statut }}">
    <div class="reclamation-tete">
        <div>
            <h2>{{ $reclamation->titre }}</h2>
            <p class="meta">
                Catégorie : {{ $reclamation->categorie->libelle }}
                · {{ $reclamation->created_at->format('d/m/Y H:i') }}
                @if($role !== 'client')
                    · Client : {{ $reclamation->client->user->prenom }} {{ $reclamation->client->user->nom }}
                @endif
                @if($role !== 'agent')
                    · Agent : {{ $reclamation->agent ? $reclamation->agent->user->nom : 'Non assigné' }}
                @endif
            </p>
        </div>
        <span class="badge badge-{{ $reclamation->statut }}">{{ $reclamation->libelleStatut() }}</span>
    </div>

    <p>{{ $reclamation->description }}</p>

    @if($reclamation->reponse->isNotEmpty())
        <div class="fil">
            @foreach($reclamation->reponse as $reponse)
                <p><strong>{{ $reponse->user->prenom }} {{ $reponse->user->nom }}</strong> : {{ $reponse->message }}</p>
            @endforeach
        </div>
    @endif

    {{-- Actions possibles selon le rôle ET le statut --}}
    @if($role === 'agent')
        <div class="actions">
            @if($reclamation->statut === 'nouvelle')
                <form method="POST" action="/agent/reclamations/{{ $reclamation->id }}/demarrer">
                    @csrf
                    <button type="submit" class="btn">Démarrer le traitement</button>
                </form>
            @endif
            @if($reclamation->statut === 'en_cours')
                <form method="POST" action="/agent/reclamations/{{ $reclamation->id }}/resoudre" data-confirm="Marquer cette réclamation comme résolue ?">
                    @csrf
                    <button type="submit" class="btn btn-vert">Résoudre</button>
                </form>
            @endif
        </div>
    @endif

    @if(($role === 'agent' || $role === 'client') && $reclamation->statut === 'en_cours')
        <form method="POST" action="{{ $role === 'agent' ? '/agent' : '' }}/reclamations/{{ $reclamation->id }}/repondre">
            @csrf
            <label for="message-{{ $reclamation->id }}">Votre réponse</label>
            <textarea id="message-{{ $reclamation->id }}" name="message" required maxlength="2000"></textarea>
            <div class="actions"><button type="submit" class="btn btn-clair">Envoyer la réponse</button></div>
        </form>
    @endif

    @if($role === 'client' && $reclamation->statut === 'resolue')
        <div class="actions">
            <form method="POST" action="/reclamations/{{ $reclamation->id }}/confirmer">
                @csrf
                <button type="submit" class="btn btn-vert">Confirmer la réception de la solution</button>
            </form>
        </div>
    @endif
</article>
