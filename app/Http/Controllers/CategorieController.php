<?php

namespace App\Http\Controllers;

use App\Models\Agent;
use App\Models\Categorie;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CategorieController extends Controller
{
    public function index()
    {
        return view('admin.categories', ['categories' => Categorie::withCount('reclamations')->orderBy('libelle')->get()]);
    }

    public function create()
    {
        return view('admin.categorie_form', ['categorie' => null]);
    }

    public function store(Request $request)
    {
        $donnees = $request->validate(['libelle' => 'required|string|max:100|unique:categories,libelle']);

        Categorie::create($donnees);

        return redirect('/categories')->with('success', 'Catégorie ajoutée avec succès.');
    }

    public function edit($id)
    {
        return view('admin.categorie_form', ['categorie' => Categorie::findOrFail($id)]);
    }

    public function update(Request $request, $id)
    {
        $categorie = Categorie::findOrFail($id);
        $donnees = $request->validate([
            'libelle' => 'required|string|max:100|unique:categories,libelle,' . $categorie->id,
        ]);

        // La spécialité d'un agent est le libellé de sa catégorie : on la renomme aussi,
        // sinon l'affectation automatique ne trouverait plus l'agent.
        DB::transaction(function () use ($categorie, $donnees) {
            Agent::where('specialite', $categorie->libelle)->update(['specialite' => $donnees['libelle']]);
            $categorie->update($donnees);
        });

        return redirect('/categories')->with('success', 'Catégorie modifiée avec succès.');
    }

    public function supprimer($id)
    {
        $categorie = Categorie::findOrFail($id);

        if ($categorie->reclamations()->exists()) {
            return redirect('/categories')->with('error', 'Impossible de supprimer cette catégorie : elle est utilisée dans des réclamations.');
        }

        $categorie->delete();

        return redirect('/categories')->with('success', 'Catégorie supprimée avec succès.');
    }
}
