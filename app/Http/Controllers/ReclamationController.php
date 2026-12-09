<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Categorie;
use App\Models\Reclamation;
use App\Models\Agent;

class ReclamationController extends Controller
{
    public function create()
{
    $categories = Categorie::all();

    return view('reclamations.create', [
        'categories' => $categories
    ]);
}
    public function store(Request $request){
        $request->validate([
            'titre' => 'required|string|max:255',
            'description' => 'required|string',
            'categorie_id' => 'required|exists:categories,id',
        ]);
        $clientId = session('user_id');
        $categorie = Categorie::find($request->input('categorie_id'));
        $agent = Agent::where('specialite', $categorie->libelle)->first();

        Reclamation::create([
            'titre' => $request->input('titre'),
            'description' => $request->input('description'),
            'categorie_id' => $request->input('categorie_id'),
            'client_id' => $clientId,
            'agent_id' => $agent ?->user_id,
            'statut' => 'nouvelle',
        ]);
        return redirect('/reclamations/create')->with('success', 'Réclamation créée avec succès');

    }

    public function index()
    {
        $clientId = session('user_id');
        $reclamations = Reclamation::where('client_id', $clientId)->get();
        return view('reclamations.index', ['reclamations' => $reclamations]);

    }
    public function adminIndex()
    {
        $reclamations = Reclamation::all();
        return view('reclamations.adminIndex', ['reclamations' => $reclamations]);
    }
}
