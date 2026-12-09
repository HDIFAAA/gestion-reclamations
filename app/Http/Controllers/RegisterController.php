<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Client;

class RegisterController extends Controller
{
    public function showRegistrationForm()
    {
        return view('register');
    }

    public function register(Request $request)
    {
       $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'telephone' => 'required|digits:10|unique:clients,telephone',
            'email' => 'required|string|email|max:255|unique:users,email',
            'mot_de_passe' => 'required|string|min:8|confirmed',
        ]);

        $user = User::create([
            'nom' => $request->input('nom'),
            'prenom' => $request->input('prenom'),
            'email' => $request->input('email'),
            'mot_de_passe' => $request->input('mot_de_passe'),
        ]);

        Client::create([
            'user_id' => $user->id,
            'telephone' => $request->input('telephone'),
        ]);
        
       return redirect('/front')->with('success', 'Compte créé avec succès');
    }
}
