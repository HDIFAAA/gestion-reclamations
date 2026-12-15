<?php

namespace App\Http\Controllers;

use App\Models\Agent;
use App\Models\Categorie;
use App\Models\Reclamation;
use App\Models\Reponse;
use Illuminate\Http\Request;

class ReclamationController extends Controller
{
    public function create()
    {
        return view('reclamations.create', ['categories' => Categorie::orderBy('libelle')->get()]);
    }

    public function store(Request $request)
    {
        $donnees = $request->validate([
            'titre' => 'required|string|max:200',
            'description' => 'required|string|max:5000',
            'categorie_id' => 'required|exists:categories,id',
        ]);

        $categorie = Categorie::findOrFail($donnees['categorie_id']);

        // Affectation automatique : l'agent de la catégorie le moins chargé (null s'il n'y en a pas).
        $agent = Agent::pourCategorie($categorie->libelle);

        Reclamation::create([
            ...$donnees,
            'client_id' => session('user_id'),
            'agent_id' => $agent?->user_id,
            'statut' => Reclamation::NOUVELLE,
        ]);

        return redirect('/mes-reclamations')->with('success', 'Réclamation créée avec succès.');
    }

    public function index()
    {
        $reclamations = Reclamation::with(['categorie', 'agent.user', 'reponse.user'])
            ->where('client_id', session('user_id'))
            ->latest()
            ->get();

        return view('reclamations.index', ['reclamations' => $reclamations]);
    }

    public function adminIndex()
    {
        $reclamations = Reclamation::with(['client.user', 'categorie', 'agent.user', 'reponse.user'])
            ->latest()
            ->get();

        return view('reclamations.adminIndex', ['reclamations' => $reclamations]);
    }

    /** Le client confirme avoir reçu la solution : resolue -> cloturee. */
    public function confirmer($id)
    {
        $reclamation = Reclamation::where('id', $id)
            ->where('client_id', session('user_id'))      // seulement SES réclamations
            ->where('statut', Reclamation::RESOLUE)
            ->firstOrFail();

        $reclamation->changerStatut(Reclamation::CLOTUREE);

        return redirect('/mes-reclamations')->with('success', 'Réclamation clôturée. Merci !');
    }

    public function repondre(Request $request, $id)
    {
        $donnees = $request->validate(['message' => 'required|string|max:2000']);

        $reclamation = Reclamation::where('id', $id)
            ->where('client_id', session('user_id'))
            ->where('statut', Reclamation::EN_COURS)
            ->firstOrFail();

        Reponse::create([
            'message' => $donnees['message'],
            'reclamation_id' => $reclamation->id,
            'user_id' => session('user_id'),
        ]);

        return redirect('/mes-reclamations')->with('success', 'Réponse envoyée.');
    }
}
