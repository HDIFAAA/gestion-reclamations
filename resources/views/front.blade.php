@extends('layouts.app')
@section('titre', 'Connexion')

@section('contenu')
<div class="carte carte-etroite">
    <h1>Connexion</h1>

    <form method="POST" action="/front">
        @csrf
        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus>
        @include('partials.erreur', ['champ' => 'email'])

        <label for="password">Mot de passe</label>
        <input type="password" id="password" name="password" required>

        <div class="actions">
            <button type="submit" class="btn">Se connecter</button>
            <a href="/register" class="btn btn-clair">Créer un compte</a>
        </div>
    </form>
</div>
@endsection
