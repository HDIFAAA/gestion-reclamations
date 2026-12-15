<?php

namespace App\Http\Controllers;

use App\Models\Agent;
use App\Models\Categorie;
use App\Models\Reclamation;
use App\Models\Reponse;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AgentController extends Controller
{
    /* ---------------------------------------------------------------
     |  Partie ADMIN : gestion des agents
     * --------------------------------------------------------------- */

    public function liste()
    {
        return view('admin.agents', ['agents' => Agent::with('user')->withCount('reclamations')->get()]);
    }

    public function create()
    {
        return view('admin.agent_form', ['agent' => null, 'categories' => Categorie::orderBy('libelle')->get()]);
    }

    public function store(Request $request)
    {
        $donnees = $request->validate([
            'nom' => 'required|string|max:100',
            'prenom' => 'required|string|max:100',
            'email' => 'required|string|email|max:150|unique:users,email',
            'mot_de_passe' => 'required|string|min:8|confirmed',
            // La spécialité doit être une catégorie qui existe vraiment.
            'specialite' => 'required|string|exists:categories,libelle',
        ]);

        $agent = DB::transaction(function () use ($donnees) {
            $user = User::create([
                'nom' => $donnees['nom'],
                'prenom' => $donnees['prenom'],
                'email' => $donnees['email'],
                'mot_de_passe' => $donnees['mot_de_passe'],
            ]);

            return Agent::create(['user_id' => $user->id, 'specialite' => $donnees['specialite']]);
        });

        $agent->reprendreReclamationsOrphelines();

        return redirect('/agents')->with('success', 'Agent créé avec succès.');
    }

    public function edit($id)
    {
        $agent = Agent::with('user')->where('user_id', $id)->firstOrFail();

        return view('admin.agent_form', ['agent' => $agent, 'categories' => Categorie::orderBy('libelle')->get()]);
    }

    public function update(Request $request, $id)
    {
        $agent = Agent::with('user')->where('user_id', $id)->firstOrFail();

        $donnees = $request->validate([
            'nom' => 'required|string|max:100',
            'prenom' => 'required|string|max:100',
            'email' => 'required|email|max:150|unique:users,email,' . $agent->user_id,
            'specialite' => 'required|string|exists:categories,libelle',
        ]);

        DB::transaction(function () use ($agent, $donnees) {
            $agent->user->update(['nom' => $donnees['nom'], 'prenom' => $donnees['prenom'], 'email' => $donnees['email']]);
            $agent->update(['specialite' => $donnees['specialite']]);
        });

        $agent->reprendreReclamationsOrphelines();

        return redirect('/agents')->with('success', 'Agent modifié avec succès.');
    }

    public function supprimer($id)
    {
        $agent = Agent::with('reclamations')->where('user_id', $id)->firstOrFail();

        if ($agent->reclamations->isNotEmpty()) {
            return redirect('/agents')->with('error', 'Impossible de supprimer cet agent : il possède des réclamations.');
        }

        $agent->user->delete(); // supprime aussi la ligne agents (clé étrangère en cascade)

        return redirect('/agents')->with('success', 'Agent supprimé avec succès.');
    }

    /* ---------------------------------------------------------------
     |  Partie AGENT : traitement de SES réclamations
     * --------------------------------------------------------------- */

    public function index()
    {
        $reclamations = Reclamation::with(['client.user', 'categorie', 'reponse.user'])
            ->where('agent_id', session('user_id'))
            ->latest()
            ->get();

        return view('agent.reclamations', ['reclamations' => $reclamations]);
    }

    /** Une réclamation de l'agent connecté, dans le statut attendu (sinon 404). */
    private function reclamationDeLAgent($id, string $statut): Reclamation
    {
        return Reclamation::where('id', $id)
            ->where('agent_id', session('user_id'))
            ->where('statut', $statut)
            ->firstOrFail();
    }

    public function demarrer($id)
    {
        $this->reclamationDeLAgent($id, Reclamation::NOUVELLE)->changerStatut(Reclamation::EN_COURS);

        return redirect('/agent/reclamations')->with('success', 'Traitement démarré.');
    }

    public function repondre(Request $request, $id)
    {
        $donnees = $request->validate(['message' => 'required|string|max:2000']);

        $reclamation = $this->reclamationDeLAgent($id, Reclamation::EN_COURS);

        Reponse::create([
            'message' => $donnees['message'],
            'reclamation_id' => $reclamation->id,
            'user_id' => session('user_id'),
        ]);

        return redirect('/agent/reclamations')->with('success', 'Réponse envoyée.');
    }

    public function resoudre($id)
    {
        $this->reclamationDeLAgent($id, Reclamation::EN_COURS)->changerStatut(Reclamation::RESOLUE);

        return redirect('/agent/reclamations')->with('success', 'Réclamation marquée comme résolue.');
    }
}
