<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('titre', 'Gestion des réclamations')</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <header class="entete">
        <a class="logo" href="/">Gestion des réclamations</a>

        @isset($currentUser)
            <nav>
                @if($currentUser->role() === 'client')
                    <a href="/client">Accueil</a>
                    <a href="/mes-reclamations">Mes réclamations</a>
                    <a href="/reclamations/create">Nouvelle réclamation</a>
                @elseif($currentUser->role() === 'agent')
                    <a href="/agent">Accueil</a>
                    <a href="/agent/reclamations">Mes réclamations</a>
                @else
                    <a href="/admin">Tableau de bord</a>
                    <a href="/admin/reclamations">Réclamations</a>
                    <a href="/agents">Agents</a>
                    <a href="/categories">Catégories</a>
                @endif
            </nav>
            <div class="utilisateur">
                <span>{{ $currentUser->prenom }} {{ $currentUser->nom }} ({{ $currentUser->role() }})</span>
                <form method="POST" action="/logout" class="en-ligne">
                    @csrf
                    <button type="submit" class="btn btn-petit">Déconnexion</button>
                </form>
            </div>
        @endisset
    </header>

    <main class="conteneur">
        @if(session('success'))
            <div class="message message-succes">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="message message-erreur">{{ session('error') }}</div>
        @endif

        @yield('contenu')
    </main>

    <script src="{{ asset('js/app.js') }}"></script>
    <script src="{{ asset('js/interactif.js') }}"></script>
</body>
</html>
