<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RegisterController extends Controller
{
    public function showRegistrationForm()
    {
        return view('register');
    }

    public function register(Request $request)
    {
        $donnees = $request->validate([
            'nom' => 'required|string|max:100',
            'prenom' => 'required|string|max:100',
            'telephone' => 'required|digits:10|unique:clients,telephone',
            'email' => 'required|string|email|max:150|unique:users,email',
            'mot_de_passe' => 'required|string|min:8|confirmed',
        ]);

        // Deux tables (users + clients) : transaction pour ne jamais créer un utilisateur sans profil client.
        DB::transaction(function () use ($donnees) {
            $user = User::create([
                'nom' => $donnees['nom'],
                'prenom' => $donnees['prenom'],
                'email' => $donnees['email'],
                'mot_de_passe' => $donnees['mot_de_passe'], // haché automatiquement (cast 'hashed')
            ]);

            Client::create(['user_id' => $user->id, 'telephone' => $donnees['telephone']]);
        });

        return redirect('/front')->with('success', 'Compte créé avec succès. Vous pouvez vous connecter.');
    }
}
