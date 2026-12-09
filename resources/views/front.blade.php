<div>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>login</title>
    </head>
    <body>
        <h1>@if(session('success'))
    <p style="color: green;">
        {{ session('success') }}
    </p>
@endif</h1>
        <form method="POST" action="/front">
            @csrf
            <div>
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" required>
            </div>
            <div>
                <label for="password">Password:</label>
                <input type="password" id="password" name="password" required>
            </div>
            @if(isset($error))
                <p style="color: red;">{{ $error }}</p>
            @endif
            <button type="submit">Login</button>
            <a href="/register">
    <button type="button">Sign Up</button>
</a>
        </form>

    </body>
    </html><!-- It is not the man who has too little, but the man who craves more, that is poor. - Seneca -->
</div>
