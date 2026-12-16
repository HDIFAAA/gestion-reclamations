<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Agent;
use App\Models\Reclamation;
use App\Models\ChangementStatut;
use App\Models\Categorie;
use App\Models\Reponse;

class AgentController extends Controller
{
    public function create()
{
    $categories = Categorie::all();

    return view('agent.agent', [
        'categories' => $categories
    ]);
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
public function demarrer($id)
{
    $reclamation = Reclamation::where('id', $id)
        ->where('agent_id', session('user_id'))
        ->firstOrFail();

    $ancienStatut = $reclamation->statut;

    $reclamation->update([
        'statut' => 'en_cours'
    ]);

    ChangementStatut::create([
        'ancien_statut' => $ancienStatut,
        'nouveau_statut' => 'en_cours',
        'reclamation_id' => $reclamation->id
    ]);

    return redirect('/agent/reclamations');
}

public function repondre(Request $request, $id)
{
    $request->validate([
        'message' => 'required|string'
    ]);

    $reclamation = Reclamation::where('id', $id)
        ->where('agent_id', session('user_id'))
        ->where('statut', 'en_cours')
        ->firstOrFail();

    Reponse::create([
        'message' => $request->message,
        'reclamation_id' => $reclamation->id,
        'user_id' => session('user_id')
    ]);

    return redirect('/agent/reclamations');
}

public function resoudre($id)
{
    $reclamation = Reclamation::where('id', $id)
        ->where('agent_id', session('user_id'))
        ->where('statut', 'en_cours')
        ->firstOrFail();

    $ancienStatut = $reclamation->statut;

    $reclamation->update([
        'statut' => 'resolue'
    ]);

    ChangementStatut::create([
        'ancien_statut' => $ancienStatut,
        'nouveau_statut' => 'resolue',
        'reclamation_id' => $reclamation->id
    ]);

    return redirect('/agent/reclamations');
}

public function liste()
{
    $agents = Agent::with('user')->get();

    return view('admin.agents', [
        'agents' => $agents
    ]);
}
public function supprimer($id)
{
    $agent = Agent::with('reclamations')
        ->where('user_id', $id)
        ->firstOrFail();

    if ($agent->reclamations->isNotEmpty()) {
        return redirect('/agents')->with('erreur', 'Impossible de supprimer cet agent car il possède des réclamations.');
    }

    $agent->user->delete();

    return redirect('/agents')->with('success', 'Agent supprimé avec succès.');
}

public function edit($id)
{
    $agent = Agent::with('user') ->where('user_id', $id)->firstOrFail();

    $categories = Categorie::all();

    return view('admin.modifier_agent', ['agent' => $agent,'categories' => $categories]);
}

public function update(Request $request, $id)
{
    $agent = Agent::with('user')
        ->where('user_id', $id)
        ->firstOrFail();

    $request->validate([
        'nom' => 'required|string|max:100',
        'prenom' => 'required|string|max:100',
        'email' => 'required|email|max:150|unique:users,email,' . $agent->user_id,
        'specialite' => 'required|string|max:100',
    ]);

    $agent->user->update([
        'nom' => $request->nom,
        'prenom' => $request->prenom,
        'email' => $request->email,
    ]);

    $agent->update([
        'specialite' => $request->specialite,
    ]);

    return redirect('/agents');
}
}
