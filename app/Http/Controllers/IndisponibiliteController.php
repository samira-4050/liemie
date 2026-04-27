<?php

namespace App\Http\Controllers;

use App\Models\Indisponibilite;
use Illuminate\Http\Request;

class IndisponibiliteController extends Controller
{
    // Afficher la page "Mes Indisponibilités"
    public function index()
    {
        $infirmiere = auth()->user()->infirmiere;
        $indisponibilites = $infirmiere->indisponibilites()->orderBy('date_debut', 'desc')->get();

        return view('infirmiere.indisponibilites.index', [
            'indisponibilites' => $indisponibilites,
        ]);
    }

    // Créer une indisponibilité (POST)
    public function store(Request $request)
    {
        $request->validate([
            'type' => 'required|in:Vacances,Maladie,Événement,Autre',
            'motif' => 'nullable|string|max:255',
            'date_debut' => 'required|date',
            'date_fin' => 'required|date|after_or_equal:date_debut',
        ]);

        $infirmiere = auth()->user()->infirmiere;

        Indisponibilite::create([
            'infirmiere_id' => $infirmiere->id,
            'type' => $request->type,
            'motif' => $request->motif,
            'date_debut' => $request->date_debut,
            'date_fin' => $request->date_fin,
        ]);

        return redirect('/infirmiere/indisponibilites')->with('success', 'Indisponibilité ajoutée avec succès');
    }

    // Mettre à jour une indisponibilité (PUT)
    public function update(Request $request, $id)
    {
        $indisponibilite = Indisponibilite::findOrFail($id);

        // Vérifie que c'est bien l'indisponibilité de l'infirmière connectée
        if ($indisponibilite->infirmiere_id !== auth()->user()->infirmiere->id) {
            abort(403);
        }

        $request->validate([
            'type' => 'required|in:Vacances,Maladie,Événement,Autre',
            'motif' => 'nullable|string|max:255',
            'date_debut' => 'required|date',
            'date_fin' => 'required|date|after_or_equal:date_debut',
        ]);

        $indisponibilite->update([
            'type' => $request->type,
            'motif' => $request->motif,
            'date_debut' => $request->date_debut,
            'date_fin' => $request->date_fin,
        ]);

        return redirect('/infirmiere/indisponibilites')->with('success', 'Indisponibilité mise à jour avec succès');
    }

    // Supprimer une indisponibilité (DELETE)
    public function destroy($id)
    {
        $indisponibilite = Indisponibilite::findOrFail($id);

        // Vérifie que c'est bien l'indisponibilité de l'infirmière connectée
        if ($indisponibilite->infirmiere_id !== auth()->user()->infirmiere->id) {
            abort(403);
        }

        $indisponibilite->delete();

        return redirect('/infirmiere/indisponibilites')->with('success', 'Indisponibilité supprimée avec succès');
    }
}