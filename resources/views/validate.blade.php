<div>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>validation</title>
    </head>
    <body>
        <h1>Nom : {{ $utilisateur->nom }}</h1>
        <h1>Email : {{ $utilisateur->email }}</h1>
        <h1>Rôle : {{ $utilisateur->role() }}</h1>
        <form method="POST" action="/logout">
            @csrf
            <button type="submit">logout</button>
        </form>
    </body>
    </html><!-- The only way to do great work is to love what you do. - Steve Jobs -->
</div>
