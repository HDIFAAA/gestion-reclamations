{{-- Même formulaire pour ajouter ($categorie = null) et modifier une catégorie --}}
@extends('layouts.app')
@section('titre', $categorie ? 'Modifier une catégorie' : 'Ajouter une catégorie')

@section('contenu')
<div class="carte carte-etroite">
    <h1>{{ $categorie ? 'Modifier une catégorie' : 'Ajouter une catégorie' }}</h1>

    <form method="POST" action="{{ $categorie ? '/categories/'.$categorie->id : '/categories' }}">
        @csrf
        @if($categorie) @method('PUT') @endif

        <label for="libelle">Libellé</label>
        <input type="text" id="libelle" name="libelle" value="{{ old('libelle', $categorie?->libelle) }}" required maxlength="100">
        @include('partials.erreur', ['champ' => 'libelle'])

        <div class="actions">
            <button type="submit" class="btn">Enregistrer</button>
            <a href="/categories" class="btn btn-clair">Annuler</a>
        </div>
    </form>
</div>
@endsection
