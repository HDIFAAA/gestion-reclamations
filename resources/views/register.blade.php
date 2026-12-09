<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account</title>
</head>
<body>
    <h1>Create Account</h1>
    <form method="POST" action="/register">
        @csrf
        <div>
            <label for="nom">Name:</label>
            <input type="text" id="nom" name="nom" required>
        </div>
         <div>
            <label for="prenom">First Name:</label>
            <input type="text" id="prenom" name="prenom" required>
        </div>
        <div>
            <label for="telephone">Phone:</label>
            <input type="tel" id="telephone" name="telephone" required pattern="[0-9]{10}" title="Please enter a valid 10-digit phone number">
        </div>
        <div>
            <label for="email">Email:</label>
            <input type="email" id="email" name="email" required>
        </div>
        <div>
            <label for="mot_de_passe">Password:</label>
            <input type="password" id="mot_de_passe" name="mot_de_passe" required>
        </div>
        <div>
            <label for="mot_de_passe_confirmation">Confirm Password:</label>
            <input type="password" id="mot_de_passe_confirmation" name="mot_de_passe_confirmation" required>
        </div>
        
        <button type="submit">Register</button>
</body>
</html>
