@extends('layouts.app')
@section('titre', 'Espace client')

@section('contenu')
<h1>Bonjour {{ $currentUser->prenom }}</h1>
<div class="grille">
    <a class="carte" href="/reclamations/create"><h2>Déposer une réclamation</h2><p class="meta">Décrivez votre problème, un agent sera assigné.</p></a>
    <a class="carte" href="/mes-reclamations"><h2>Mes réclamations</h2><p class="meta">Suivez leur avancement et échangez avec l'agent.</p></a>
</div>
@endsection
