@extends('layouts.app')
@section('titre', 'Mes réclamations')

@section('contenu')
<h1>Réclamations à traiter</h1>
@include('partials.liste-reclamations', ['role' => 'agent'])
@endsection
