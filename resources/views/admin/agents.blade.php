
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des Agents</title>
    <link rel="stylesheet" href="{{ asset('css/list_agent.css') }}">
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
            <a href="/agents" class="active">Voir les Agents</a>
            <a href="/admin/reclamations">Réclamations</a>
            <a href="/categories">Catégories</a>
        </nav>
    </aside>

    <main class="admin-main">

        <header class="topbar">
            <span>Administration</span>
            <span class="admin-name">Admin</span>
        </header>

        <section class="page-content">

            <div class="page-heading">
                <div>
                    <h1>Liste des Agents</h1>
                    <p class="page-description">
                        Consulter et gérer les agents de l'application.
                    </p>
                </div>

                <a href="/agents/create" class="add-button">
                    + Créer un Agent
                </a>
            </div>

            @if(session('success'))
                <p class="success-message">
                    {{ session('success') }}
                </p>
            @endif

            @if(session('erreur'))
                <p class="error-message">
                    {{ session('erreur') }}
                </p>
            @endif

            <div class="table-container">

                @if($agents->isEmpty())

                    <p class="empty-message">Aucun agent trouvé.</p>

                @else

                    <table>
                        <thead>
                            <tr>
                                <th>Nom et Prénom</th>
                                <th>Email</th>
                                <th>Spécialité</th>
                                <th>Actions</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($agents as $agent)
                                <tr>
                                    <td>
                                        {{ $agent->user->nom }}
                                        {{ $agent->user->prenom }}
                                    </td>

                                    <td>{{ $agent->user->email }}</td>

                                    <td>
                                        <span class="speciality">
                                            {{ $agent->specialite }}
                                        </span>
                                    </td>

                                    <td>
                                        <div class="actions">

                                            <a href="/agents/{{ $agent->user_id }}/edit"
                                               class="edit-button">
                                                Modifier
                                            </a>

                                            <form action="/agents/{{ $agent->user_id }}"
                                                  method="POST"
                                                  onsubmit="return confirm('Voulez-vous vraiment supprimer cet agent ?')">

                                                @csrf
                                                @method('DELETE')

                                                <button type="submit" class="delete-button">
                                                    Supprimer
                                                </button>

                                            </form>

                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                @endif

            </div>

        </section>

    </main>

</div>

</body>
</html>
