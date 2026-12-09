<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des Agents</title>
</head>
<body>

    <h1>Liste des Agents</h1>
    @if(session('success'))
    <p style="color: green;">
        {{ session('success') }}
    </p>
@endif

@if(session('erreur'))
    <p style="color: red;">
        {{ session('erreur') }}
    </p>
@endif

    @if($agents->isEmpty())
        <p>Aucun agent trouvé.</p>
    @else
        @foreach($agents as $agent)
            <div>
                <h3>{{ $agent->user->nom }} {{ $agent->user->prenom }}</h3>

                <p>Email : {{ $agent->user->email }}</p>

                <p>Spécialité : {{ $agent->specialite }}</p>

                <a href="/agents/{{ $agent->user_id }}/edit">Modifier</a>

                <form action="/agents/{{ $agent->user_id }}" method="POST">
                     @csrf
                     @method('DELETE')

                 <button type="submit" onclick="return confirm('Voulez-vous vraiment supprimer cet agent ?')"> Supprimer </button>
</form>

                <hr>
            </div>
        @endforeach
    @endif

</body>
</html>