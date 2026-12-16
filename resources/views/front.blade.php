
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion</title>

    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
</head>
<body>

    <div class="container">

        <div class="left">
            <h1>Gestion des Réclamations</h1>
            <p>Un service plus proche,<br>
               une solution plus rapide.</p>
        </div>

        <div class="right">

            <h2>Connexion</h2>
            <p class="subtitle">Accédez à votre espace</p>

            @if(session('success'))
                <p class="success">
                    {{ session('success') }}
                </p>
            @endif

            @if(isset($error))
                <p class="error">
                    {{ $error }}
                </p>
            @endif

            <form method="POST" action="/front">
                @csrf

                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" required>
                </div>

                <div class="form-group">
                    <label for="password">Mot de passe</label>
                    <input type="password" id="password" name="password" required>
                </div>

                <button type="submit" class="login-btn">
                    Se connecter
                </button>

                <a href="/register" class="signup">
                    Créer un compte
                </a>

            </form>

        </div>

    </div>

</body>
</html>

