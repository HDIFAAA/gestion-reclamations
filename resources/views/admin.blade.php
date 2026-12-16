
<head>
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>

<div class="admin-layout">

    <aside class="sidebar">

        <div class="logo">
            <h2>Gestion des<br>Réclamations</h2>
        </div>

        <nav>
            
            <div class="menu-title">Tableau de bord</div>

            <a href="/agents/create">Créer un Agent</a>

            <a href="/agents">Agents</a>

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


        <section class="dashboard-content">

            <h1>Tableau de bord</h1>

            <p class="dashboard-description">
                Bienvenue dans votre espace d'administration.
            </p>

            @if(session('success'))
                <p class="success-message">
                    {{ session('success') }}
                </p>
            @endif

            <h2 class="section-title">Gestion de l'application</h2>

            <div class="admin-actions">

                <a href="/agents/create" class="admin-card">
                    <h3>Créer un Agent</h3>
                    <p>Ajouter un nouvel agent à l'application.</p>
                    <span>Accéder →</span>
                </a>

                <a href="/agents" class="admin-card">
                    <h3>Voir les Agents</h3>
                    <p>Consulter la liste des agents.</p>
                    <span>Accéder →</span>
                </a>

                <a href="/categories" class="admin-card">
                    <h3>Gestion des catégories</h3>
                    <p>Consulter et gérer les catégories.</p>
                    <span>Accéder →</span>
                </a>

                <a href="/admin/reclamations" class="admin-card">
                    <h3>Voir les réclamations</h3>
                    <p>Consulter toutes les réclamations des clients.</p>
                    <span>Accéder →</span>
                 </a>

            </div>

        </section>

    </main>

</div>
