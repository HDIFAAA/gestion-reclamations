@extends('layouts.app')
@section('titre', 'Créer un compte')

@section('contenu')
<div class="carte carte-etroite">
    <h1>Créer un compte client</h1>

    <form method="POST" action="/register" data-valider-mdp>
        @csrf
        <label for="nom">Nom</label>
        <input type="text" id="nom" name="nom" value="{{ old('nom') }}" required maxlength="100">
        @include('partials.erreur', ['champ' => 'nom'])

        <label for="prenom">Prénom</label>
        <input type="text" id="prenom" name="prenom" value="{{ old('prenom') }}" required maxlength="100">
        @include('partials.erreur', ['champ' => 'prenom'])

        <label for="telephone">Téléphone</label>
        <input type="tel" id="telephone" name="telephone" value="{{ old('telephone') }}" required
               pattern="[0-9]{10}" title="10 chiffres" inputmode="numeric">
        <div class="aide">10 chiffres, sans espaces.</div>
        @include('partials.erreur', ['champ' => 'telephone'])

        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="{{ old('email') }}" required maxlength="150">
        @include('partials.erreur', ['champ' => 'email'])

        <label for="mot_de_passe">Mot de passe</label>
        <input type="password" id="mot_de_passe" name="mot_de_passe" required minlength="8">
        @include('partials.erreur', ['champ' => 'mot_de_passe'])

        <label for="mot_de_passe_confirmation">Confirmer le mot de passe</label>
        <input type="password" id="mot_de_passe_confirmation" name="mot_de_passe_confirmation" required>
        <div class="erreur-champ" data-erreur-mdp></div>

        <div class="actions">
            <button type="submit" class="btn">S'inscrire</button>
            <a href="/front" class="btn btn-clair">J'ai déjà un compte</a>
        </div>
    </form>
</div>
@endsection
