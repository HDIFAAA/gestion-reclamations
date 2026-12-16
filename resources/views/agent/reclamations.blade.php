<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mes réclamations</title>
    <link rel="stylesheet" href="{{ asset('css/espace_agent.css') }}">
</head>
<body>

<div class="admin-layout">

    <aside class="sidebar">
        <div class="logo">
            <h2>Gestion des<br>Réclamations</h2>
        </div>

        <nav>
            <div class="menu-title">Espace Agent</div>
            <a href="/agent">Tableau de bord</a>
            <a href="/agent/reclamations" class="active">Mes réclamations</a>
        </nav>

        
    </aside>

    <main class="admin-main">

        <header class="topbar">
    <span>Espace Agent</span>

    <details class="admin-menu">
        <summary class="admin-name">
            <img src="https://www.gravatar.com/avatar/?d=mp&s=100" alt="Profil">
        </summary>

        <div class="admin-dropdown">
            <h3>Mon compte</h3>
            <p><strong>Rôle :</strong> Agent</p>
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

            <h1>Mes réclamations</h1>
            <p class="page-description">
                Les réclamations qui vous sont assignées.
            </p>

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

                            <div class="reclamation-meta">
                                <p><strong>Client :</strong> {{ $reclamation->client->user->nom }} {{ $reclamation->client->user->prenom }}</p>
                                <p><strong>Catégorie :</strong> {{ $reclamation->categorie->libelle }}</p>
                                <p><strong>Date :</strong> {{ $reclamation->created_at->format('d/m/Y H:i') }}</p>
                            </div>

                            <p class="reclamation-description">
                                {{ $reclamation->description }}
                            </p>

                            @if($reclamation->reponse->isNotEmpty())
                                <div class="reponses">
                                    @foreach($reclamation->reponse as $reponse)
                                        <div class="reponse-bubble">
                                            <strong>{{ $reponse->user->nom }} {{ $reponse->user->prenom }} :</strong>
                                            {{ $reponse->message }}
                                        </div>
                                    @endforeach
                                </div>
                            @endif

                            <hr class="separator">

                            <div class="reclamation-actions">

                                @if($reclamation->statut == 'nouvelle')
                                    <form action="/agent/reclamations/{{ $reclamation->id }}/demarrer" method="POST">
                                        @csrf
                                        <button type="submit" class="btn-action btn-demarrer">Démarrer le traitement</button>
                                    </form>
                                @endif

                                @if($reclamation->statut == 'en_cours')
                                    <form action="/agent/reclamations/{{ $reclamation->id }}/resoudre" method="POST">
                                        @csrf
                                        <button type="submit" class="btn-action btn-resoudre">Résoudre la réclamation</button>
                                    </form>
                                @endif

                            </div>

                            @if($reclamation->statut == 'en_cours')
                                <form action="/agent/reclamations/{{ $reclamation->id }}/repondre" method="POST" class="reponse-form">
                                    @csrf
                                    <textarea name="message" placeholder="Votre réponse..." required></textarea>
                                    <button type="submit" class="btn-action btn-repondre">Envoyer la réponse</button>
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