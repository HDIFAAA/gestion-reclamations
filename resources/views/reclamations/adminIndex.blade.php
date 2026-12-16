
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Toutes les réclamations</title>
    <link rel="stylesheet" href="{{ asset('css/client.css') }}">
</head>
<body>

<div class="admin-layout">

    <aside class="sidebar">
        <div class="logo">
            <h2>Gestion des<br>Réclamations</h2>
        </div>

        <nav>
            <div class="menu-title">Administration</div>
            <a href="/admin">Tableau de bord</a>
            <a href="/agents/create">Créer un Agent</a>
            <a href="/agents">Voir les Agents</a>
            <a href="/admin/reclamations" class="active">Réclamations</a>
            <a href="/categories">Catégories</a>
        </nav>
    </aside>

    <main class="admin-main">

        <header class="topbar">
            <span>Espace Administration</span>

            <details class="admin-menu">
                <summary class="admin-name">
                    <img src="https://www.gravatar.com/avatar/?d=mp&s=100" alt="Profil">
                </summary>

                <div class="admin-dropdown">
                    <h3>Mon compte</h3>
                    <p><strong>Rôle :</strong> Administrateur</p>
                    <p><strong>Email :</strong> {{ session('user_email') }}</p>

                    <form action="/logout" method="POST">
                        @csrf
                        <button type="submit" class="dropdown-logout">
                            Déconnexion
                        </button>
                    </form>
                </div>
            </details>
        </header>

        <section class="page-content">

            <div class="page-heading">
                <div>
                    <h1>Toutes les réclamations</h1>
                    <p class="page-description">
                        Consultez et suivez les réclamations des clients.
                    </p>
                </div>
            </div>

            @if($reclamations->isEmpty())

                <p class="empty-message">
                    Aucune réclamation n'a été trouvée.
                </p>

            @else

                <div class="reclamation-list">

                    @foreach($reclamations as $reclamation)

                        <div class="reclamation-card">

                            <div class="reclamation-header">
                                <h3>{{ $reclamation->titre }}</h3>

                                <span class="status-badge status-{{ $reclamation->statut }}">
                                    {{ str_replace('_', ' ', $reclamation->statut) }}
                                </span>
                            </div>

                            <p>
                                <strong>Client :</strong>
                                {{ $reclamation->client->user->nom }}
                                {{ $reclamation->client->user->prenom }}
                            </p>

                            <p>
                                <strong>Description :</strong>
                                {{ $reclamation->description }}
                            </p>

                            <p>
                                <strong>Catégorie :</strong>
                                {{ $reclamation->categorie->libelle }}
                            </p>

                            <p>
                                <strong>Date :</strong>
                                {{ $reclamation->created_at }}
                            </p>

                            <p>
                                <strong>Agent :</strong>
                                {{ $reclamation->agent?->user?->nom ?? 'Non assigné' }}
                                {{ $reclamation->agent?->user?->prenom ?? '' }}
                            </p>

                        </div>

                    @endforeach

                </div>

            @endif

        </section>

    </main>

</div>

</body>
</html>
