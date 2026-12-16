
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mes réclamations</title>
    <link rel="stylesheet" href="{{ asset('css/client.css') }}">
</head>
<body>

<div class="admin-layout">

    <aside class="sidebar">
        <div class="logo">
            <h2>Gestion des<br>Réclamations</h2>
        </div>

        <nav>
            <div class="menu-title">Espace Client</div>
            <a href="/client">Tableau de bord</a>
            <a href="/mes-reclamations" class="active">Mes réclamations</a>
            <a href="/reclamations/create">Déposer une réclamation</a>
        </nav>
    </aside>

    <main class="admin-main">

        <header class="topbar">
            <span>Espace Client</span>

            <details class="admin-menu">
                <summary class="admin-name">
                    <img src="https://www.gravatar.com/avatar/?d=mp&s=100" alt="Profil">
                </summary>

                <div class="admin-dropdown">
                    <h3>Mon compte</h3>
                    <p><strong>Rôle :</strong> Client</p>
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
                    <h1>Mes réclamations</h1>
                    <p class="page-description">
                        Consultez et suivez vos réclamations.
                    </p>
                </div>

                <a href="/reclamations/create" class="add-button">
                    Déposer une réclamation
                </a>
            </div>

            @if($reclamations->isEmpty())

                <p class="empty-message">Vous n'avez aucune réclamation.</p>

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

                            <p><strong>Description :</strong> {{ $reclamation->description }}</p>

                            <p><strong>Catégorie :</strong> {{ $reclamation->categorie->libelle }}</p>

                            <p><strong>Date :</strong> {{ $reclamation->created_at }}</p>

                            @foreach($reclamation->reponse as $reponse)
                                <div class="reponse-bubble">
                                    <strong>{{ $reponse->user->nom }} {{ $reponse->user->prenom }} :</strong>
                                    {{ $reponse->message }}
                                </div>
                            @endforeach

                            @if($reclamation->statut == 'en_cours')
                                <form action="/reclamations/{{ $reclamation->id }}/repondre" method="POST" class="reponse-form">
                                    @csrf
                                    <textarea name="message" placeholder="Votre réponse..." required></textarea>
                                    <button type="submit" class="btn-action btn-repondre">
                                        Envoyer la réponse
                                    </button>
                                </form>
                            @endif

                            @if($reclamation->statut == 'resolue')
                                <form action="/reclamations/{{ $reclamation->id }}/confirmer" method="POST">
                                    @csrf
                                    <button type="submit" class="btn-action btn-confirmer">
                                        Confirmer la réception
                                    </button>
                                </form>
                            @endif

                        </div>

                    @endforeach

                </div>

            @endif

        </section>

    </main>

</div>

</body>
</html>
