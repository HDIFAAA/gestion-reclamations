<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Un seul middleware pour les trois rôles : utilisé avec ->middleware('role:admin'),
 * 'role:agent' ou 'role:client'.
 *  - non connecté        -> redirection vers la page de connexion
 *  - mauvais rôle        -> erreur 403 (accès interdit)
 */
class CheckRole
{
    public function handle(Request $request, Closure $next, string $role): Response
    {
        $user = User::find(session('user_id'));

        if (! $user) {
            session()->forget('user_id');

            return redirect('/front')->with('error', 'Veuillez vous connecter.');
        }

        abort_unless($user->role() === $role, 403, 'Accès interdit pour votre rôle.');

        // Rend l'utilisateur disponible dans toutes les vues ($currentUser).
        view()->share('currentUser', $user);

        return $next($request);
    }
}
