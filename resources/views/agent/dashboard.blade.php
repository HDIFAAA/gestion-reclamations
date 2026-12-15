@extends('layouts.app')
@section('titre', 'Espace agent')

@section('contenu')
<h1>Bonjour {{ $currentUser->prenom }}</h1>
<div class="grille">
    <a class="carte" href="/agent/reclamations"><h2>Mes réclamations</h2><p class="meta">Réclamations qui vous sont assignées.</p></a>
</div>
@endsection
