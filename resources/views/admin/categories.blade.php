
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des catégories</title>
    <link rel="stylesheet" href="{{ asset('css/list_de_categorie.css') }}">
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

            <div class="page-heading">
                <div>
                    <h1>Gestion des catégories</h1>
                    <p class="page-description">
                        Consulter et gérer les catégories de réclamations.
                    </p>
                </div>

                <a href="/categories/create" class="add-button">
                    + Ajouter une catégorie
                </a>
            </div>

            @if(session('success'))
                <p class="success-message">
                    {{ session('success') }}
                </p>
            @endif

            @if(session('error'))
                <p class="error-message">
                    {{ session('error') }}
                </p>
            @endif

            <div class="table-container">

                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Libellé</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($categories as $categorie)
                            <tr>
                                <td>{{ $categorie->id }}</td>
                                <td>{{ $categorie->libelle }}</td>

                                <td>
                                    <div class="actions">

                                        <a href="/categories/{{ $categorie->id }}/edit"
                                           class="edit-button">
                                            Modifier
                                        </a>

                                        <form action="/categories/{{ $categorie->id }}/supprimer"
                                              method="POST">
                                            @csrf

                                            <button type="submit"
                                                    class="delete-button">
                                                Supprimer
                                            </button>
                                        </form>

                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

            </div>

        </section>

    </main>

</div>

</body>
</html>
