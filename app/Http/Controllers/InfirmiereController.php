<?php

namespace App\Http\Controllers; // Déclare le namespace du contrôleur

use Illuminate\Http\Request;// Importe la classe Request pour gérer les requêtes HTTP
use App\Models\Infirmiere; // Importe le modèle Infirmiere pour manipuler la table infirmieres

class InfirmiereController extends Controller  // Définition du contrôleur InfirmiereController
{
    public function index()  // Méthode pour afficher la liste des infirmières
    {
        $infirmieres = Infirmiere::all();
        return view('infirmieres.index', compact('infirmieres'));
    }

    public function create()  // Méthode pour afficher le formulaire de création d'une infirmière
    {
        return view('infirmieres.create');
    }

    public function store(Request $request) // Méthode pour enregistrer une nouvelle infirmière dans la base
    {
        Infirmiere::create($request->all());
        return redirect('/infirmieres');
    }

    public function edit($id) // Méthode pour afficher le formulaire d'édition d'une infirmière existante
    {
        $infirmiere = Infirmiere::findOrFail($id);
        return view('infirmieres.edit', compact('infirmiere'));
    }

    public function update(Request $request, $id) // Méthode pour mettre à jour une infirmière existante
    {
        $infirmiere = Infirmiere::findOrFail($id);
        $infirmiere->update($request->all());

        return redirect('/infirmieres');
    }

    public function destroy($id) // Méthode pour supprimer une infirmière
    {
        $infirmiere = Infirmiere::findOrFail($id);
        $infirmiere->delete();

        return redirect('/infirmieres');
    }

    public function __construct()  // Constructeur, appelé à chaque fois qu'une méthode du contrôleur est utilisée
    {
    if (!auth()->check() || auth()->user()->role !== 'admin') { // Vérifie si l'utilisateur n'est pas authentifié OU n'est pas admin
        abort(403, 'Accès interdit');  // Si c'est le cas, on coupe l'accès avec une erreur 403
        }
    }

}
