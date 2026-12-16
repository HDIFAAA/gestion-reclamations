<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Tableau de bord Agent</title>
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
            <a href="/agent" class="active">Tableau de bord</a>
            <a href="/agent/reclamations">Mes réclamations</a>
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


        <section class="dashboard-content">

            <h1>Tableau de bord</h1>

            <p class="dashboard-description">
                Bienvenue dans votre espace agent.
            </p>

            @if(session('success'))
                <p class="success-message">
                    {{ session('success') }}
                </p>
            @endif

            <div class="admin-actions">

                <a href="/agent/reclamations" class="admin-card">
                    <h3>Mes réclamations</h3>
                    <p>Consulter et traiter les réclamations qui vous sont assignées.</p>
                    <span>Accéder →</span>
                </a>

            </div>

        </section>

    </main>

</div>

</body>
</html>