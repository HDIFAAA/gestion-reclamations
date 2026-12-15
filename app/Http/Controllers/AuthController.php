<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    /** Page d'accueil de chaque rôle. */
    private const ACCUEIL = ['admin' => '/admin', 'agent' => '/agent', 'client' => '/client'];

    public function showLogin()
    {
        // Déjà connecté : on renvoie directement vers son espace.
        if ($user = User::find(session('user_id'))) {
            return redirect(self::ACCUEIL[$user->role()]);
        }

        return view('front');
    }

    public function login(Request $request)
    {
        $donnees = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $user = User::where('email', $donnees['email'])->first();

        // Même message si l'email ou le mot de passe est faux : on ne révèle pas quel email existe.
        if (! $user || ! Hash::check($donnees['password'], $user->mot_de_passe)) {
            return back()->withInput($request->only('email'))
                ->with('error', 'Email ou mot de passe incorrect.');
        }

        // Nouvel identifiant de session après connexion : protège contre la fixation de session.
        $request->session()->regenerate();
        session(['user_id' => $user->id]);

        return redirect(self::ACCUEIL[$user->role()]);
    }

    public function logout(Request $request)
    {
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/front');
    }
}
