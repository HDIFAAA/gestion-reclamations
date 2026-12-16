
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Déposer une réclamation</title>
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
            <a href="/mes-reclamations">Mes réclamations</a>
            <a href="/reclamations/create" class="active">Déposer une réclamation</a>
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
                    <h1>Déposer une réclamation</h1>
                    <p class="page-description">
                        Remplissez le formulaire pour envoyer votre réclamation.
                    </p>
                </div>

                <a href="/client" class="back-button">Retour</a>
            </div>

            @if(session('success'))
                <p class="success-message">
                    {{ session('success') }}
                </p>
            @endif

            <div class="form-card">

                <form method="POST" action="/reclamations">
                    @csrf

                    <div class="form-group">
                        <label for="titre">Titre :</label>
                        <input type="text" id="titre" name="titre" required>
                    </div>

                    <div class="form-group">
                        <label for="description">Description :</label>
                        <textarea id="description" name="description" required></textarea>
                    </div>

                    <div class="form-group">
                        <label for="categorie_id">Catégorie :</label>

                        <select id="categorie_id" name="categorie_id" required>
                            <option value="">Choisir une catégorie</option>

                            @foreach($categories as $categorie)
                                <option value="{{ $categorie->id }}">
                                    {{ $categorie->libelle }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <button type="submit" class="submit-button">
                        Envoyer la réclamation
                    </button>

                </form>

            </div>

        </section>

    </main>

</div>

</body>
</html>
