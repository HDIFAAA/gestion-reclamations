
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier un Agent</title>
    <link rel="stylesheet" href="{{ asset('css/modifier_agent.css') }}">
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

            <h1>Modifier un Agent</h1>

            <p class="page-description">
                Modifier les informations de l'agent.
            </p>

            <div class="form-container">

                <form action="/agents/{{ $agent->user_id }}" method="POST">
                    @csrf

                    @method('PUT')
                    {{ method_field('PUT') }}

                    <div class="form-group">
                        <label>Nom :</label>
                        <input type="text" name="nom"
                               value="{{ $agent->user->nom }}">
                    </div>

                    <div class="form-group">
                        <label>Prénom :</label>
                        <input type="text" name="prenom"
                               value="{{ $agent->user->prenom }}">
                    </div>

                    <div class="form-group">
                        <label>Email :</label>
                        <input type="email" name="email"
                               value="{{ $agent->user->email }}">
                    </div>

                    <div class="form-group">
                        <label>Spécialité :</label>

                        <select name="specialite">
                            @foreach($categories as $categorie)
                                <option value="{{ $categorie->libelle }}"
                                    {{ $agent->specialite == $categorie->libelle ? 'selected' : '' }}>
                                    {{ $categorie->libelle }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-buttons">
                        <a href="/agents" class="cancel-btn">Retour</a>

                        <button type="submit">
                            Enregistrer les modifications
                        </button>
                    </div>

                </form>

            </div>

        </section>

    </main>

</div>

</body>
</html>
