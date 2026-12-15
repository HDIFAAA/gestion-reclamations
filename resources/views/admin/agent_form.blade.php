{{-- Même formulaire pour créer ($agent = null) et modifier un agent --}}
@extends('layouts.app')
@section('titre', $agent ? 'Modifier un agent' : 'Créer un agent')

@section('contenu')
<div class="carte carte-etroite">
    <h1>{{ $agent ? 'Modifier un agent' : 'Créer un agent' }}</h1>

    @if($categories->isEmpty())
        <p class="message message-erreur">Créez d'abord au moins une <a href="/categories/create">catégorie</a> : la spécialité d'un agent est une catégorie.</p>
    @else
    <form method="POST" action="{{ $agent ? '/agents/'.$agent->user_id : '/agents' }}" @unless($agent) data-valider-mdp @endunless>
        @csrf
        @if($agent) @method('PUT') @endif

        <label for="nom">Nom</label>
        <input type="text" id="nom" name="nom" value="{{ old('nom', $agent?->user->nom) }}" required maxlength="100">
        @include('partials.erreur', ['champ' => 'nom'])

        <label for="prenom">Prénom</label>
        <input type="text" id="prenom" name="prenom" value="{{ old('prenom', $agent?->user->prenom) }}" required maxlength="100">
        @include('partials.erreur', ['champ' => 'prenom'])

        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="{{ old('email', $agent?->user->email) }}" required maxlength="150">
        @include('partials.erreur', ['champ' => 'email'])

        @unless($agent)
            <label for="mot_de_passe">Mot de passe</label>
            <input type="password" id="mot_de_passe" name="mot_de_passe" required minlength="8">
            @include('partials.erreur', ['champ' => 'mot_de_passe'])

            <label for="mot_de_passe_confirmation">Confirmer le mot de passe</label>
            <input type="password" id="mot_de_passe_confirmation" name="mot_de_passe_confirmation" required>
            <div class="erreur-champ" data-erreur-mdp></div>
        @endunless

        <label for="specialite">Spécialité (catégorie traitée)</label>
        <select id="specialite" name="specialite" required>
            <option value="">Choisir une catégorie</option>
            @foreach($categories as $categorie)
                <option value="{{ $categorie->libelle }}" @selected(old('specialite', $agent?->specialite) === $categorie->libelle)>
                    {{ $categorie->libelle }}
                </option>
            @endforeach
        </select>
        @include('partials.erreur', ['champ' => 'specialite'])

        <div class="actions">
            <button type="submit" class="btn">{{ $agent ? 'Enregistrer' : 'Créer l\'agent' }}</button>
            <a href="/agents" class="btn btn-clair">Annuler</a>
        </div>
    </form>
    @endif
</div>
@endsection
