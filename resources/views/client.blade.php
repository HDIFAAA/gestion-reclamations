
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tableau de bord Client</title>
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
            <a href="/client" class="active">Tableau de bord</a>
            <a href="/mes-reclamations">Mes réclamations</a>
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

        <section class="dashboard-content">

            <h1>Tableau de bord</h1>

            <p class="dashboard-description">
                Bienvenue dans votre espace client.
            </p>

            <div class="admin-actions">

                <a href="/mes-reclamations" class="admin-card">
                    <h3>Mes réclamations</h3>
                    <p>Consulter et suivre vos réclamations.</p>
                    <span>Accéder →</span>
                </a>

                <a href="/reclamations/create" class="admin-card">
                    <h3>Déposer une réclamation</h3>
                    <p>Envoyer une nouvelle réclamation au service client.</p>
                    <span>Accéder →</span>
                </a>

            </div>

        </section>

    </main>

</div>

</body>
</html>
