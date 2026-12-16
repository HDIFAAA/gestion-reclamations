
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Créer un Agent</title>
    <link rel="stylesheet" href="{{ asset('css/cree_agent.css') }}">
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
            <a href="/agents/create" class="active">Créer un Agent</a>
            <a href="/agents">Voir les Agents</a>
            <a href="/admin/reclamations">Réclamations</a>
            <a href="/categories">Catégories</a>
        </nav>
    </aside>

    <main class="admin-main">

        <header class="topbar">
            <span>Administration</span>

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

            <h1>Créer un Agent</h1>
            <p class="page-description">
                Remplissez les informations pour ajouter un nouvel agent.
            </p>

            <div class="form-container">

                <form method="POST" action="/agents">
                    @csrf

                    <div class="form-group">
                        <label>Nom :</label>
                        <input type="text" name="nom" required>
                    </div>

                    <div class="form-group">
                        <label>Prénom :</label>
                        <input type="text" name="prenom" required>
                    </div>

                    <div class="form-group">
                        <label>Email :</label>
                        <input type="email" name="email" required>
                    </div>

                    <div class="form-group">
                        <label>Mot de passe :</label>
                        <input type="password" name="mot_de_passe" required>
                    </div>

                    <div class="form-group">
                        <label>Confirmer le mot de passe :</label>
                        <input type="password" name="mot_de_passe_confirmation" required>
                    </div>

                    <div class="form-group">
                        <label>Spécialité :</label>
                       <select name="specialite" required>
                            <option value="">Choisir une spécialité</option>

                            @foreach($categories as $categorie)
                                <option value="{{ $categorie->libelle }}">
                                    {{ $categorie->libelle }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-buttons">
                        <a href="/agents" class="cancel-btn">Annuler</a>
                        <button type="submit">Créer Agent</button>
                    </div>

                </form>

            </div>

        </section>

    </main>

</div>

</body>
</html>
