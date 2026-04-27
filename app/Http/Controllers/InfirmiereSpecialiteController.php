<?php

namespace App\Http\Controllers;

use App\Models\Specialite;
use Illuminate\Http\Request;

class InfirmiereSpecialiteController extends Controller
{
    // Afficher la page "Mes Spécialités"
  public function index()
{
    $infirmiere = auth()->user()->infirmiere ?? null;
    
    if (!$infirmiere) {
        return redirect('/')->with('error', 'Infirmière non trouvée');
    }

    $toutesSpecialites = Specialite::all();
    $mesSpecialites = $infirmiere->specialites->pluck('id')->toArray();

    return view('infirmiere.specialites.index', [
        'toutesSpecialites' => $toutesSpecialites,
        'mesSpecialites' => $mesSpecialites,
        'infirmiere' => $infirmiere,
    ]);
}

    // Mettre à jour les spécialités (POST)
    public function update(Request $request)
    {
        $infirmiere = auth()->user()->infirmiere;
        
        // Récupère les IDs cochées
        $specialites_ids = $request->input('specialites', []);
        
        // Synchronise les spécialités (attache les nouvelles, détache les anciennes)
        $infirmiere->specialites()->sync($specialites_ids);

        return redirect('/infirmiere/specialites')->with('success', 'Spécialités mises à jour avec succès');
    }
}