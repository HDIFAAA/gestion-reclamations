@extends('layouts.app')
@section('titre', 'Tableau de bord')

@section('contenu')
<h1>Tableau de bord</h1>

<div class="grille">
    @foreach(\App\Models\Reclamation::LIBELLES as $statut => $libelle)
        <div class="carte statistique">
            <strong>{{ $parStatut[$statut] ?? 0 }}</strong>
            <span class="badge badge-{{ $statut }}">{{ $libelle }}</span>
        </div>
    @endforeach
</div>

<div class="grille">
    <a class="carte" href="/admin/reclamations"><h2>Toutes les réclamations</h2></a>
    <a class="carte" href="/agents"><h2>Gérer les agents</h2></a>
    <a class="carte" href="/categories"><h2>Gérer les catégories</h2></a>
</div>
@endsection
