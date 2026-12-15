@extends('layouts.app')
@section('titre', 'Mes réclamations')

@section('contenu')
<h1>Mes réclamations</h1>
@include('partials.liste-reclamations', ['role' => 'client'])
@endsection
