<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Categorie;

class CategorieController extends Controller
{
    public function index()
{
    $categories = Categorie::all();

    return view('admin.categories', ['categories' => $categories]);
}
public function create()
{
    return view('admin.ajouter_categorie');
}
public function store(Request $request)
{
    $request->validate([
        'libelle' => 'required|string|max:100|unique:categories,libelle'
    ]);

    Categorie::create([
        'libelle' => $request->libelle
    ]);

    return redirect('/categories')->with('success', 'Catégorie ajoutée avec succès');
}

public function edit($id)
{
    $categorie = Categorie::findOrFail($id);

    return view('admin.modifier_categorie', ['categorie' => $categorie]);
}

public function update(Request $request, $id)
{
    $request->validate([
        'libelle' => 'required|string|max:100|unique:categories,libelle,' . $id
    ]);

    $categorie = Categorie::findOrFail($id);

    $categorie->update([
        'libelle' => $request->libelle
    ]);

    return redirect('/categories')->with('success', 'Catégorie modifiée avec succès');
}



public function supprimer($id)
{
    $categorie = Categorie::findOrFail($id);

    if ($categorie->reclamations()->exists()) {
        return redirect('/categories')->with('error', 'Impossible de supprimer cette catégorie car elle est utilisée dans des réclamations.');
    }

    $categorie->delete();

    return redirect('/categories')->with('success', 'Catégorie supprimée avec succès');
}
}
