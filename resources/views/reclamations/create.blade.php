@extends('layouts.app')
@section('titre', 'Nouvelle réclamation')

@section('contenu')
<div class="carte carte-etroite" style="max-width:640px">
    <h1>Déposer une réclamation</h1>

    <form method="POST" action="/reclamations">
        @csrf
        <label for="titre">Titre</label>
        <input type="text" id="titre" name="titre" value="{{ old('titre') }}" required maxlength="200">
        @include('partials.erreur', ['champ' => 'titre'])

        <label for="categorie_id">Catégorie</label>
        <select id="categorie_id" name="categorie_id" required>
            <option value="">Choisir une catégorie</option>
            @foreach($categories as $categorie)
                <option value="{{ $categorie->id }}" @selected(old('categorie_id') == $categorie->id)>{{ $categorie->libelle }}</option>
            @endforeach
        </select>
        @include('partials.erreur', ['champ' => 'categorie_id'])

        <label for="description">Description</label>
        <textarea id="description" name="description" required maxlength="5000">{{ old('description') }}</textarea>
        @include('partials.erreur', ['champ' => 'description'])

        <div class="actions"><button type="submit" class="btn">Envoyer</button></div>
    </form>
</div>
@endsection
