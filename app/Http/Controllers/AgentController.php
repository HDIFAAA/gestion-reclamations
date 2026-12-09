<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Agent;
use App\Models\Reclamation;
use App\Models\ChangementStatut;

class AgentController extends Controller
{
    public function create()
{
    return view('agent.agent');
}
    public function store(Request $request){
        $request->validate([
            'nom' => 'required|string|max:100',
            'prenom' => 'required|string|max:100',
            'email' => 'required|string|email|max:150|unique:users,email',
            'mot_de_passe' => 'required|string|min:8|confirmed',
            'specialite' => 'required|string|max:100',
        ]);
        $userId = User::create([
            'nom' => $request->input('nom'),
            'prenom' => $request->input('prenom'),
            'email' => $request->input('email'),
            'mot_de_passe' => $request->input('mot_de_passe'),
        ]);
        
        Agent::create([
            'user_id' => $userId->id,
            'specialite' => $request->input('specialite'),
        ]);
        return redirect('/admin')->with('success', 'Agent créé avec succès');

    }
    public function index()
{
    $agentId = session('user_id');

    $reclamations = Reclamation::where('agent_id', $agentId)->get();

    return view('agent.reclamations', [
        'reclamations' => $reclamations
    ]);
}
}
