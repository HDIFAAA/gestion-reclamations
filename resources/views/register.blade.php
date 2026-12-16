<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Créer un compte</title>

    <link rel="stylesheet" href="{{ asset('css/cree_compte.css') }}">
</head>
<body>

    <div class="container">

        <div class="left">
            <h1>Gestion des Réclamations</h1>
            <p>Rejoignez-nous,<br>
               et suivez vos réclamations facilement.</p>
        </div>

        <div class="right">

            <h2>Créer un compte</h2>
            <p class="subtitle">Quelques informations pour commencer</p>

            @if(session('success'))
                <p class="success">
                    {{ session('success') }}
                </p>
            @endif

            @if($errors->any())
                <div class="error-list">
                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="/register">
                @csrf

                <div class="form-row">
                    <div class="form-group">
                        <label for="nom">Nom</label>
                        <input type="text" id="nom" name="nom" value="{{ old('nom') }}" required>
                    </div>

                    <div class="form-group">
                        <label for="prenom">Prénom</label>
                        <input type="text" id="prenom" name="prenom" value="{{ old('prenom') }}" required>
                    </div>
                </div>

                <div class="form-group">
                    <label for="telephone">Téléphone</label>
                    <input type="tel" id="telephone" name="telephone" value="{{ old('telephone') }}"
                           required pattern="[0-9]{10}" title="Veuillez saisir un numéro de téléphone valide à 10 chiffres">
                </div>

                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required>
                </div>

                <div class="form-group">
                    <label for="mot_de_passe">Mot de passe</label>
                    <input type="password" id="mot_de_passe" name="mot_de_passe" required minlength="8">
                </div>

                <div class="form-group">
                    <label for="mot_de_passe_confirmation">Confirmer le mot de passe</label>
                    <input type="password" id="mot_de_passe_confirmation" name="mot_de_passe_confirmation" required minlength="8">
                </div>

                <button type="submit" class="register-btn">
                    Créer le compte
                </button>

                <a href="/front" class="login-link">
                    J'ai déjà un compte
                </a>

            </form>

        </div>

    </div>

</body>
</html>