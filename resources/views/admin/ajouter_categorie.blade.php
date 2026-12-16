
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter une catégorie</title>
    <link rel="stylesheet" href="{{ asset('css/ajouter_categorie.css') }}">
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
            <a href="/admin/reclamations">Réclamations</a>
            <a href="/categories" class="active">Catégories</a>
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

            <h1>Ajouter une catégorie</h1>

            <p class="page-description">
                Remplissez le formulaire pour ajouter une nouvelle catégorie.
            </p>

            <div class="form-container">

                <form action="/categories" method="POST">
                    @csrf

                    <div class="form-group">
                        <label>Libellé :</label>

                        <input type="text" name="libelle" required maxlength="100"
                               placeholder="Exemple : Informatique">
                    </div>

                    <div class="form-buttons">
                        <a href="/categories" class="cancel-btn">
                            Retour aux catégories
                        </a>

                        <button type="submit">Ajouter</button>
                    </div>

                </form>

            </div>

        </section>

    </main>

</div>

</body>
</html>
