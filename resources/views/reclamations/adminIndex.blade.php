@extends('layouts.app')
@section('titre', 'Toutes les réclamations')

@section('contenu')
<h1>Toutes les réclamations</h1>
@include('partials.liste-reclamations', ['role' => 'admin'])
@endsection
